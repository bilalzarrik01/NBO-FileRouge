<?php

namespace Tests\Feature;

use App\Models\CardRecharge;
use App\Models\Payment;
use App\Models\SupportRequest;
use App\Models\TicketOrder;
use App\Models\TransportCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_must_login_before_accessing_portal_pages(): void
    {
        $this->get('/')->assertOk();

        foreach (['/services', '/subscriptions', '/appointments', '/about', '/contact', '/faq'] as $path) {
            $this->get($path)->assertRedirect('/');
        }
    }

    public function test_authenticated_user_can_access_portal_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertOk();

        foreach (['/services', '/subscriptions', '/appointments', '/about', '/contact', '/faq'] as $path) {
            $this->actingAs($user)->get($path)->assertOk();
        }
    }

    public function test_authenticated_user_can_submit_support_request(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->post('/contact', [
                'name' => $user->name,
                'email' => $user->email,
                'category' => 'complaint',
                'subject' => 'Ticket payment issue',
                'message' => 'The ticket payment was completed but I did not receive the QR ticket.',
            ])
            ->assertRedirect('/contact')
            ->assertSessionHas('support_created');

        $this->assertDatabaseHas('support_requests', [
            'user_id' => $user->id,
            'category' => 'complaint',
            'subject' => 'Ticket payment issue',
            'status' => 'open',
        ]);

        $this->assertTrue(SupportRequest::query()->where('reference', 'like', 'SUP-%')->exists());
    }

    public function test_authenticated_user_can_start_transport_card_recharge_payment(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/appointments', [
                'card_number' => 'NBO-2026-0001',
                'holder_name' => $user->name,
                'amount' => '50',
                'payment_method' => 'card',
            ]);

        $recharge = CardRecharge::query()->firstOrFail();
        $payment = Payment::query()->firstOrFail();

        $response->assertRedirect(route('payments.checkout', $payment));

        $this->assertDatabaseHas('transport_cards', [
            'user_id' => $user->id,
            'card_number' => 'NBO-2026-0001',
            'holder_name' => $user->name,
            'balance' => 0,
        ]);

        $this->assertDatabaseHas('card_recharges', [
            'user_id' => $user->id,
            'amount' => 50,
            'balance_before' => 0,
            'balance_after' => 50,
            'payment_method' => 'card',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'payable_type' => CardRecharge::class,
            'payable_id' => $recharge->id,
            'provider' => 'stripe',
            'amount' => 50,
            'currency' => 'mad',
            'status' => 'pending',
        ]);

        $this->assertTrue(CardRecharge::query()->where('reference', 'like', 'RCH-%')->exists());
        $this->assertSame('0.00', TransportCard::where('card_number', 'NBO-2026-0001')->value('balance'));

        $this
            ->actingAs($user)
            ->get(route('appointments.show', $recharge->reference))
            ->assertOk()
            ->assertSee('Complete payment to recharge the card')
            ->assertSee('NBO-2026-0001')
            ->assertSee('MAD 50.00');
    }

    public function test_ticket_is_generated_only_after_payment_confirmation(): void
    {
        config(['services.stripe.secret' => null]);

        $user = User::factory()->create();

        $order = TicketOrder::create([
            'user_id' => $user->id,
            'reference' => 'TKT-20260415-ABC123',
            'ticket_type' => 'single',
            'journey_date' => now()->addDay()->toDateString(),
            'amount' => 5,
            'status' => 'pending',
            'qr_token' => null,
            'purchased_at' => null,
            'metadata' => [
                'passenger_name' => $user->name,
                'line_code' => 'L01',
                'line_name' => 'Nador to Oulad Boutayeb',
                'boarding_stop_name' => 'Nador',
                'destination_stop_name' => 'Oulad Boutayeb',
                'payment_method' => 'card',
            ],
        ]);

        $this
            ->actingAs($user)
            ->get(route('subscriptions.show', $order->reference))
            ->assertOk()
            ->assertSee('Confirm payment before ticket generation')
            ->assertDontSee('BOARDING PASS');

        $this
            ->actingAs($user)
            ->post(route('subscriptions.confirm', $order->reference))
            ->assertRedirect(route('payments.checkout', Payment::query()->firstOrFail()));

        $order->refresh();

        $this->assertSame('pending', $order->status);
        $this->assertNull($order->qr_token);
        $this->assertNull($order->purchased_at);

        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'payable_type' => TicketOrder::class,
            'payable_id' => $order->id,
            'provider' => 'stripe',
            'amount' => 5,
            'currency' => 'mad',
            'status' => 'pending',
        ]);

        $payment = Payment::query()->firstOrFail();

        $this
            ->actingAs($user)
            ->get(route('payments.checkout', $payment))
            ->assertRedirect(route('payments.virtual', $payment));

        $this
            ->actingAs($user)
            ->get(route('payments.virtual', $payment))
            ->assertOk()
            ->assertSee('Virtual checkout')
            ->assertSee('4242 4242 4242 4242');

        $this
            ->actingAs($user)
            ->post(route('payments.virtual.complete', $payment), [
                'result' => 'success',
                'card_number' => '4242 4242 4242 4242',
                'expiry' => '12/34',
                'cvc' => '123',
            ])
            ->assertRedirect(route('subscriptions.show', $order->reference))
            ->assertSessionHas('payment_success');

        $order->refresh();
        $payment->refresh();

        $this->assertSame('validated', $order->status);
        $this->assertNotNull($order->qr_token);
        $this->assertNotNull($order->purchased_at);
        $this->assertSame('paid', $payment->status);
        $this->assertSame('virtual', $payment->provider);

        $this
            ->actingAs($user)
            ->get(route('subscriptions.show', $order->reference))
            ->assertOk()
            ->assertSee('BOARDING PASS')
            ->assertSee('Ready to use');
    }
}

<?php

namespace Tests\Feature;

use App\Models\CardRecharge;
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

    public function test_authenticated_user_can_recharge_transport_card(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/appointments', [
                'card_number' => 'NBO-2026-0001',
                'holder_name' => $user->name,
                'amount' => '50',
                'payment_method' => 'card',
            ])
            ->assertSessionHas('recharge_created');

        $recharge = CardRecharge::query()->firstOrFail();

        $response->assertRedirect(route('appointments.show', $recharge->reference));

        $this->assertDatabaseHas('transport_cards', [
            'user_id' => $user->id,
            'card_number' => 'NBO-2026-0001',
            'holder_name' => $user->name,
            'balance' => 50,
        ]);

        $this->assertDatabaseHas('card_recharges', [
            'user_id' => $user->id,
            'amount' => 50,
            'balance_before' => 0,
            'balance_after' => 50,
            'payment_method' => 'card',
            'status' => 'completed',
        ]);

        $this->assertTrue(CardRecharge::query()->where('reference', 'like', 'RCH-%')->exists());
        $this->assertSame('50.00', TransportCard::where('card_number', 'NBO-2026-0001')->value('balance'));

        $this
            ->actingAs($user)
            ->get(route('appointments.show', $recharge->reference))
            ->assertOk()
            ->assertSee('RECHARGE TICKET')
            ->assertSee('NBO-2026-0001')
            ->assertSee('MAD 50.00');
    }

    public function test_ticket_is_generated_only_after_payment_confirmation(): void
    {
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
            ->assertRedirect(route('subscriptions.show', $order->reference));

        $order->refresh();

        $this->assertSame('validated', $order->status);
        $this->assertNotNull($order->qr_token);
        $this->assertNotNull($order->purchased_at);

        $this
            ->actingAs($user)
            ->get(route('subscriptions.show', $order->reference))
            ->assertOk()
            ->assertSee('BOARDING PASS')
            ->assertSee('Ready to use');
    }
}

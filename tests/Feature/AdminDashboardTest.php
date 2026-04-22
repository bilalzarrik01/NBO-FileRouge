<?php

namespace Tests\Feature;

use App\Models\CardRecharge;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\ServiceAppointment;
use App\Models\SupportRequest;
use App\Models\TicketOrder;
use App\Models\TransportCard;
use App\Models\TransportLine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_away_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect('/');
    }

    public function test_non_admin_user_can_not_access_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_non_admin_user_can_not_create_transport_line_from_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.lines.store'), [
                'code' => 'L06',
                'name' => 'Centre - Aeroport',
                'origin' => 'Centre Ville',
                'destination' => 'Aeroport',
                'fare_single' => 5,
                'fare_day_pass' => 18,
                'fare_student' => 3,
            ])
            ->assertForbidden();
    }

    public function test_admin_user_can_create_transport_line_from_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.lines.store'), [
                'code' => 'L06',
                'name' => 'Centre - Aeroport',
                'origin' => 'Centre Ville',
                'destination' => 'Aeroport',
                'description' => 'Simple airport connection line.',
                'fare_single' => 5,
                'fare_day_pass' => 18,
                'fare_student' => 3,
                'active' => '1',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('line_created');

        $this->assertDatabaseHas('transport_lines', [
            'code' => 'L06',
            'name' => 'Centre - Aeroport',
            'origin' => 'Centre Ville',
            'destination' => 'Aeroport',
            'description' => 'Simple airport connection line.',
            'fare_single' => '5.00',
            'fare_day_pass' => '18.00',
            'fare_student' => '3.00',
            'sort_order' => 1,
            'active' => 1,
        ]);

        $line = TransportLine::query()->where('code', 'L06')->first();

        $this->assertNotNull($line);
    }

    public function test_admin_user_can_access_dashboard_and_see_live_metrics(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Ops Admin',
            'email' => 'ops-admin@example.com',
        ]);

        $rider = User::factory()->create([
            'name' => 'Passenger One',
            'email' => 'passenger-one@example.com',
        ]);

        $card = TransportCard::create([
            'user_id' => $rider->id,
            'card_number' => 'NBO-ADMIN-0001',
            'holder_name' => $rider->name,
            'card_type' => 'standard',
            'status' => 'active',
            'balance' => 70,
            'issued_at' => now()->subMonths(2),
            'last_recharged_at' => now()->subDay(),
        ]);

        $ticketOrder = TicketOrder::create([
            'user_id' => $rider->id,
            'reference' => 'TKT-ADMIN-1001',
            'ticket_type' => 'single',
            'journey_date' => now()->addDay()->toDateString(),
            'amount' => 12,
            'status' => 'validated',
            'qr_token' => 'QR-ADMIN-1001',
            'purchased_at' => now()->subHour(),
            'metadata' => [
                'passenger_name' => $rider->name,
                'line_code' => '01',
            ],
        ]);

        Payment::create([
            'user_id' => $rider->id,
            'payable_type' => TicketOrder::class,
            'payable_id' => $ticketOrder->id,
            'provider' => 'virtual',
            'provider_reference' => 'pay-ticket-admin-1001',
            'amount' => 12,
            'currency' => 'mad',
            'status' => 'paid',
            'paid_at' => now()->subHour(),
        ]);

        $recharge = CardRecharge::create([
            'user_id' => $rider->id,
            'transport_card_id' => $card->id,
            'reference' => 'RCH-ADMIN-1001',
            'amount' => 70,
            'balance_before' => 0,
            'balance_after' => 70,
            'payment_method' => 'card',
            'status' => 'completed',
            'recharged_at' => now()->subDay(),
            'metadata' => [
                'holder_name' => $rider->name,
            ],
        ]);

        Payment::create([
            'user_id' => $rider->id,
            'payable_type' => CardRecharge::class,
            'payable_id' => $recharge->id,
            'provider' => 'virtual',
            'provider_reference' => 'pay-recharge-admin-1001',
            'amount' => 70,
            'currency' => 'mad',
            'status' => 'paid',
            'paid_at' => now()->subDay(),
        ]);

        SupportRequest::create([
            'user_id' => $rider->id,
            'handled_by_id' => $admin->id,
            'reference' => 'SUP-ADMIN-1001',
            'category' => 'complaint',
            'subject' => 'Recharge delayed',
            'message' => 'The recharge confirmation took too long.',
            'status' => 'open',
        ]);

        ServiceAppointment::create([
            'user_id' => $rider->id,
            'reference' => 'APT-ADMIN-1001',
            'service_type' => 'recharge',
            'subject' => 'Card verification',
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '10:30:00',
            'status' => 'requested',
        ]);

        Promotion::create([
            'title' => 'Student Spring Offer',
            'slug' => 'student-spring-offer',
            'summary' => 'Reduced pricing for student cards during the spring campaign.',
            'description' => 'Discounted fares for student renewals.',
            'audience' => 'Students',
            'discount_value' => 15,
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addWeek()->toDateString(),
            'active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin operations dashboard')
            ->assertSee('Passenger accounts')
            ->assertSee('MAD 82.00')
            ->assertSee('Open service queue')
            ->assertSee('Recent support requests')
            ->assertSee('Student Spring Offer');
    }
}

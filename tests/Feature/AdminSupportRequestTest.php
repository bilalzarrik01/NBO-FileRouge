<?php

namespace Tests\Feature;

use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSupportRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_can_view_support_requests_page(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'name' => 'Passenger One',
            'email' => 'passenger@example.com',
        ]);

        $supportRequest = SupportRequest::create([
            'user_id' => $user->id,
            'reference' => 'SUP-20260424-ABC123',
            'category' => 'complaint',
            'subject' => 'Recharge issue',
            'message' => 'The recharge has not appeared on my card yet.',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.support-requests.index'))
            ->assertOk()
            ->assertSee('Support Requests')
            ->assertSee($supportRequest->reference)
            ->assertSee('Recharge issue')
            ->assertSee('Passenger One');
    }

    public function test_non_admin_user_can_not_access_support_requests_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.support-requests.index'))
            ->assertForbidden();
    }

    public function test_admin_user_can_update_support_request_status_and_response(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $supportRequest = SupportRequest::create([
            'user_id' => $user->id,
            'reference' => 'SUP-20260424-XYZ789',
            'category' => 'question',
            'subject' => 'Where is my ticket?',
            'message' => 'I paid for a ticket and need help finding the QR code.',
            'status' => 'open',
            'response' => null,
            'responded_at' => null,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.support-requests.update', $supportRequest), [
                'status' => 'resolved',
                'response' => 'The QR ticket is now available in your subscriptions page.',
                'filter_status' => 'all',
            ])
            ->assertRedirect(route('admin.support-requests.index'))
            ->assertSessionHas('support_request_updated');

        $this->assertDatabaseHas('support_requests', [
            'id' => $supportRequest->id,
            'status' => 'resolved',
            'response' => 'The QR ticket is now available in your subscriptions page.',
            'handled_by_id' => $admin->id,
        ]);

        $this->assertNotNull($supportRequest->fresh()->responded_at);
    }
}

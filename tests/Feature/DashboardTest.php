<?php

namespace Tests\Feature;

use App\Models\CateringEvent;
use App\Models\Client;
use App\Models\MenuPackage;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $this->actingAs($user = User::factory()->create());

        $this->get('/dashboard')->assertOk();
    }

    public function test_dashboard_shows_upcoming_event_staffing_dispatch()
    {
        $this->actingAs(User::factory()->create());

        $client = Client::create([
            'client_name' => 'Taylor Client',
            'client_phone' => '+639171234567',
        ]);
        $venue = Venue::create([
            'venue_address' => '123 Main Street',
        ]);
        $package = MenuPackage::create([
            'menu_package_name' => 'Event Package',
            'per_head_cost' => 500,
        ]);

        CateringEvent::create([
            'booking_id' => 'BK-100',
            'client_id' => $client->client_id,
            'venue_id' => $venue->venue_id,
            'package_id' => $package->package_id,
            'event_date' => now()->addDay()->toDateString(),
            'guest_count' => 41,
            'extra_waiter_count' => 3,
            'waiter_rate' => 100,
            'total_event_cost' => 20800,
            'deposit_amount' => 5000,
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Upcoming Staffing Dispatch')
            ->assertSee('BK-100')
            ->assertSee('3 / 3')
            ->assertSee('Ready');
    }
}

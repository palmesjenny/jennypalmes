<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CateringEvent;
use App\Models\MenuPackage;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CateringEventApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_endpoint_returns_only_fields_needed_for_package_selection(): void
    {
        MenuPackage::create([
            'menu_package_name' => 'Zebra',
            'per_head_cost' => 450,
        ]);
        MenuPackage::create([
            'menu_package_name' => 'Amber',
            'per_head_cost' => 300,
        ]);

        $this->getJson('/api/catering-events/create')
            ->assertOk()
            ->assertExactJson([
                'packages' => [
                    [
                        'package_id' => 2,
                        'menu_package_name' => 'Amber',
                        'per_head_cost' => 300,
                    ],
                    [
                        'package_id' => 1,
                        'menu_package_name' => 'Zebra',
                        'per_head_cost' => 450,
                    ],
                ],
            ]);
    }

    public function test_event_creation_formats_contact_data_and_calculates_cost(): void
    {
        $package = MenuPackage::create([
            'menu_package_name' => 'Classic',
            'per_head_cost' => 450,
        ]);

        $response = $this->postJson('/api/catering-events', [
            'booking_id' => 'BOOK-001',
            'client_name' => 'Test Client',
            'client_phone' => '0912 345 6789',
            'venue_address' => '<b>Grand Hall</b>' . "\n" . ' Main Street',
            'package_id' => $package->package_id,
            'event_date' => '2026-12-01',
            'guest_count' => 40,
            'extra_waiter_count' => 2,
            'waiter_rate' => 100,
            'deposit_amount' => 5000,
        ]);

        $response->assertCreated();
        $this->assertSame('+639123456789', Client::firstOrFail()->client_phone);
        $this->assertSame('Grand Hall Main Street', Venue::firstOrFail()->venue_address);
        $this->assertSame('18200.00', CateringEvent::firstOrFail()->total_event_cost);
    }

    public function test_event_creation_rejects_insufficient_waiter_staffing(): void
    {
        $package = MenuPackage::create([
            'menu_package_name' => 'Classic',
            'per_head_cost' => 450,
        ]);

        $this->postJson('/api/catering-events', [
            'booking_id' => 'BOOK-002',
            'client_name' => 'Test Client',
            'client_phone' => '09123456789',
            'venue_address' => 'Grand Hall',
            'package_id' => $package->package_id,
            'event_date' => '2026-12-01',
            'guest_count' => 21,
            'extra_waiter_count' => 1,
            'waiter_rate' => 100,
            'deposit_amount' => 0,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('extra_waiter_count');

        $this->assertDatabaseCount('catering_events', 0);
    }
}

<?php

namespace Tests\Feature;

use App\Models\MenuPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_api_returns_expected_metrics(): void
    {
        MenuPackage::create([
            'menu_package_name' => 'Wedding Package',
            'per_head_cost' => 500,
        ]);

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJson([
                'total_events' => 0,
                'total_clients' => 0,
                'total_packages' => 1,
                'total_revenue' => 0,
            ]);
    }
}

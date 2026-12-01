<?php

namespace App\Http\Controllers;

use App\Models\CateringEvent;
use App\Models\Client;
use App\Models\MenuPackage;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $upcomingEvents = CateringEvent::with([
            'client',
            'venue',
            'menuPackage',
        ])
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalEvents' => CateringEvent::count(),
            'totalClients' => Client::count(),
            'totalPackages' => MenuPackage::count(),
            'totalRevenue' => CateringEvent::sum('total_event_cost'),
            'recentEvents' => CateringEvent::with([
                'client',
                'venue',
                'menuPackage',
            ])->latest()->take(5)->get(),
            'upcomingEvents' => $upcomingEvents,
            'packages' => MenuPackage::query()
                ->select(['package_id', 'menu_package_name', 'per_head_cost'])
                ->orderBy('menu_package_name')
                ->get(),
        ]);
    }
}

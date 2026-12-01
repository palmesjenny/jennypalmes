<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CateringEvent;
use App\Models\Client;
use App\Models\MenuPackage;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_events' => CateringEvent::count(),
            'total_clients' => Client::count(),
            'total_packages' => MenuPackage::count(),
            'total_revenue' => CateringEvent::sum('total_event_cost'),
            'recent_events' => CateringEvent::with([
                'client',
                'venue',
                'menuPackage',
            ])->latest()->take(5)->get(),
        ]);
    }
}

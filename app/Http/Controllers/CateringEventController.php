<?php

namespace App\Http\Controllers;

use App\Models\CateringEvent;
use App\Models\MenuPackage;
use App\Http\Requests\StoreCateringEventRequest;
use App\Http\Requests\UpdateCateringEventRequest;
use App\Services\CateringService;

class CateringEventController extends Controller
{
    protected $service;

    public function __construct(CateringService $service)
    {
        $this->service = $service;
    }

    // Display all catering events
    public function index()
    {
        $events = CateringEvent::with([
            'client',
            'venue',
            'menuPackage'
        ])->latest()->paginate(10);

        return response()->json($events);
    }

    // Return data needed by the creation interface
    public function create()
    {
        return response()->json([
            'packages' => MenuPackage::query()
                ->select(['package_id', 'menu_package_name', 'per_head_cost'])
                ->orderBy('menu_package_name')
                ->get(),
        ]);
    }

    // Save a new catering event
    public function store(StoreCateringEventRequest $request)
    {
        $event = $this->service->createEvent(
            $request->validated()
        );

        return response()->json([
            'message' => 'Catering event created successfully.',
            'data' => $event->load([
                'client',
                'venue',
                'menuPackage'
            ])
        ], 201);
    }

    // Update an existing catering event
    public function update(
        UpdateCateringEventRequest $request,
        $id
    ) {
        $event = $this->service->updateEvent(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Catering event updated successfully.',
            'data' => $event
        ]);
    }
}

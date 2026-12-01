<?php

namespace App\Http\Controllers;

use App\Models\MenuPackage;
use App\Http\Requests\StoreMenuPackageRequest;
use App\Http\Requests\UpdateMenuPackageRequest;
use App\Services\CateringService;

class MenuPackageController extends Controller
{
    protected $service;

    public function __construct(CateringService $service)
    {
        $this->service = $service;
    }

    // Display menu packages
    public function index()
    {
        return response()->json(
            MenuPackage::with('cateringEvents') // Eager load related catering events
                ->latest()
                ->paginate(10)
        );
    }

    // Return creation interface data
    public function create()
    {
        return response()->json([
            'message' => 'Ready to create a menu package.'
        ]);
    }

    // Store menu package
    public function store(StoreMenuPackageRequest $request)
    {
        $package = $this->service->createPackage(
            $request->validated()
        );

        return response()->json([
            'message' => 'Menu package created successfully.',
            'data' => $package
        ], 201);
    }

    // Update menu package
    public function update(
        UpdateMenuPackageRequest $request,
        $id
    ) {
        $package = $this->service->updatePackage(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Menu package updated successfully.',
            'data' => $package
        ]);
    }
}


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\CateringEventController;
use App\Http\Controllers\MenuPackageController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('api.dashboard');

Route::get('/catering-events', [CateringEventController::class, 'index'])
    ->name('api.catering-events.index');
Route::get('/catering-events/create', [CateringEventController::class, 'create'])
    ->name('api.catering-events.create');
Route::post('/catering-events', [CateringEventController::class, 'store'])
    ->name('api.catering-events.store');
Route::put('/catering-events/{id}', [CateringEventController::class, 'update'])
    ->name('api.catering-events.update');

Route::get('/menu-packages', [MenuPackageController::class, 'index'])
    ->name('api.menu-packages.index');
Route::get('/menu-packages/create', [MenuPackageController::class, 'create'])
    ->name('api.menu-packages.create');
Route::post('/menu-packages', [MenuPackageController::class, 'store'])
    ->name('api.menu-packages.store');
Route::put('/menu-packages/{id}', [MenuPackageController::class, 'update'])
    ->name('api.menu-packages.update');

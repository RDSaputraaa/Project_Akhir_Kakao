<?php

use App\Http\Controllers\Admin\CocoaLocationController;
use App\Http\Controllers\Admin\KecamatanClimateIndexController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MapClimateIndexController;
use App\Http\Controllers\MapCocoaLocationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'map')->name('map');
Route::get('/map-data/cocoa-locations', MapCocoaLocationController::class)->name('map.cocoa-locations');
Route::get('/map-data/climate-indices', MapClimateIndexController::class)->name('map.climate-indices');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/locations', [CocoaLocationController::class, 'index'])->name('locations.index');
    Route::get('/locations/create', [CocoaLocationController::class, 'create'])->name('locations.create');
    Route::post('/locations', [CocoaLocationController::class, 'store'])->name('locations.store');
    Route::get('/locations/{cocoaLocation}/edit', [CocoaLocationController::class, 'edit'])->name('locations.edit');
    Route::put('/locations/{cocoaLocation}', [CocoaLocationController::class, 'update'])->name('locations.update');
    Route::delete('/locations/{cocoaLocation}', [CocoaLocationController::class, 'destroy'])->name('locations.destroy');

    Route::get('/climate-indices', [KecamatanClimateIndexController::class, 'index'])->name('climate.index');
    Route::get('/climate-indices/create', [KecamatanClimateIndexController::class, 'create'])->name('climate.create');
    Route::post('/climate-indices', [KecamatanClimateIndexController::class, 'store'])->name('climate.store');
    Route::get('/climate-indices/{climateIndex}/edit', [KecamatanClimateIndexController::class, 'edit'])->name('climate.edit');
    Route::put('/climate-indices/{climateIndex}', [KecamatanClimateIndexController::class, 'update'])->name('climate.update');
    Route::delete('/climate-indices/{climateIndex}', [KecamatanClimateIndexController::class, 'destroy'])->name('climate.destroy');
});

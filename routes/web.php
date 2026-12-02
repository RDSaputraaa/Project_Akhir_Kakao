<?php

use App\Http\Controllers\Admin\CocoaLocationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MapCocoaLocationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'map')->name('map');
Route::get('/map-data/cocoa-locations', MapCocoaLocationController::class)->name('map.cocoa-locations');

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
});

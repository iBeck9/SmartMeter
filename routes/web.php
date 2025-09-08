<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\Object1CController;
use App\Http\Controllers\DeviceTypeController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ShieldController;
use App\Http\Controllers\ShieldImageController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\PanelImageController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); 
});

Route::middleware(['auth'])->group(function () {
    Route::get('/addresses', [AddressController::class, 'index'])->name('address.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('address.store');
    Route::get('/addresses/{address}/edit', [AddressController::class, 'edit'])->name('address.edit');
    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('address.update');
    Route::get('/addresses/{address}', [AddressController::class, 'destroy'])->name('address.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/objects1c', [Object1CController::class, 'index'])->name('objects1c.index');
    Route::post('/objects1c', [Object1CController::class, 'store'])->name('objects1c.store');
    Route::get('/objects1c/{object1c}/edit', [Object1CController::class, 'edit'])->name('objects1c.edit');
    Route::put('/objects1c/{object1c}', [Object1CController::class, 'update'])->name('objects1c.update');
    Route::get('/objects1c/{object1c}', [Object1CController::class, 'destroy'])->name('objects1c.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/device-types', [DeviceTypeController::class, 'index'])->name('device-types.index');
    Route::post('/device-types', [DeviceTypeController::class, 'store'])->name('device-types.store');
    Route::get('/device-types/{device_type}/edit', [DeviceTypeController::class, 'edit'])->name('device-types.edit');
    Route::put('/device-types/{device_type}', [DeviceTypeController::class, 'update'])->name('device-types.update');
    Route::get('/device-types/{device_type}', [DeviceTypeController::class, 'destroy'])->name('device-types.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/panels', [PanelController::class, 'index'])->name('panels.index');
    Route::post('/panels', [PanelController::class, 'store'])->name('panels.store');
    Route::get('/panels/{panel}/edit', [PanelController::class, 'edit'])->name('panels.edit');
    Route::put('/panels/{panel}', [PanelController::class, 'update'])->name('panels.update');
    Route::get('/panels/{panel}', [PanelController::class, 'destroy'])->name('panels.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/panel-images/panel/{panel}', [PanelImageController::class, 'byPanel'])->name('panel-images.by-panel');
    Route::post('/panel-images', [PanelImageController::class, 'store'])->name('panel-images.store');
    Route::get('/panel-images/{panel_image}/edit', [PanelImageController::class, 'edit'])->name('panel-images.edit');
    Route::put('/panel-images/{panel_image}', [PanelImageController::class, 'update'])->name('panel-images.update');
    Route::get('/panel-images/{panel_image}', [PanelImageController::class, 'destroy'])->name('panel-images.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/shields', [ShieldController::class, 'index'])->name('shields.index');
    Route::post('/shields', [ShieldController::class, 'store'])->name('shields.store');
    Route::get('/shields/{shield}/edit', [ShieldController::class, 'edit'])->name('shields.edit');
    Route::put('/shields/{shield}', [ShieldController::class, 'update'])->name('shields.update');
    Route::get('/shields/{shield}', [ShieldController::class, 'destroy'])->name('shields.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/shield-images/shield/{shield}', [ShieldImageController::class, 'byShield'])->name('shield-images.by-shield');
    Route::post('/shield-images', [ShieldImageController::class, 'store'])->name('shield-images.store');
    Route::get('/shield-images/{shield_image}/edit', [ShieldImageController::class, 'edit'])->name('shield-images.edit');
    Route::put('/shield-images/{shield_image}', [ShieldImageController::class, 'update'])->name('shield-images.update');
    Route::get('/shield-images/{shield_image}', [ShieldImageController::class, 'destroy'])->name('shield-images.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/devices/masters', [DeviceController::class, 'getMasterOptions'])->name('devices.masters');
    Route::get('/devices/filters', [DeviceController::class, 'getFilterOptions'])->name('devices.filters');
    Route::get('/devices/search', [DeviceController::class,'search'])->name('devices.search');
    Route::get('/devices/{device}/delete', [DeviceController::class, 'delete'])->name('devices.delete');
    Route::prefix('devices/{device}')->group(function () {
        Route::get('readings', [ReadingController::class, 'index'])->name('devices.readings.index');
        Route::post('readings', [ReadingController::class, 'store'])->name('devices.readings.store');
    });
    Route::resource('devices', DeviceController::class)->except(['show']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/readings', [ReadingController::class, 'indexGeneral'])->name('readings.index');
    Route::get('/readings/filters', [ReadingController::class, 'getFilterOptions'])->name('readings.filters');
    Route::get('/readings/{reading}/edit', [ReadingController::class, 'edit'])->name('readings.edit');
    Route::put('/readings/{reading}', [ReadingController::class, 'update'])->name('readings.update');
    Route::get('/readings/create', [ReadingController::class, 'createGeneral'])->name('readings.create');
    Route::post('/readings', [ReadingController::class, 'storeGeneral'])->name('readings.store');
});

require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
})->name('home');

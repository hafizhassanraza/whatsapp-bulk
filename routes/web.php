<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('devices', DeviceController::class);
Route::get('devices/{device}/scan', [DeviceController::class, 'scan'])->name('devices.scan');
Route::get('devices/{device}/disconnect', [DeviceController::class, 'disconnect'])->name('devices.disconnect');

Route::resource('contacts', ContactController::class);

Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
Route::get('messages/create', [MessageController::class, 'create'])->name('messages.create');
Route::post('messages', [MessageController::class, 'store'])->name('messages.store');

<?php

use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PropertyController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
Route::put('/owner/properties/{property}', [OwnerDashboardController::class, 'update'])->name('owner.properties.update');
Route::patch('/owner/properties/{property}/toggle', [OwnerDashboardController::class, 'toggleStatus'])->name('owner.properties.toggle');
Route::delete('/owner/properties/{property}', [OwnerDashboardController::class, 'destroy'])->name('owner.properties.destroy');

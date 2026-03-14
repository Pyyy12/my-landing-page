<?php

use App\Models\Service;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Route Halaman Depan
Route::get('/', function () {
    $services = Service::all(); // Mengambil data untuk landing page
    return view('welcome', compact('services'));
});

// Route Admin
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
Route::delete('/admin/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
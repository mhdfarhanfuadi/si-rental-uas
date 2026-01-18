<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController; // <--- WAJIB DITAMBAHKAN!
use App\Http\Controllers\CustomerController; // Tambahkan juga ini untuk nanti
use App\Http\Controllers\DashboardController; // <--- Tambahkan ini
use App\Http\Controllers\RentalController; // Tambahkan juga ini untuk nanti

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // Langsung arahkan ke login
    return redirect()->route('login');
});

// HAPUS ATAU UBAH ROUTE DASHBOARD LAMA
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ROUTE UNTUK PROJECT KITA
    Route::resource('items', ItemController::class);         // <--- Pastikan penulisannya begini
    Route::resource('customers', CustomerController::class);
    Route::resource('rentals', RentalController::class);
});

require __DIR__.'/auth.php';
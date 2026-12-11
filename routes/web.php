<?php

use App\Http\Controllers\Api\MidtransCallbackController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. HALAMAN PUBLIK (Frontend Klien)
// ==========================================
Route::get('/', function () {
    $portfolios = \App\Models\Portfolio::oldest()
        ->orderBy('id', 'asc')
        ->take(3)
        ->get();

    return view('welcome', compact('portfolios'));
})->name('home');

Route::get('/gallery', [PortfolioController::class, 'publicIndex'])->name('gallery');
Route::get('/keahlian', function () {
    return view('public.expertise');
})->name('expertise');
Route::get('/services', [PackageController::class, 'publicIndex'])->name('services');
Route::get('/book-now', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book-now', [BookingController::class, 'store'])->name('booking.store');

// ==========================================
// JEMBATAN REDIRECT (Di Luar Grup Admin)
// ==========================================
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// ==========================================
// 2. HALAMAN ADMIN (Backend CMS)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('portfolios', PortfolioController::class);
    Route::resource('packages', PackageController::class);
    
    // Booking Management
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    
    // Rute API Polling untuk Auto-Refresh Data Booking
    Route::get('bookings-fetch', [BookingController::class, 'fetchBookings'])->name('bookings.fetch');
});

// ==========================================
// 3. MANAJEMEN PROFIL ADMIN (Bawaan Breeze)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/midtrans-callback', [MidtransCallbackController::class, 'handleCallback']);
Route::post('/bookings/{booking}/mark-as-paid', [BookingController::class, 'markAsPaid'])->name('booking.mark-as-paid');

require __DIR__.'/auth.php';
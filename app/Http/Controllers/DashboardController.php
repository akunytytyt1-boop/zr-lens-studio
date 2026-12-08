<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Package;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin.
     */
    public function index()
    {
        // 1. Mengambil ringkasan statistik
        $portfolioCount = Portfolio::count();
        $packageCount = Package::count();
        $pendingBookingCount = Booking::where('status', 'pending')->count();

        // 2. Mengambil 5 booking terbaru untuk "Quick View" di Dashboard
        $recentBookings = Booking::with('package')->latest()->take(5)->get();

        return view('dashboard', compact(
            'portfolioCount', 
            'packageCount', 
            'pendingBookingCount', 
            'recentBookings'
        ));
    }
}
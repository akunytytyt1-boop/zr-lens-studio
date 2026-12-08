<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    /**
     * Menampilkan form booking (Frontend Klien)
     */
    public function create()
    {
        $packages = Package::select('id', 'name', 'price')->get();
        return view('public.booking', compact('packages'));
    }

    /**
     * Menyimpan data pengajuan booking (Frontend Klien)
     */
    /**
 * Menyimpan data pengajuan booking (Frontend Klien) & redirect ke WhatsApp
 */
    public function store(Request $request)
{
    $validated = $request->validate([
        'client_name'    => 'required|string|max:255',
        'client_phone'   => 'required|string|max:20',
        'event_date'     => 'required|date|after_or_equal:today',
        'event_location' => 'required|string',
        'package_id'     => 'required|exists:packages,id',
    ]);

    $package = Package::findOrFail($validated['package_id']);
    $totalPrice = $package->price;

    // 1. Simpan Data Booking Awal
    $booking = Booking::create([
        'client_name'    => $validated['client_name'],
        'client_phone'   => $validated['client_phone'],
        'event_date'     => $validated['event_date'],
        'event_location' => $validated['event_location'],
        'package_id'     => $validated['package_id'],
        'total_price'    => $totalPrice,
        'payment_status' => 'unpaid',
        'status'         => 'pending',
    ]);

    // 2. Setup Konfigurasi Midtrans
    Config::$serverKey    = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');
    Config::$isSanitized  = config('midtrans.is_sanitized');
    Config::$is3ds        = config('midtrans.is_3ds');

    // 3. Buat Parameter Transaksi Midtrans
    $params = [
        'transaction_details' => [
            'order_id'     => 'ZR-' . $booking->id . '-' . time(),
            'gross_amount' => (int) $totalPrice,
        ],
        'customer_details' => [
            'first_name' => $booking->client_name,
            'phone'      => $booking->client_phone,
        ],
        'item_details' => [
            [
                'id'       => $package->id,
                'price'    => (int) $package->price,
                'quantity' => 1,
                'name'     => substr($package->name, 0, 50),
            ]
        ],
        'callbacks' => [
        'finish' => url('/') . '?status=success',
        ]
    ];

    // 4. Generate Snap Token
    $snapToken = Snap::getSnapToken($params);
    $booking->update(['snap_token' => $snapToken]);

    return view('public.checkout', compact('booking', 'snapToken', 'package'));
}

    /**
     * Menampilkan daftar pengajuan booking di CMS Admin (Read).
     */
    public function index()
    {
        $bookings = Booking::with('package')->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Mengubah status pengajuan booking (Update Status).
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted'
        ]);

        $booking->update($validated);

        return back()->with('success', 'Status booking atas nama ' . $booking->client_name . ' berhasil diperbarui menjadi ' . ucfirst($validated['status']) . '.');
    }

    /**
     * API Polling untuk mengecek total jumlah booking (JSON)
     */
    public function fetchBookings()
{
    return response()->json([
        'count'     => Booking::count(),
        'latest_id' => Booking::max('id'),
        'paid'      => Booking::where('payment_status', 'paid')->count(),
    ])->header('Cache-Control', 'no-store');
}
    public function markAsPaid(Booking $booking)
{
    $booking->update([
        'payment_status' => 'paid',
        'status'         => 'contacted',
    ]);

    return response()->json(['status' => 'success']);
}
}
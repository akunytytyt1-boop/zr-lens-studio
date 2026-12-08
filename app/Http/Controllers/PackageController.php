<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Menampilkan daftar paket (Read).
     */
    public function index()
    {
        $packages = Package::orderBy('price', 'asc')->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Menampilkan formulir tambah paket baru.
     */
    public function create()
    {
        return view('admin.packages.create');
    }

    /**
     * Menyimpan data paket ke database (Create).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'description' => 'required|string',
        ]);

        Package::create($validated);

        return redirect()->route('admin.packages.index')
                         ->with('success', 'Paket layanan berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit paket.
     */
    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    /**
     * Memperbarui data paket di database (Update).
     */
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'description' => 'required|string',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages.index')
                         ->with('success', 'Paket layanan berhasil diperbarui.');
    }

    /**
     * Menghapus data paket (Delete).
     */
    public function destroy(Package $package)
    {
        // Pengecekan opsional: Pastikan tidak ada booking yang masih terikat sebelum menghapus
        if ($package->bookings()->count() > 0) {
            return back()->with('error', 'Gagal menghapus! Paket ini sedang digunakan oleh klien pada data Booking.');
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
                         ->with('success', 'Paket layanan berhasil dihapus.');
    }
    /**
     * Menampilkan daftar paket untuk klien publik (Frontend).
     */
    public function publicIndex()
    {
        // Mengambil semua paket, urutkan dari harga terendah ke tertinggi
        $packages = \App\Models\Package::orderBy('price', 'asc')->get();
        return view('public.services', compact('packages'));
    }
}
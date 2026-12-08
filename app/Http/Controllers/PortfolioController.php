<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    /**
     * Menampilkan daftar portofolio (Read).
     */
    public function index()
    {
        // Menampilkan data terbaru di atas, dipaginasi 10 item per halaman
        $portfolios = Portfolio::latest()->paginate(10);
        return view('admin.portfolios.index', compact('portfolios'));
    }

    /**
     * Menampilkan formulir tambah portofolio.
     */
    public function create()
    {
        return view('admin.portfolios.create');
    }

    /**
     * Menyimpan portofolio baru ke database dan mengunggah gambar (Create).
     */
    public function store(Request $request)
{
    // 1. Validasi Input Form
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'category'    => 'required|string',
        'description' => 'nullable|string',
        'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
    ]);

    // 2. Upload Foto ke Storage
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('portfolios', 'public');
        $validated['image_path'] = $imagePath;
        unset($validated['image']); // Hapus key 'image' agar tidak bentrok dengan kolom database
    }

    // 3. Simpan ke Database
    Portfolio::create($validated);

    return redirect()->route('admin.portfolios.index')
                     ->with('success', 'Portofolio berhasil ditambahkan.');
}

    /**
     * Menampilkan formulir edit portofolio.
     */
    public function edit(Portfolio $portfolio)
    {
        // Implicit Route Binding otomatis mengambil data $portfolio dari ID di URL
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    /**
     * Memperbarui data portofolio dan mengganti gambar jika ada yang baru (Update).
     */
    public function update(Request $request, Portfolio $portfolio)
    {
        // 1. Validasi Input (gambar tidak wajib saat update)
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|in:wedding,event,graduation',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 2. Proses Cek dan Update Gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika file tersebut ada
            if ($portfolio->image_path && Storage::disk('public')->exists($portfolio->image_path)) {
                Storage::disk('public')->delete($portfolio->image_path);
            }

            // Unggah gambar baru
            $imagePath = $request->file('image')->store('portfolios', 'public');
            $validated['image_path'] = $imagePath;
        }

        // 3. Update data di Database
        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portofolio berhasil diperbarui.');
    }

    /**
     * Menghapus portofolio dari database dan storage (Delete).
     */
    public function destroy(Portfolio $portfolio)
    {
        // 1. Hapus file fisik gambar dari storage
        if ($portfolio->image_path && Storage::disk('public')->exists($portfolio->image_path)) {
            Storage::disk('public')->delete($portfolio->image_path);
        }

        // 2. Hapus record dari database
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * (Opsional) Method untuk menampilkan galeri publik
     */
    public function publicIndex()
    {
        $portfolios = Portfolio::latest()->get();
        return view('public.gallery', compact('portfolios'));
    }
}
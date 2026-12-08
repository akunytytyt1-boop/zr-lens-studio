<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->paginate(10);
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        return view('admin.portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|in:wedding,event,graduation',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $validated['image_path'] = $this->saveImage($request->file('image'));
        unset($validated['image']);

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|in:wedding,event,graduation',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($portfolio->image_path);
            $validated['image_path'] = $this->saveImage($request->file('image'));
        }
        unset($validated['image']);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $this->deleteImage($portfolio->image_path);
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
                         ->with('success', 'Portofolio berhasil dihapus.');
    }

    public function publicIndex()
    {
        $portfolios = Portfolio::latest()->get();
        return view('public.gallery', compact('portfolios'));
    }

    /**
     * Simpan file ke public/portfolios dan kembalikan path relatif.
     */
    private function saveImage(UploadedFile $file): string
    {
        $dir = public_path('portfolios');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return 'portfolios/' . $name;
    }

    /**
     * Hapus file lama, hanya jika memang ada di public/portfolios.
     */
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'portfolios/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
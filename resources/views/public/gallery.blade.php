<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Portofolio - ZR LENS STUDIO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-neutral-950 text-neutral-200 flex flex-col min-h-screen">

    <!-- Navbar Publik -->
    @include('partials.navbar')

    <!-- Header Section -->
    <header class="pt-36 md:pt-32 pb-12 px-4 text-center bg-gradient-to-b from-neutral-900 to-neutral-950">
        <div class="max-w-3xl mx-auto">
            <span class="text-amber-500 text-xs sm:text-sm font-bold tracking-[0.2em] uppercase block mb-3">Koleksi Visual</span>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4">Galeri Hasil Karya</h1>
            <p class="text-neutral-400 text-base md:text-lg">
                Dokumentasi momen sinematik dan fotografi pilihan dari ZR LENS STUDIO.
            </p>
        </div>
    </header>

    <!-- Content Grid: Semua Koleksi Dokumentasi -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-white">Semua Koleksi Dokumentasi</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($portfolios as $portfolio)
                <div class="group relative rounded-2xl overflow-hidden bg-neutral-900 border border-neutral-800 shadow-xl">
                    @if($portfolio->image_path)
                        <img src="{{ asset($portfolio->image_path) }}" alt="{{ $portfolio->title }}" loading="lazy" class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="w-full h-64 flex items-center justify-center text-neutral-600 font-medium bg-neutral-800">Tidak ada gambar</div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-950/40 to-transparent opacity-80 group-hover:opacity-95 transition-opacity"></div>
                    <div class="absolute bottom-0 p-6 w-full">
                        <span class="inline-block px-3 py-1 bg-amber-600/90 text-white text-[10px] font-bold uppercase tracking-widest rounded-full mb-2">
                            {{ ucfirst($portfolio->category) }}
                        </span>
                        <h3 class="text-xl font-bold text-white mb-1">{{ $portfolio->title }}</h3>
                        @if($portfolio->description)
                            <p class="text-xs text-neutral-300 line-clamp-2 opacity-90">{{ $portfolio->description }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center border-2 border-dashed border-neutral-800 rounded-2xl">
                    <p class="text-neutral-500">Belum ada portofolio yang diunggah.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-neutral-950 border-t border-neutral-900 py-8 text-center text-xs text-neutral-500 mt-12">
        <p>© {{ date('Y') }} ZR LENS STUDIO. All rights reserved.</p>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan & Paket Harga - ZR LENS STUDIO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-neutral-950 text-neutral-200 flex flex-col min-h-screen">

    <!-- Navigation Bar (Sama dengan Beranda) -->
     @include('partials.navbar')
    <nav class="fixed w-full z-50 bg-neutral-950/90 backdrop-blur-md border-b border-neutral-900 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="ZR LENS STUDIO Logo" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform">
                        <span class="text-xl font-bold text-white tracking-widest uppercase hover:text-amber-500 transition-colors"></span>
                </a>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition">Beranda</a>
                    <a href="{{ route('home') }}#about" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition">Profil</a>
                    <a href="{{ route('gallery') }}" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition">Portofolio</a>
                    <a href="{{ route('home') }}#expertise" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition">Keahlian</a>
                    <a href="{{ route('services') }}" class="text-sm font-medium text-amber-500 transition">Layanan</a>
                    <a href="{{ route('booking.create') }}" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold tracking-wider uppercase rounded-full transition shadow-[0_0_15px_rgba(217,119,6,0.3)]">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <header class="pt-36 md:pt-32 pb-16 px-4 text-center bg-gradient-to-b from-neutral-900 to-neutral-950">
        <div class="max-w-3xl mx-auto">
            <span class="text-amber-500 text-sm font-bold tracking-[0.2em] uppercase block mb-4">Investasi Visual Anda</span>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Pilihan Layanan & Paket</h1>
            <p class="text-neutral-400 text-lg leading-relaxed">
                Kami menawarkan transparansi harga dengan kualitas produksi tanpa kompromi. Pilih paket yang paling sesuai dengan skala dan kebutuhan acara Anda.
            </p>
        </div>
    </header>

    <!-- Pricing Packages Grid -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($packages as $package)
                <!-- Pricing Card -->
                <div class="relative flex flex-col bg-neutral-900 rounded-3xl p-8 border border-neutral-800 shadow-xl hover:shadow-2xl hover:shadow-amber-900/20 hover:-translate-y-2 hover:border-neutral-700 transition-all duration-300 group">
                    
                    <!-- Dekorasi Aksen -->
                    <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-30 group-hover:text-amber-500 transition-opacity">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-white mb-2">{{ $package->name }}</h2>
                        <div class="flex items-baseline gap-1">
                            <span class="text-sm font-semibold text-neutral-400">Rp</span>
                            <span class="text-4xl font-extrabold text-white">{{ number_format($package->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- List Deskripsi/Fitur -->
                    <!-- Fungsi nl2br(e()) akan mengubah baris baru di database (textarea) menjadi tag <br> -->
                    <div class="flex-grow mb-8 text-neutral-300 text-sm leading-relaxed space-y-3 relative z-10">
                        @php
                            // Mengpecah deskripsi berdasarkan baris baru agar bisa dilooping menjadi list dengan ikon ceklis
                            $features = explode("\n", $package->description);
                        @endphp
                        
                        <ul class="space-y-4">
                            @foreach($features as $feature)
                                @if(trim($feature) !== '')
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-amber-500 mr-3 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>

                    <!-- Tombol Aksi (Mengirim ID paket ke halaman booking via URL Parameter) -->
                    <div class="mt-auto pt-6 border-t border-neutral-800 relative z-10">
                        <a href="{{ route('booking.create', ['package' => $package->id]) }}" 
                           class="w-full inline-flex justify-center items-center px-6 py-3.5 bg-neutral-800 hover:bg-amber-600 border border-transparent rounded-xl font-bold text-sm text-white tracking-widest uppercase transition-colors group-hover:shadow-[0_0_15px_rgba(217,119,6,0.4)]">
                            Pilih Paket Ini
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center border-2 border-dashed border-neutral-800 rounded-3xl">
                    <p class="text-neutral-500 font-medium">Daftar paket layanan sedang dalam pembaruan.</p>
                </div>
            @endforelse
        </div>
        
    </main>

    <!-- Footer -->
    <footer class="bg-neutral-950 border-t border-neutral-900 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <span class="text-2xl font-bold text-white tracking-widest uppercase block">ZR LENS</span>
                <p class="text-sm text-neutral-500 mt-2">&copy; {{ date('Y') }} ZR Lens Studio. Hak cipta dilindungi.</p>
            </div>
            <div class="flex gap-6">
                <a href="#" class="text-neutral-500 hover:text-amber-500 transition">Instagram</a>
                <a href="#" class="text-neutral-500 hover:text-amber-500 transition">WhatsApp</a>
            </div>
        </div>
    </footer>

</body>
</html>
<nav class="fixed top-0 left-0 w-full z-50 bg-neutral-950/90 backdrop-blur-md border-b border-neutral-900 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Baris Utama: Logo & Tombol Booking (Tampil di Mobile & Desktop) -->
        <div class="flex justify-between items-center h-16 md:h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="ZR LENS STUDIO Logo" class="h-9 md:h-10 w-auto object-contain group-hover:scale-105 transition-transform">
            </a>

            <!-- Navigation Links (Desktop) -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium {{ request()->routeIs('home') ? 'text-amber-500' : 'text-neutral-300 hover:text-amber-500' }} transition-colors">Beranda</a>
                <a href="{{ route('home') }}#about" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Profil</a>
                <a href="{{ route('gallery') }}" class="text-sm font-medium {{ request()->routeIs('gallery') ? 'text-amber-500' : 'text-neutral-300 hover:text-amber-500' }} transition-colors">Portofolio</a>
                <a href="{{ route('expertise') }}" class="text-sm font-medium {{ request()->routeIs('expertise') ? 'text-amber-500' : 'text-neutral-300 hover:text-amber-500' }} transition-colors">Keahlian</a>
                <a href="{{ route('services') }}" class="text-sm font-medium {{ request()->routeIs('services') ? 'text-amber-500' : 'text-neutral-300 hover:text-amber-500' }} transition-colors">Layanan</a>
                <a href="{{ route('home') }}#instagram" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Instagram</a>

                {{-- @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-amber-500 hover:text-amber-400 transition-colors">
                        Dashboard Admin
                    </a>
                @endauth --}}

                <a href="{{ route('booking.create') }}" class="btn-motion px-6 py-2.5 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold tracking-widest uppercase rounded-full transition-all shadow-[0_0_20px_rgba(217,119,6,0.3)] hover:shadow-[0_0_30px_rgba(217,119,6,0.5)]">
                    Book Now
                </a>
            </div>

            <!-- Tombol Booking Cepat (Mobile) -->
            <div class="flex md:hidden items-center gap-2">
                <a href="{{ route('booking.create') }}" class="px-4 py-2 bg-amber-600 active:bg-amber-700 text-white text-xs font-bold tracking-wider uppercase rounded-full shadow-[0_0_15px_rgba(217,119,6,0.4)]">
                    Book Now
                </a>
            </div>
        </div>

        <!-- Baris Kedua Khusus Mobile: Akses Semua Halaman -->
        <div class="flex md:hidden items-center justify-between gap-4 overflow-x-auto py-2.5 border-t border-neutral-900 text-xs font-medium whitespace-nowrap">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-amber-500 font-bold' : 'text-neutral-300 hover:text-amber-500' }}">Beranda</a>
            <a href="{{ route('home') }}#about" class="text-neutral-300 hover:text-amber-500">Profil</a>
            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'text-amber-500 font-bold' : 'text-neutral-300 hover:text-amber-500' }}">Portofolio</a>
            <a href="{{ route('expertise') }}" class="{{ request()->routeIs('expertise') ? 'text-amber-500 font-bold' : 'text-neutral-300 hover:text-amber-500' }}">Keahlian</a>
            <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'text-amber-500 font-bold' : 'text-neutral-300 hover:text-amber-500' }}">Layanan</a>
            <a href="{{ route('home') }}#instagram" class="text-neutral-300 hover:text-amber-500">Instagram</a>
        </div>
    </div>
</nav>
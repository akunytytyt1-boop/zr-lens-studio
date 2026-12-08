<x-app-layout>
    <div x-data="{ loaded: false }" 
         x-init="setTimeout(() => loaded = true, 100)" 
         class="py-8 px-4 sm:px-6 lg:px-8 space-y-8 min-h-screen">
        
        <!-- ==========================================
             1. HERO CARD (Animasi Slide Down)
        =========================================== -->
        <div class="transform transition-all duration-700 ease-out"
             :class="loaded ? 'translate-y-0 opacity-100' : '-translate-y-8 opacity-0'">
            
            <div class="relative overflow-hidden rounded-3xl bg-neutral-900/70 border border-neutral-800/80 backdrop-blur-xl p-8 shadow-2xl group hover:border-amber-500/40 transition-all duration-500">
                <!-- Ambient Glow Background -->
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-amber-500/10 rounded-full blur-[120px] pointer-events-none group-hover:bg-amber-500/20 transition-all duration-700"></div>

                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold tracking-widest uppercase mb-3">
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            System Overview V22
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                            Selamat Datang, {{ Auth::user()->name }} 👋
                        </h1>
                        <p class="text-neutral-400 text-sm mt-2 max-w-xl">
                            Kelola galeri visual, paket pemotretan, dan pantau pengajuan jadwal booking masuk secara *real-time* dari panel admin ZR LENS STUDIO.
                        </p>
                    </div>

                    <a href="{{ route('admin.bookings.index') }}" 
                       class="px-6 py-3.5 bg-amber-600 hover:bg-amber-500 active:scale-95 text-white font-bold text-xs uppercase tracking-widest rounded-2xl transition-all duration-300 shadow-[0_0_20px_rgba(217,119,6,0.3)] hover:shadow-[0_0_30px_rgba(217,119,6,0.5)] flex items-center gap-2">
                        <span>Kelola Booking</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- ==========================================
             2. STATS CARDS GRID (Staggered Fade & Motion)
        =========================================== -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Stat Card 1: Total Portofolio -->
            <div class="transform transition-all duration-700 ease-out delay-100"
                 :class="loaded ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
                <div class="p-6 bg-neutral-900/60 backdrop-blur-xl border border-neutral-800/80 rounded-3xl shadow-xl hover:-translate-y-2 hover:border-amber-500/50 hover:shadow-[0_0_30px_rgba(217,119,6,0.15)] transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-neutral-400 uppercase tracking-widest">Total Portofolio</span>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-xl group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition-all duration-300">
                            📷
                        </div>
                    </div>
                    <div class="text-4xl font-black text-white tracking-tight">
                        {{ \App\Models\Portfolio::count() }}
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-neutral-800/50">
                        <span class="text-xs text-neutral-500 font-medium">Karya Terpublikasi</span>
                        <a href="{{ route('admin.portfolios.index') }}" class="text-xs font-bold text-amber-500 hover:underline">Lihat Semua →</a>
                    </div>
                </div>
            </div>

            <!-- Stat Card 2: Paket Layanan -->
            <div class="transform transition-all duration-700 ease-out delay-200"
                 :class="loaded ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
                <div class="p-6 bg-neutral-900/60 backdrop-blur-xl border border-neutral-800/80 rounded-3xl shadow-xl hover:-translate-y-2 hover:border-amber-500/50 hover:shadow-[0_0_30px_rgba(217,119,6,0.15)] transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-neutral-400 uppercase tracking-widest">Paket Layanan</span>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-xl group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition-all duration-300">
                            📦
                        </div>
                    </div>
                    <div class="text-4xl font-black text-white tracking-tight">
                        {{ \App\Models\Package::count() }}
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-neutral-800/50">
                        <span class="text-xs text-neutral-500 font-medium">Paket Aktif</span>
                        <a href="{{ route('admin.packages.index') }}" class="text-xs font-bold text-amber-500 hover:underline">Kelola →</a>
                    </div>
                </div>
            </div>

            <!-- Stat Card 3: Booking Pending -->
            <div class="transform transition-all duration-700 ease-out delay-300"
                 :class="loaded ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
                <div class="p-6 bg-neutral-900/60 backdrop-blur-xl border border-neutral-800/80 rounded-3xl shadow-xl hover:-translate-y-2 hover:border-amber-500/50 hover:shadow-[0_0_30px_rgba(217,119,6,0.15)] transition-all duration-300 group cursor-pointer">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-neutral-400 uppercase tracking-widest">Booking Pending</span>
                        <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center font-bold text-xl group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-neutral-950 transition-all duration-300">
                            ⏳
                        </div>
                    </div>
                    <div class="text-4xl font-black text-amber-400 tracking-tight">
                        {{ \App\Models\Booking::where('status', 'pending')->count() }}
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-neutral-800/50">
                        <span class="text-xs text-amber-400/80 font-medium">Menunggu Konfirmasi</span>
                        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-amber-500 hover:underline">Proses →</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- ==========================================
             3. RECENT BOOKINGS WIDGET (Glass Table Card)
        =========================================== -->
        <div class="transform transition-all duration-700 ease-out delay-400"
             :class="loaded ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
            
            <div class="bg-neutral-900/60 backdrop-blur-xl border border-neutral-800/80 rounded-3xl p-6 sm:p-8 shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-extrabold text-white">Booking Masuk Terbaru</h3>
                        <p class="text-xs text-neutral-400 mt-0.5">5 Pengajuan jadwal sesi pemotretan paling baru</p>
                    </div>
                    <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-amber-500 hover:text-amber-400 transition-colors uppercase tracking-wider">
                        Lihat Semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-800 text-neutral-400 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-4">Klien</th>
                                <th class="py-3 px-4">Tanggal Acara</th>
                                <th class="py-3 px-4">Paket</th>
                                <th class="py-3 px-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-800/60 text-sm">
                            @forelse(\App\Models\Booking::with('package')->latest()->take(5)->get() as $booking)
                                <tr class="hover:bg-neutral-800/40 transition-all duration-200">
                                    <td class="py-4 px-4 font-bold text-white">
                                        {{ $booking->client_name }}
                                        <div class="text-xs text-neutral-500 font-normal">{{ $booking->client_phone }}</div>
                                    </td>
                                    <td class="py-4 px-4 text-neutral-300 text-xs">
                                        {{ \Carbon\Carbon::parse($booking->event_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1 bg-neutral-800 border border-neutral-700/80 text-amber-400 text-xs rounded-full font-medium">
                                            {{ $booking->package->name ?? 'Paket' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $booking->status == 'pending' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-neutral-500 text-xs">
                                        Belum ada data booking masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
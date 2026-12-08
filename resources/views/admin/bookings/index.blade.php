<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-neutral-800 dark:text-neutral-100 leading-tight">
            {{ __('Manajemen Booking Masuk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Session -->
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg relative">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-neutral-900 overflow-hidden shadow-xl sm:rounded-2xl border border-neutral-100 dark:border-neutral-800">
                <div class="p-6 overflow-x-auto">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-200 dark:border-neutral-800">
                                <th class="py-4 px-6 font-semibold text-sm text-neutral-600 dark:text-neutral-400 uppercase tracking-wider">Klien & Kontak</th>
                                <th class="py-4 px-6 font-semibold text-sm text-neutral-600 dark:text-neutral-400 uppercase tracking-wider">Detail Acara</th>
                                <th class="py-4 px-6 font-semibold text-sm text-neutral-600 dark:text-neutral-400 uppercase tracking-wider">Paket Pilihan</th>
                                <th class="py-4 px-6 font-semibold text-sm text-neutral-600 dark:text-neutral-400 uppercase tracking-wider text-right">Status & Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100 dark:divide-neutral-800">
                            
                            @forelse ($bookings as $booking)
                                <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/50 transition-colors {{ $booking->status === 'pending' ? 'bg-amber-50/30 dark:bg-amber-900/10' : '' }}">
                                    
                                    <!-- Kolom Klien -->
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-neutral-900 dark:text-neutral-100 text-base mb-1">{{ $booking->client_name }}</div>
                                        
                                        @php
                                            // Format nomor WA dari '08' ke '628'
                                            $waNumber = preg_replace('/^0/', '62', $booking->client_phone);
                                            // Teks template untuk WhatsApp
                                            $waText = urlencode("Halo {$booking->client_name}, saya dari tim ZR LENS STUDIO ingin mengonfirmasi pengajuan jadwal Anda untuk acara tanggal " . \Carbon\Carbon::parse($booking->event_date)->format('d/m/Y') . ".");
                                        @endphp
                                        
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" 
                                           class="inline-flex items-center text-sm text-emerald-600 dark:text-emerald-500 hover:text-emerald-700 font-medium transition-colors">
                                            <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564c.173.087.289.129.332.202.043.073.043.423-.101.827z"/></svg>
                                            {{ $booking->client_phone }}
                                        </a>
                                    </td>
                                    
                                    <!-- Kolom Acara -->
                                    <td class="py-4 px-6">
                                        <div class="font-medium text-neutral-800 dark:text-neutral-200">
                                            {{ \Carbon\Carbon::parse($booking->event_date)->translatedFormat('l, d F Y') }}
                                        </div>
                                        <div class="text-sm text-neutral-500 dark:text-neutral-400 mt-1 max-w-xs truncate" title="{{ $booking->event_location }}">
                                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $booking->event_location }}
                                        </div>
                                    </td>

                                    <!-- Kolom Paket -->
                                    <td class="py-4 px-6">
                                        <span class="inline-block px-3 py-1 bg-neutral-100 dark:bg-neutral-800 text-neutral-800 dark:text-neutral-200 text-xs font-semibold rounded-lg border border-neutral-200 dark:border-neutral-700">
                                            {{ $booking->package->name ?? 'Paket Terhapus' }}
                                        </span>
                                    </td>

                                    <!-- Kolom Status & Aksi -->
                                    <td class="py-4 px-6 text-right">
                                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="inline-block relative">
                                            @csrf
                                            @method('PATCH')
                                            
                                            <!-- Select Interaktif (Berubah otomatis saat dipilih) -->
                                            <select name="status" onchange="this.form.submit()" 
                                                class="appearance-none cursor-pointer pl-4 pr-8 py-1.5 text-xs font-bold rounded-full border shadow-sm transition-all focus:ring-0 focus:outline-none
                                                {{ $booking->status === 'pending' 
                                                    ? 'bg-amber-100 border-amber-300 text-amber-800 dark:bg-amber-900/30 dark:border-amber-700 dark:text-amber-400' 
                                                    : 'bg-emerald-100 border-emerald-300 text-emerald-800 dark:bg-emerald-900/30 dark:border-emerald-700 dark:text-emerald-400' }}">
                                                
                                                <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }} class="bg-white dark:bg-neutral-800 text-neutral-900 dark:text-white">Menunggu Respon (Pending)</option>
                                                <option value="contacted" {{ $booking->status === 'contacted' ? 'selected' : '' }} class="bg-white dark:bg-neutral-800 text-neutral-900 dark:text-white">Telah Dihubungi (Contacted)</option>
                                            </select>
                                            
                                            <!-- Ikon Dropdown Custom -->
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-current opacity-70">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        </form>
                                        
                                        <div class="mt-2 text-[10px] text-neutral-400">
                                            Masuk: {{ $booking->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-16 px-6 text-center text-neutral-500 dark:text-neutral-400">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-neutral-300 dark:text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <p class="text-lg font-medium">Belum ada pengajuan booking masuk.</p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
                
                @if($bookings->hasPages())
                    <div class="px-6 py-4 border-t border-neutral-200 dark:border-neutral-800 bg-neutral-50 dark:bg-neutral-900/50">
                        {{ $bookings->links() }}
                    </div>
                @endif
                
            </div>
        </div>
    </div>
    <script>
    let currentPendingCount = null;

    function checkNewBookings() {
        fetch("{{ route('admin.bookings.fetch') }}")
            .then(response => response.json())
            .then(data => {
                // Jika ini pengecekan pertama atau jumlah booking pending bertambah
                if (currentPendingCount !== null && data.count > currentPendingCount) {
                    // Memperbarui isi tabel secara langsung tanpa reload halaman
                    window.location.reload(); 
                }
                currentPendingCount = data.count;
            })
            .catch(error => console.error('Error fetching bookings:', error));
    }

    // Cek data baru setiap 10 detik
    setInterval(checkNewBookings, 10000);
</script>
</x-app-layout>
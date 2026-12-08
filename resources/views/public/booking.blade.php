<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Jadwal - ZR LENS STUDIO</title>
    <!-- Memanggil Tailwind via Vite (bawaan Laravel Breeze) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-neutral-950 text-neutral-200">

    <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
        
        <!-- Main Card Container -->
        <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-5 bg-neutral-900 rounded-3xl overflow-hidden shadow-2xl border border-neutral-800">
            
            <!-- Left Side: Branding / Visual (2 Columns) -->
            <div class="relative hidden lg:block lg:col-span-2 bg-neutral-800">
                <!-- Gambar default dari Unsplash sebagai placeholder estetik -->
                <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Kamera Fotografi" 
                     class="absolute inset-0 w-full h-full object-cover opacity-50 mix-blend-overlay">
                
                <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-900/40 to-transparent"></div>
                
                <div class="relative z-10 h-full flex flex-col justify-between p-10">
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                            <img src="{{ asset('images/logo.png') }}" alt="ZR LENS STUDIO Logo" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform">
                                <span class="text-xl font-bold text-white tracking-widest uppercase hover:text-amber-500 transition-colors"></span>
                        </a>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-4 leading-tight">Abadikan Setiap<br><span class="text-amber-500">Momen Berharga.</span></h2>
                        <p class="text-neutral-400 text-sm leading-relaxed">
                            Tim profesional kami siap mendokumentasikan acara Anda dengan kualitas sinematik dan sentuhan visual tanpa kompromi. Jadwalkan sesi Anda hari ini.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form Booking (3 Columns) -->
            <div class="lg:col-span-3 p-8 sm:p-12">
                <div class="max-w-xl mx-auto">
                    
                    <!-- Banner Notifikasi Sukses -->
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-start gap-3 shadow-lg">
                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <strong class="font-semibold block text-emerald-300 mb-0.5">Pengajuan Berhasil!</strong>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif
                    
                    <h3 class="text-2xl font-semibold text-white mb-2">Formulir Pengajuan Jadwal</h3>
                    <p class="text-neutral-400 text-sm mb-8">Isi detail acara Anda di bawah ini. Kami akan segera menghubungi Anda melalui WhatsApp untuk konfirmasi ketersediaan jadwal.</p>

                    <form action="{{ route('booking.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Nama Klien -->
                        <div>
                            <label for="client_name" class="block text-sm font-medium text-neutral-300">Nama Lengkap</label>
                            <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}"
                                class="mt-2 block w-full rounded-xl bg-neutral-950 border-neutral-800 text-white placeholder-neutral-600 focus:border-amber-500 focus:ring-amber-500 transition-colors px-4 py-3"
                                placeholder="Masukkan nama Anda" required>
                            @error('client_name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- No WhatsApp -->
                        <div>
                            <label for="client_phone" class="block text-sm font-medium text-neutral-300">No. WhatsApp</label>
                            <input type="tel" name="client_phone" id="client_phone" value="{{ old('client_phone') }}"
                                class="mt-2 block w-full rounded-xl bg-neutral-950 border-neutral-800 text-white placeholder-neutral-600 focus:border-amber-500 focus:ring-amber-500 transition-colors px-4 py-3"
                                placeholder="Contoh: 081234567890" required>
                            @error('client_phone') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Grid 2 Kolom untuk Paket dan Tanggal -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Pilihan Paket -->
                            <div>
                                <label for="package_id" class="block text-sm font-medium text-neutral-300">Pilih Paket Layanan</label>
                                <select name="package_id" id="package_id" 
                                    class="mt-2 block w-full rounded-xl bg-neutral-950 border-neutral-800 text-white focus:border-amber-500 focus:ring-amber-500 transition-colors px-4 py-3" required>
                                    <option value="" disabled {{ old('package_id') ? '' : 'selected' }}>-- Pilih Paket --</option>
                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                            {{ $package->name }} - Rp {{ number_format($package->price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('package_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tanggal Acara -->
                            <div>
                                <label for="event_date" class="block text-sm font-medium text-neutral-300">Tanggal Acara</label>
                                <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}"
                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                    class="mt-2 block w-full rounded-xl bg-neutral-950 border-neutral-800 text-white focus:border-amber-500 focus:ring-amber-500 transition-colors px-4 py-3 [color-scheme:dark]" required>
                                @error('event_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                            </div>

                        </div>

                        <!-- Lokasi Acara -->
                        <div>
                            <label for="event_location" class="block text-sm font-medium text-neutral-300">Detail Lokasi Acara</label>
                            <textarea name="event_location" id="event_location" rows="3"
                                class="mt-2 block w-full rounded-xl bg-neutral-950 border-neutral-800 text-white placeholder-neutral-600 focus:border-amber-500 focus:ring-amber-500 transition-colors px-4 py-3"
                                placeholder="Sebutkan nama gedung, hotel, atau alamat lengkap acara" required>{{ old('event_location') }}</textarea>
                            @error('event_location') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit Button & Back Link -->
                        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-4 pt-4 mt-6 border-t border-neutral-800">
                            <a href="{{ route('home') }}" class="text-sm text-neutral-400 hover:text-white transition-colors">
                                ← Kembali ke Beranda
                            </a>
                            
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-amber-600 border border-transparent rounded-xl font-bold text-sm text-white tracking-widest hover:bg-amber-500 active:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-neutral-900 transition-all shadow-[0_0_15px_rgba(217,119,6,0.3)] hover:shadow-[0_0_25px_rgba(217,119,6,0.5)]">
                                AJUKAN JADWAL
                            </button>
                        </div>

                    </form>
                </div>
            </div>
            
        </div>
    </div>

</body>
</html>
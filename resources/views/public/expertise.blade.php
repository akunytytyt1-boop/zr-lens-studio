<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keahlian & Spesialisasi - ZR LENS STUDIO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-neutral-950 text-neutral-200 flex flex-col min-h-screen">

    <!-- Navbar Publik -->
    @include('partials.navbar')

    <!-- EXPERTISE SECTION (Pindahan dari Beranda) -->
    <main class="flex-grow pt-36 md:pt-32 pb-20 bg-neutral-950" x-data="{ activeImage: '{{ asset('portfolios/DSC00007.JPG') }}', activeTitle: 'Wisuda & Sidang Munaqosah' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-12 md:mb-16">
                <span class="text-amber-500 text-xs font-bold tracking-[0.25em] uppercase block mb-2">KEAHLIAN KAMI</span>
                <h1 class="text-3xl sm:text-5xl font-bold text-white">Spesialisasi Layanan</h1>
                <p class="text-neutral-400 text-sm sm:text-base mt-3 max-w-2xl">
                    Pilih atau arahkan kursor pada kategori layanan di bawah ini untuk melihat contoh hasil dokumentasi utama kami.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-7 space-y-4">
                    
                    <!-- Layanan 1: Wisuda & Sidang Munaqosah -->
                    <div @mouseenter="activeImage = '{{ asset('portfolios/DSC00007.JPG') }}'; activeTitle = 'Wisuda & Sidang Munaqosah'"
                         @click="activeImage = '{{ asset('portfolios/DSC00007.JPG') }}'; activeTitle = 'Wisuda & Sidang Munaqosah'"
                         :class="activeTitle === 'Wisuda & Sidang Munaqosah' ? 'border-amber-500/70 bg-neutral-900' : 'border-neutral-800 bg-neutral-900/50'"
                         class="p-6 rounded-2xl border hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">Wisuda & Sidang Munaqosah</h3>
                            <p class="text-neutral-400 text-sm mt-1">Sesi foto personal kelulusan, toga outdoor/studio, dan perayaan kelulusan.</p>
                        </div>
                        <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors ml-4">→</span>
                    </div>

                    <!-- Layanan 2: Fotbar Wisuda & Kelompok -->
                    <div @mouseenter="activeImage = '{{ asset('portfolios/IKH01634.JPG') }}'; activeTitle = 'FotBar Wisuda & Kelompok'"
                         @click="activeImage = '{{ asset('portfolios/IKH01634.JPG') }}'; activeTitle = 'FotBar Wisuda & Kelompok'"
                         :class="activeTitle === 'FotBar Wisuda & Kelompok' ? 'border-amber-500/70 bg-neutral-900' : 'border-neutral-800 bg-neutral-900/50'"
                         class="p-6 rounded-2xl border hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">FotBar Wisuda & Kelompok</h3>
                            <p class="text-neutral-400 text-sm mt-1">Sesi foto grup wisudawan bersama teman angkatan, geng kampus, dan keluarga.</p>
                        </div>
                        <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors ml-4">→</span>
                    </div>

                    <!-- Layanan 3: Dokumentasi Event & Edukasi -->
                    <div @mouseenter="activeImage = '{{ asset('portfolios/IKH07667.JPG') }}'; activeTitle = 'Dokumentasi Event & Sekolah'"
                         @click="activeImage = '{{ asset('portfolios/IKH07667.JPG') }}'; activeTitle = 'Dokumentasi Event & Sekolah'"
                         :class="activeTitle === 'Dokumentasi Event & Sekolah' ? 'border-amber-500/70 bg-neutral-900' : 'border-neutral-800 bg-neutral-900/50'"
                         class="p-6 rounded-2xl border hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">Dokumentasi Event & Edukasi</h3>
                            <p class="text-neutral-400 text-sm mt-1">Liputan foto & audio/video acara sekolah, PPG, seminar, dan momen instansi.</p>
                        </div>
                        <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors ml-4">→</span>
                    </div>

                    <!-- Layanan 4: Pernikahan & Pre-Wedding -->
                    <div @mouseenter="activeImage = '{{ asset('portfolios/IKH07147.JPG') }}'; activeTitle = 'Wedding & Pre-Wedding Sinematik'"
                         @click="activeImage = '{{ asset('portfolios/IKH07147.JPG') }}'; activeTitle = 'Wedding & Pre-Wedding Sinematik'"
                         :class="activeTitle === 'Wedding & Pre-Wedding Sinematik' ? 'border-amber-500/70 bg-neutral-900' : 'border-neutral-800 bg-neutral-900/50'"
                         class="p-6 rounded-2xl border hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">Pernikahan & Pre-Wedding</h3>
                            <p class="text-neutral-400 text-sm mt-1">Liputan akad sakral, resepsi pernikahan, dan konsep foto pra-nikah sinematik.</p>
                        </div>
                        <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors ml-4">→</span>
                    </div>

                </div>

                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-sm h-[400px] rounded-3xl overflow-hidden border border-neutral-800 bg-neutral-900 shadow-2xl">
                        <img :src="activeImage" :alt="activeTitle" class="w-full h-full object-cover transition-all duration-500 ease-in-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent opacity-80"></div>
                        <div class="absolute bottom-6 left-6 right-6">
                            <span class="text-xs font-bold text-amber-500 tracking-widest uppercase block mb-1">Kategori Utama</span>
                            <h4 class="text-xl font-bold text-white" x-text="activeTitle"></h4>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-neutral-950 border-t border-neutral-900 py-8 text-center text-xs text-neutral-500 mt-auto">
        <p>© {{ date('Y') }} ZR LENS STUDIO. All rights reserved.</p>
    </footer>

</body>
</html>
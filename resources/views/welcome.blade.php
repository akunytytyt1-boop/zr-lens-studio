<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZR LENS STUDIO | Graduation & Cinematic Photography</title>

    <!-- Tailwind & App Assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js (Interaktivitas Expertise Switcher & Hover) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- 1. Lenis Smooth Scroll -->
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

    <!-- 2. GSAP (GreenSock) & ScrollTrigger Plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- 3. Motion (Motion One) -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11/dist/motion.js"></script>

    <style>
        /* Setup Lenis Smooth Scroll */
        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }
        .lenis.lenis-stopped {
            overflow: hidden;
        }

        /* Animasi Marquee Running Text */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: 200%;
            animation: marquee 25s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* Animasi Teks Melingkar Scroll Down */
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .spin-slow {
            animation: spin-slow 12s linear infinite;
        }
    </style>
</head>
<body class="font-sans antialiased bg-neutral-950 text-neutral-100 selection:bg-amber-500 selection:text-neutral-950">

    <!-- ==========================================
         1. NAVBAR / HEADER
    =========================================== -->
    <nav class="fixed w-full z-50 bg-neutral-950/85 backdrop-blur-md border-b border-neutral-900 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo Studio -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="ZR LENS STUDIO Logo" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform">
                </a>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#about" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Profil</a>
                    <a href="{{ route('gallery') }}" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Portofolio</a>
                    <a href="#expertise" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Keahlian</a>
                    <a href="{{ route('services') }}" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Layanan</a>
                    <a href="#instagram" class="text-sm font-medium text-neutral-300 hover:text-amber-500 transition-colors">Instagram</a>

                    <!--@auth
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-amber-500 hover:text-amber-400 transition-colors">
                            Dashboard Admin
                        </a>
                    @endauth-->

                    <a href="{{ route('booking.create') }}" class="btn-motion px-6 py-2.5 bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold tracking-widest uppercase rounded-full transition-all shadow-[0_0_20px_rgba(217,119,6,0.3)] hover:shadow-[0_0_30px_rgba(217,119,6,0.5)]">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @if(request('status') === 'success')
        <div class="fixed top-24 inset-x-0 z-40 flex justify-center px-4">
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
                 class="bg-emerald-600 text-white px-6 py-3 rounded-xl shadow-lg text-sm font-semibold">
                Pembayaran berhasil! Kami akan menghubungi Anda via WhatsApp.
            </div>
        </div>
    @elseif(request('status') === 'pending')
        <div class="fixed top-24 inset-x-0 z-40 flex justify-center px-4">
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
                 class="bg-amber-600 text-white px-6 py-3 rounded-xl shadow-lg text-sm font-semibold">
                Pesanan diterima. Silakan selesaikan pembayaran Anda.
            </div>
        </div>
    @endif


    <!-- ==========================================
         2. HERO SECTION
    =========================================== -->
    <section class="relative pt-32 pb-20 overflow-hidden min-h-screen flex items-center">
        <div class="absolute inset-0 bg-[radial-gradient(#262626_1px,transparent_1px)] [background-size:24px_24px] opacity-30 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="text-center mb-12 hero-title">
                <span class="text-amber-500 text-xs sm:text-sm font-bold tracking-[0.3em] uppercase block mb-3">• MEREKAM JEJAK • MENGABADIKAN CERITA •</span>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-white uppercase leading-none">
                    CREATING MEMORIES <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-amber-500 to-amber-700">PHOTOGRAPHY</span>
                </h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-3 flex flex-col items-center lg:items-start text-center lg:text-left order-2 lg:order-1 space-y-8 hero-left">
                    <div>
                        <span class="text-6xl sm:text-7xl font-black text-white leading-none">10+</span>
                        <p class="text-neutral-400 font-semibold tracking-wider text-sm uppercase mt-1">Tahun Pengalaman</p>
                    </div>

                    <div class="relative w-28 h-28 flex items-center justify-center">
                        <svg class="w-full h-full spin-slow text-neutral-600" viewBox="0 0 100 100">
                            <path id="circlePath" fill="none" stroke="none" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" />
                            <text class="text-[9px] font-bold tracking-widest fill-neutral-400 uppercase">
                                <textPath href="#circlePath">• SCROLL DOWN • ZR LENS STUDIO</textPath>
                            </text>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 flex justify-center order-1 lg:order-2">
                    <div class="hero-oval-frame relative w-72 sm:w-80 lg:w-96 h-[420px] sm:h-[480px] rounded-[120px] p-2 bg-gradient-to-b from-amber-500/40 via-neutral-800 to-amber-900/20 shadow-[0_0_50px_rgba(217,119,6,0.25)]">
                        <div class="w-full h-full rounded-[112px] overflow-hidden relative bg-neutral-900 border border-neutral-800">
                            <img src="{{ asset('portfolios/PP.jpg') }}" 
                                 alt="Graduation Portrait ZR LENS" 
                                 class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700 scale-105 hover:scale-100">
                            <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent opacity-70"></div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col items-center lg:items-end text-center lg:text-right order-3 space-y-6 hero-right">
                    <div class="bg-neutral-900/80 border border-neutral-800 p-5 rounded-2xl backdrop-blur-sm max-w-xs shadow-lg">
                        <span class="text-amber-500 text-xs font-bold tracking-widest uppercase block mb-1">★ Graduation Specialist</span>
                        <p class="text-neutral-300 text-sm font-medium">Sesi Foto Kelulusan, Sidang Munaqosah, & Wisuda Kampus</p>
                    </div>

                    <div class="bg-neutral-900/80 border border-neutral-800 p-5 rounded-2xl backdrop-blur-sm max-w-xs shadow-lg">
                        <span class="text-neutral-400 text-xs font-bold tracking-widest uppercase block mb-1">Standard Mutu</span>
                        <p class="text-neutral-300 text-sm font-medium">Hasil Retouched High-Res & Cetak Album Premium</p>
                    </div>

                    <a href="https://wa.me/6285158413395?text=Halo%20ZR%20LENS%20STUDIO,%20saya%20ingin%20konsultasi%20sesi%20foto%20wisuda" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn-motion inline-flex items-center gap-2 text-amber-500 hover:text-amber-400 font-bold text-sm tracking-wider uppercase group pt-2">
                        <span>Konsultasi Sesi</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- ==========================================
         3. MARQUEE TICKER BANNER
    =========================================== -->
    <div class="bg-amber-600 text-neutral-950 py-3 overflow-hidden border-y border-amber-500 font-black tracking-widest uppercase text-sm sm:text-base">
        <div class="animate-marquee whitespace-nowrap">
            <span class="mx-6">• ZR LENS STUDIO</span>
            <span class="mx-6">• GRADUATION PHOTOGRAPHY</span>
            <span class="mx-6">• SIDANG MUNAQOSAH & PRE-GRADUATION</span>
            <span class="mx-6">• GROUP & FAMILY PORTRAIT</span>
            <span class="mx-6">• EVENT & SCHOOL DOCUMENTATION</span>
            <span class="mx-6">• ZR LENS STUDIO</span>
            <span class="mx-6">• GRADUATION PHOTOGRAPHY</span>
            <span class="mx-6">• SIDANG MUNAQOSAH & PRE-GRADUATION</span>
            <span class="mx-6">• GROUP & FAMILY PORTRAIT</span>
            <span class="mx-6">• EVENT & SCHOOL DOCUMENTATION</span>
        </div>
    </div>


    <!-- ==========================================
         4. HIGHLIGHT PORTOFOLIO (Disesuaikan dengan Dokumen Drive & IG)
    =========================================== -->
    <section class="py-24 bg-neutral-950 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
                <div>
                    <span class="text-amber-500 text-xs font-bold tracking-[0.25em] uppercase block mb-2">KARYA TERBARU</span>
                    <h2 class="text-3xl sm:text-5xl font-bold text-white">Highlight Portofolio</h2>
                </div>
                <a href="{{ route('gallery') }}" class="mt-4 md:mt-0 text-sm font-bold text-neutral-400 hover:text-amber-500 transition-colors uppercase tracking-wider flex items-center gap-2">
                    <span>Lihat Semua Karya</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <div class="portfolio-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($portfolios as $portfolio)
                    <div class="portfolio-card group relative rounded-3xl overflow-hidden bg-neutral-900 border border-neutral-800 shadow-2xl h-96">
                        @if($portfolio->image_path)
                            <img src="{{ asset($portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-neutral-700 bg-neutral-900">Tanpa Gambar</div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-950/40 to-transparent opacity-60 group-hover:opacity-90 transition-opacity duration-300"></div>

                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <a href="{{ route('gallery') }}" class="btn-motion w-14 h-14 bg-amber-500 text-neutral-950 font-bold text-3xl rounded-full flex items-center justify-center transform translate-y-6 group-hover:translate-y-0 transition-all duration-300 shadow-[0_0_20px_rgba(217,119,6,0.6)]">
                                +
                            </a>
                        </div>

                        <div class="absolute bottom-0 p-6 w-full translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                            <span class="inline-block px-3 py-1 bg-amber-600/90 text-white text-[10px] font-bold uppercase tracking-widest rounded-full mb-2">
                                {{ ucfirst($portfolio->category) }}
                            </span>
                            <h3 class="text-xl font-bold text-white leading-snug">{{ $portfolio->title }}</h3>
                        </div>
                    </div>
                @empty
                    <!-- Item 1: Wisuda Individual / Personal Graduation -->
                    <div class="portfolio-card group relative rounded-3xl overflow-hidden bg-neutral-900 border border-neutral-800 shadow-2xl h-96">
                        <img src="{{ asset('portfolios/DSC00007.JPG') }}" alt="Wisuda Farah S.Gz & Sidang Munaqosah" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-950/40 to-transparent opacity-60 group-hover:opacity-90 transition-opacity"></div>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <a href="{{ route('gallery') }}" class="btn-motion w-14 h-14 bg-amber-500 text-neutral-950 font-bold text-3xl rounded-full flex items-center justify-center shadow-lg">+</a>
                        </div>
                        <div class="absolute bottom-0 p-6 w-full">
                            <span class="inline-block px-3 py-1 bg-amber-600/90 text-white text-[10px] font-bold uppercase tracking-widest rounded-full mb-2">Graduation</span>
                            <h3 class="text-xl font-bold text-white">Outdoor Wisuda & Sidang Munaqosah</h3>
                        </div>
                    </div>

                    <!-- Item 2: Foto Bersama Wisuda (Harkat Negeri / Poltek Tegal / Univ Peradaban) -->
                    <div class="portfolio-card group relative rounded-3xl overflow-hidden bg-neutral-900 border border-neutral-800 shadow-2xl h-96">
                        <img src="{{ asset('portfolios/IKH01666.JPG') }}" alt="FotBar Wisuda Harkat Negeri Squad" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-950/40 to-transparent opacity-60 group-hover:opacity-90 transition-opacity"></div>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <a href="{{ route('gallery') }}" class="btn-motion w-14 h-14 bg-amber-500 text-neutral-950 font-bold text-3xl rounded-full flex items-center justify-center shadow-lg">+</a>
                        </div>
                        <div class="absolute bottom-0 p-6 w-full">
                            <span class="inline-block px-3 py-1 bg-amber-600/90 text-white text-[10px] font-bold uppercase tracking-widest rounded-full mb-2">Group Portrait</span>
                            <h3 class="text-xl font-bold text-white">Sesi FotBar Wisuda Kelompok</h3>
                        </div>
                    </div>

                    <!-- Item 3: Dokumentasi Event & Acara PPG -->
                    <div class="portfolio-card group relative rounded-3xl overflow-hidden bg-neutral-900 border border-neutral-800 shadow-2xl h-96">
                        <img src="{{ asset('portfolios/IKH07667.JPG') }}" alt="Dokumentasi Acara & Audio PPG" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-neutral-950/40 to-transparent opacity-60 group-hover:opacity-90 transition-opacity"></div>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <a href="{{ route('gallery') }}" class="btn-motion w-14 h-14 bg-amber-500 text-neutral-950 font-bold text-3xl rounded-full flex items-center justify-center shadow-lg">+</a>
                        </div>
                        <div class="absolute bottom-0 p-6 w-full">
                            <span class="inline-block px-3 py-1 bg-amber-600/90 text-white text-[10px] font-bold uppercase tracking-widest rounded-full mb-2">Event & Documentation</span>
                            <h3 class="text-xl font-bold text-white">Dokumentasi Event & Acara Edukasi</h3>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <!-- ==========================================
         5. ABOUT ME
    =========================================== -->
    <section id="about" class="py-24 bg-neutral-900 border-y border-neutral-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-5 relative about-image">
                    <div class="relative rounded-3xl overflow-hidden border border-neutral-800 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80" alt="Behind the scene ZR Lens Studio" class="w-full h-[450px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent opacity-80"></div>
                    </div>
                    <div class="absolute -bottom-6 -right-6 bg-amber-600 text-neutral-950 p-6 rounded-2xl hidden sm:block shadow-2xl font-black">
                        <span class="text-4xl block">100%</span>
                        <span class="text-xs uppercase tracking-wider">Garansi Hasil Retouched Presisi</span>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-6 about-content">
                    <span class="text-amber-500 text-xs font-bold tracking-[0.25em] uppercase block">TENTANG ZR LENS STUDIO</span>
                    <h2 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight">
                        Mengabadikan Momen Kelulusan & Spesial Anda di <span class="text-amber-500">Tegal.</span>
                    </h2>
                    <p class="text-neutral-400 text-base leading-relaxed">
                        ZR LENS STUDIO berfokus pada dokumentasi wisuda kampus (Poltek Tegal, Universitas Peradaban, Harkat Negeri), sesi sidang munaqosah, pre-graduation, foto kelompok wisudawan, hingga liputan acara dokumentasi di wilayah Tegal dan sekitarnya.
                    </p>

                    <div class="grid grid-cols-3 gap-6 pt-6 border-t border-neutral-800">
                        <div>
                            <span class="text-3xl sm:text-4xl font-extrabold text-white block">300+</span>
                            <span class="text-xs text-neutral-500 font-semibold uppercase tracking-wider">Sesi Wisuda</span>
                        </div>
                        <div>
                            <span class="text-3xl sm:text-4xl font-extrabold text-white block">100%</span>
                            <span class="text-xs text-neutral-500 font-semibold uppercase tracking-wider">File HD Delivered</span>
                        </div>
                        <div>
                            <span class="text-3xl sm:text-4xl font-extrabold text-white block">4K</span>
                            <span class="text-xs text-neutral-500 font-semibold uppercase tracking-wider">Video Documentation</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ==========================================
         6. EXPERTISE SECTION (Disesuaikan dengan Kategori Foto Drive)
    =========================================== -->
    <section id="expertise" class="py-24 bg-neutral-950" x-data="{ activeImage: '{{ asset('portfolios/DSC00007.JPG') }}', activeTitle: 'Wisuda & Sidang Munaqosah' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-16">
                <span class="text-amber-500 text-xs font-bold tracking-[0.25em] uppercase block mb-2">KEAHLIAN KAMI</span>
                <h2 class="text-3xl sm:text-5xl font-bold text-white">Spesialisasi Layanan</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-7 space-y-4">
                    
                <!-- Layanan 1: Wisuda & Sidang Munaqosah -->
                <div @mouseenter="activeImage = '{{ asset('portfolios/DSC00007.JPG') }}'; activeTitle = 'Wisuda & Sidang Munaqosah'"
                    class="p-6 rounded-2xl border border-neutral-800 bg-neutral-900/50 hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">Wisuda & Sidang Munaqosah</h3>
                        <p class="text-neutral-400 text-sm mt-1">Sesi foto personal kelulusan, toga outdoor/studio, dan perayaan kelulusan.</p>
                    </div>
                    <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors">→</span>
                </div>

                <!-- Layanan 2: Fotbar Wisuda & Kelompok -->
                <div @mouseenter="activeImage = '{{ asset('portfolios/IKH01634.JPG') }}'; activeTitle = 'FotBar Wisuda & Kelompok'"
                    class="p-6 rounded-2xl border border-neutral-800 bg-neutral-900/50 hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">FotBar Wisuda & Kelompok</h3>
                        <p class="text-neutral-400 text-sm mt-1">Sesi foto grup wisudawan bersama teman angkatan, geng kampus, dan keluarga.</p>
                    </div>
                    <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors">→</span>
                </div>

                <!-- Layanan 3: Dokumentasi Event & Edukasi -->
                <div @mouseenter="activeImage = '{{ asset('portfolios/IKH07667.JPG') }}'; activeTitle = 'Dokumentasi Event & Sekolah'"
                    class="p-6 rounded-2xl border border-neutral-800 bg-neutral-900/50 hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">Dokumentasi Event & Edukasi</h3>
                        <p class="text-neutral-400 text-sm mt-1">Liputan foto & audio/video acara sekolah, PPG, seminar, dan momen instansi.</p>
                    </div>
                    <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors">→</span>
                </div>

                <!-- Layanan 4: Pernikahan & Pre-Wedding -->
                <div @mouseenter="activeImage = '{{ asset('portfolios/IKH07147.JPG') }}'; activeTitle = 'Wedding & Pre-Wedding Sinematik'"
                    class="p-6 rounded-2xl border border-neutral-800 bg-neutral-900/50 hover:bg-neutral-900 hover:border-amber-500/50 transition-all cursor-pointer group flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-white group-hover:text-amber-400 transition-colors">Pernikahan & Pre-Wedding</h3>
                        <p class="text-neutral-400 text-sm mt-1">Liputan akad sakral, resepsi pernikahan, dan konsep foto pra-nikah sinematik.</p>
                    </div>
                    <span class="text-2xl text-neutral-600 group-hover:text-amber-500 transition-colors">→</span>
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
    </section>


    <!-- ==========================================
        7. FOLLOW ON INSTAGRAM
    =========================================== -->
    <section id="instagram" class="py-24 bg-neutral-900 border-t border-neutral-800 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
            <span class="text-amber-500 text-xs font-bold tracking-[0.25em] uppercase block mb-2">GALERI SOSIAL</span>
            <h2 class="text-3xl sm:text-5xl font-bold text-white">Follow On Instagram</h2>
            <a href="https://www.instagram.com/zr.lens_studio/" target="_blank" rel="noopener noreferrer" class="text-amber-500 hover:underline text-sm font-semibold mt-3 inline-block">
                @zr.lens_studio &bull; Dapatkan update foto wisuda & karya visual harian kami
            </a>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
                
                <!-- Postingan 1 -->
                <a href="https://www.instagram.com/p/DghtzbRmKsB/?gwpx=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="group relative rounded-2xl overflow-hidden bg-neutral-950 border border-neutral-800 h-64 transform sm:-rotate-3 hover:rotate-0 hover:scale-105 transition-all duration-500 shadow-xl">
                    <img src="{{ asset('portfolios/ig1.jpg') }}" alt="Instagram Wisuda 1" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-neutral-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">📷 IG</span>
                    </div>
                </a>

                <!-- Postingan 2 -->
                <a href="https://www.instagram.com/p/DghtzbRmKsB/?cnvx=NTc4MTIwNjQ2YQ==" target="_blank" rel="noopener noreferrer" class="group relative rounded-2xl overflow-hidden bg-neutral-950 border border-neutral-800 h-64 transform sm:rotate-2 hover:rotate-0 hover:scale-105 transition-all duration-500 shadow-xl">
                    <img src="{{ asset('portfolios/ig2.jpg') }}" alt="Instagram Wisuda 2" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-neutral-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">📷 IG</span>
                    </div>
                </a>

                <!-- Postingan 3 -->
                <a href="https://www.instagram.com/p/DgfI-6jGEdh/?fqnt=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="group relative rounded-2xl overflow-hidden bg-neutral-950 border border-neutral-800 h-64 transform sm:-rotate-1 hover:rotate-0 hover:scale-105 transition-all duration-500 shadow-xl">
                    <img src="{{ asset('portfolios/ig3.jpg') }}" alt="Instagram Post 3" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-neutral-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">📷 IG</span>
                    </div>
                </a>

                <!-- Postingan 4 -->
                <a href="https://www.instagram.com/p/Dgee7_pGO92/?hvrq=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="group relative rounded-2xl overflow-hidden bg-neutral-950 border border-neutral-800 h-64 transform sm:rotate-3 hover:rotate-0 hover:scale-105 transition-all duration-500 shadow-xl">
                    <img src="{{ asset('portfolios/ig4.jpg') }}" alt="Instagram Post 4" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-neutral-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">📷 IG</span>
                    </div>
                </a>

                <!-- Postingan 5 -->
                <a href="https://www.instagram.com/p/Dgee7_pGO92/?hvrq=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="group relative rounded-2xl overflow-hidden bg-neutral-950 border border-neutral-800 h-64 transform sm:-rotate-2 hover:rotate-0 hover:scale-105 transition-all duration-500 shadow-xl">
                    <img src="{{ asset('portfolios/ig5.jpg') }}" alt="Instagram Post 5" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-neutral-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">📷 IG</span>
                    </div>
                </a>

            </div>
        </div>
    </section>

    <!-- ==========================================
         8. FOOTER & NEWSLETTER
    =========================================== -->
    <footer class="bg-neutral-950 border-t border-neutral-900 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-12">
                
                <div class="md:col-span-5 space-y-4">
                    <span class="text-2xl font-bold text-white tracking-widest uppercase block">ZR LENS STUDIO</span>
                    <p class="text-neutral-400 text-sm leading-relaxed max-w-sm">
                        Layanan fotografi wisuda, sidang kelulusan, dan dokumentasi event profesional Tegal. Kami membantu mengabadikan kisah dan momen terbaik dalam hidup Anda.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-3">
                    <span class="text-xs font-bold text-amber-500 tracking-widest uppercase block mb-2">Navigasi</span>
                    <a href="#about" class="block text-sm text-neutral-400 hover:text-white transition">Profil Studio</a>
                    <a href="{{ route('gallery') }}" class="block text-sm text-neutral-400 hover:text-white transition">Galeri Portofolio</a>
                    <a href="{{ route('services') }}" class="block text-sm text-neutral-400 hover:text-white transition">Paket Layanan</a>
                    <a href="{{ route('booking.create') }}" class="block text-sm text-neutral-400 hover:text-white transition">Formulir Booking</a>
                </div>

                <div class="md:col-span-4 space-y-3">
                    <span class="text-xs font-bold text-amber-500 tracking-widest uppercase block mb-2">Subscribe Newsletter</span>
                    <p class="text-xs text-neutral-400">Dapatkan penawaran promo dan diskon sesi pemotretan wisuda.</p>
                    <form onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan!');" class="flex gap-2 pt-2">
                        <input type="email" placeholder="Alamat email Anda..." required class="bg-neutral-900 border border-neutral-800 text-white text-xs rounded-xl px-4 py-3 w-full focus:outline-none focus:border-amber-500">
                        <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white px-5 py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition-colors">→</button>
                    </form>
                </div>

            </div>

            <div class="pt-8 border-t border-neutral-900 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-neutral-500">
                <p>© {{ date('Y') }} ZR LENS STUDIO. Hak cipta dilindungi.</p>
                <div class="flex gap-6">
                    <a href="https://www.instagram.com/zr.lens_studio/" target="_blank" rel="noopener noreferrer" class="hover:text-amber-500 transition">Instagram (@zr.lens_studio)</a>
                    <a href="https://wa.me/6285158413395" target="_blank" rel="noopener noreferrer" class="hover:text-amber-500 transition">WhatsApp (0851-5841-3395)</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6285158413395?text=Halo%20ZR%20LENS%20STUDIO,%20saya%20ingin%20konsultasi%20mengenai%20sesi%20foto%20wisuda" 
       target="_blank" 
       rel="noopener noreferrer"
       class="btn-motion fixed bottom-6 right-6 z-50 bg-emerald-600 hover:bg-emerald-500 text-white p-4 rounded-full shadow-[0_0_25px_rgba(16,185,129,0.4)] hover:shadow-[0_0_35px_rgba(16,185,129,0.7)] flex items-center justify-center transition-all duration-300 transform hover:scale-110 group"
       title="Konsultasi Via WhatsApp ZR LENS STUDIO">
        <svg class="w-7 h-7 fill-current group-hover:rotate-12 transition-transform duration-300" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
        </svg>
    </a>


    <!-- ==========================================
         9. SKRIP INTEGRASI: LENIS + GSAP + MOTION
    =========================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            const lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
            });

            gsap.registerPlugin(ScrollTrigger);

            lenis.on('scroll', ScrollTrigger.update);

            gsap.ticker.add((time) => {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);

            // ANIMASI GSAP ENTRANCE
            gsap.from('.hero-title', {
                opacity: 0,
                y: 50,
                duration: 1.2,
                ease: 'power3.out',
            });

            gsap.from('.hero-oval-frame', {
                scale: 0.85,
                opacity: 0,
                duration: 1.4,
                ease: 'elastic.out(1, 0.6)',
                delay: 0.3
            });

            gsap.from('.portfolio-card', {
                scrollTrigger: {
                    trigger: '.portfolio-grid',
                    start: 'top 80%',
                },
                opacity: 0,
                y: 60,
                stagger: 0.2,
                duration: 1,
                ease: 'power2.out'
            });

            gsap.from('.about-content', {
                scrollTrigger: {
                    trigger: '#about',
                    start: 'top 75%',
                },
                opacity: 0,
                x: 50,
                duration: 1.2,
                ease: 'power3.out'
            });

            // ANIMASI MOTION (Spring Hover)
            if (window.Motion) {
                const { animate, spring } = window.Motion;

                document.querySelectorAll('.btn-motion').forEach((btn) => {
                    btn.addEventListener('mouseenter', () => {
                        animate(btn, { scale: 1.08 }, { easing: spring({ stiffness: 350, damping: 15 }) });
                    });
                    btn.addEventListener('mouseleave', () => {
                        animate(btn, { scale: 1 }, { easing: spring({ stiffness: 300, damping: 20 }) });
                    });
                });
            }
        });
    </script>
</body>
</html>
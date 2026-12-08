<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ZR LENS STUDIO') }} - Login Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Custom Keyframe Animations -->
        <style>
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(24px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes pulseGlow {
                0%, 100% {
                    box-shadow: 0 0 25px rgba(217, 119, 6, 0.15), 0 10px 40px rgba(0, 0, 0, 0.8);
                }
                50% {
                    box-shadow: 0 0 45px rgba(217, 119, 6, 0.35), 0 15px 50px rgba(0, 0, 0, 0.95);
                }
            }

            @keyframes floatOrb1 {
                0%, 100% { transform: translate(0px, 0px) scale(1); }
                50% { transform: translate(30px, -30px) scale(1.15); }
            }

            @keyframes floatOrb2 {
                0%, 100% { transform: translate(0px, 0px) scale(1); }
                50% { transform: translate(-30px, 30px) scale(1.1); }
            }

            .animate-fade-in-up {
                animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            .animate-pulse-glow {
                animation: pulseGlow 4s infinite ease-in-out;
            }

            .animate-orb-1 {
                animation: floatOrb1 9s infinite ease-in-out;
            }

            .animate-orb-2 {
                animation: floatOrb2 11s infinite ease-in-out;
            }
        </style>
    </head>
    <body class="font-sans text-neutral-200 antialiased bg-neutral-950 selection:bg-amber-500 selection:text-neutral-950 overflow-hidden">
        
        <!-- Background Ambient Glow Orbs -->
        <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-amber-600/15 rounded-full blur-[120px] animate-orb-1"></div>
            <div class="absolute -bottom-32 -right-32 w-[30rem] h-[30rem] bg-amber-800/10 rounded-full blur-[140px] animate-orb-2"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-neutral-950/90 px-4 relative z-10">
            
            <!-- Branding Logo Admin (Dengan Animasi Transisi) -->
            <div class="animate-fade-in-up" style="animation-delay: 0.1s;">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="ZR LENS STUDIO Logo" class="h-14 w-auto object-contain transition-transform duration-500 group-hover:scale-110 drop-shadow-[0_0_15px_rgba(217,119,6,0.3)]" onerror="this.onerror=null; this.remove();">
                </a>
            </div>

            <!-- Card Form Container (Efek Pulse Glow & Smooth Slide Up) -->
            <div class="w-full sm:max-w-md mt-6 px-8 py-9 bg-neutral-900/90 backdrop-blur-xl border border-neutral-800 animate-pulse-glow animate-fade-in-up sm:rounded-3xl" style="animation-delay: 0.25s;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
<x-guest-layout>
    <div x-data="{ lightOn: true }" 
         class="relative w-full max-w-md mx-auto transition-all duration-700">

        <!-- Pendaran Cahaya Lampu (Glow Effect) -->
        <div x-show="lightOn" 
             x-transition:enter="transition opacity duration-700" 
             x-transition:enter-start="opacity-0 scale-90" 
             x-transition:enter-end="opacity-100 scale-100"
             class="absolute -top-20 left-1/2 -translate-x-1/2 w-96 h-96 bg-amber-500/15 rounded-full blur-[130px] pointer-events-none">
        </div>

        <!-- Sakelar Lampu Interaktif -->
        <div class="flex justify-end mb-4">
            <button type="button" 
                    @click="lightOn = !lightOn" 
                    class="px-3.5 py-1.5 rounded-full border border-neutral-800 bg-neutral-900/90 text-amber-500 text-[11px] font-bold tracking-wider uppercase hover:border-amber-500/50 transition-all shadow-md flex items-center gap-2 cursor-pointer">
                <span x-text="lightOn ? '💡 Matikan Lampu' : '🌙 Nyalakan Lampu'"></span>
            </button>
        </div>

        <!-- Kartu Login Glassmorphism -->
        <div class="p-8 bg-neutral-900/80 backdrop-blur-xl border rounded-3xl transition-all duration-500 shadow-2xl"
             :class="lightOn ? 'border-amber-500/30 shadow-[0_0_40px_rgba(217,119,6,0.15)]' : 'border-neutral-800 opacity-50'">
            
            <div class="text-center mb-6">
                <h2 class="text-2xl font-black text-white tracking-widest uppercase">ZR LENS STUDIO</h2>
                <p class="text-xs text-neutral-400 mt-1">CMS Admin Panel Sign In</p>
            </div>

            <!-- Session Status Alert -->
            <x-auth-session-status class="mb-4 text-emerald-400 text-xs" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-2">Email Admin</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                           placeholder="admin@zrlens.com" 
                           class="w-full bg-neutral-950/90 border border-neutral-800 focus:border-amber-500 focus:ring-amber-500 rounded-xl px-4 py-3 text-white text-sm transition-all">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-xs" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-neutral-300 mb-2">Password</label>
                    <input id="password" type="password" name="password" required 
                           placeholder="••••••••" 
                           class="w-full bg-neutral-950/90 border border-neutral-800 focus:border-amber-500 focus:ring-amber-500 rounded-xl px-4 py-3 text-white text-sm transition-all">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-xs" />
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded bg-neutral-950 border-neutral-800 text-amber-600 focus:ring-amber-500">
                        <span class="ms-2 text-neutral-400">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" 
                        class="w-full py-3.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white font-bold text-xs uppercase tracking-widest rounded-xl transition-all shadow-[0_0_20px_rgba(217,119,6,0.3)] hover:scale-[1.02]">
                    Masuk Panel
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
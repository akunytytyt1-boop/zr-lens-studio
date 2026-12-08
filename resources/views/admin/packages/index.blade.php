<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-col sm:flex-row gap-4">
            <h2 class="font-bold text-xl text-neutral-100 leading-tight">
                {{ __('Manajemen Paket Layanan') }}
            </h2>
            <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-amber-500 active:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-neutral-900 transition-all shadow-[0_0_15px_rgba(217,119,6,0.3)]">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Paket
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Session Sukses (Dark Emerald Theme) -->
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl relative flex items-center gap-3 shadow-lg" role="alert">
                    <svg class="w-5 h-5 flex-shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <strong class="font-bold">Berhasil!</strong>
                        <span class="block sm:inline ms-1">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Alert Session Error (Dark Red Theme) -->
            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-xl relative flex items-center gap-3 shadow-lg" role="alert">
                    <svg class="w-5 h-5 flex-shrink-0 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <strong class="font-bold">Gagal!</strong>
                        <span class="block sm:inline ms-1">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-neutral-900 overflow-hidden shadow-xl sm:rounded-2xl border border-neutral-800">
                <div class="p-6 overflow-x-auto">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-800">
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider">Nama Paket</th>
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider">Harga</th>
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider hidden md:table-cell">Fitur / Deskripsi</th>
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-800 text-sm">
                            
                            @forelse ($packages as $package)
                                <tr class="hover:bg-neutral-800/50 transition-colors">
                                    
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-white text-base">{{ $package->name }}</div>
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-amber-500">
                                            Rp {{ number_format($package->price, 0, ',', '.') }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-6 hidden md:table-cell text-sm text-neutral-400 whitespace-pre-line">
                                        {{ Str::limit($package->description, 70, '...') }}
                                    </td>

                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.packages.edit', $package) }}" class="text-neutral-400 hover:text-amber-500 transition-colors p-1" title="Edit Paket">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            
                                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-deletion-{{ $package->id }}')" class="text-neutral-400 hover:text-red-500 transition-colors p-1" title="Hapus Paket">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>

                                        <!-- Modal Hapus Paket (Dark Mode Style) -->
                                        <x-modal name="confirm-deletion-{{ $package->id }}" :show="false" focusable>
                                            <form method="post" action="{{ route('admin.packages.destroy', $package) }}" class="p-6 text-left bg-neutral-900 border border-neutral-800 rounded-2xl">
                                                @csrf
                                                @method('delete')
                                                <h2 class="text-lg font-bold text-white">Hapus paket layanan ini?</h2>
                                                <p class="mt-2 text-sm text-neutral-400">Data paket <strong class="text-amber-400">"{{ $package->name }}"</strong> akan dihapus permanen dari sistem.</p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 rounded-xl font-semibold text-xs text-neutral-300 uppercase tracking-wider transition-colors">Batal</button>
                                                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 active:bg-red-700 rounded-xl font-bold text-xs text-white uppercase tracking-wider transition-colors shadow-[0_0_15px_rgba(239,68,68,0.3)]">Hapus Permanen</button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 px-6 text-center text-neutral-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 mb-3 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                            <p class="text-lg font-medium text-neutral-300">Belum ada paket layanan</p>
                                            <p class="text-xs text-neutral-500 mt-1">Mulai tambahkan daftar paket dan opsi harga ZR LENS STUDIO.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
                
                @if($packages->hasPages())
                    <div class="px-6 py-4 border-t border-neutral-800 bg-neutral-950/50">
                        {{ $packages->links() }}
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>
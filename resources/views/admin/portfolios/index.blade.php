<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-col sm:flex-row gap-4">
            <h2 class="font-bold text-xl text-neutral-100 leading-tight">
                {{ __('Manajemen Portofolio') }}
            </h2>
            <a href="{{ route('admin.portfolios.create') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-amber-500 active:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-neutral-900 transition-all shadow-[0_0_15px_rgba(217,119,6,0.3)]">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Portofolio
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Success Session (Dark Emerald Theme) -->
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl relative flex items-center gap-3 shadow-lg" role="alert">
                    <svg class="w-5 h-5 flex-shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <strong class="font-bold">Berhasil!</strong>
                        <span class="block sm:inline ms-1">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-neutral-900 overflow-hidden shadow-xl sm:rounded-2xl border border-neutral-800">
                <div class="p-6 overflow-x-auto">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-800">
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider">Gambar</th>
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider">Judul & Kategori</th>
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider hidden md:table-cell">Deskripsi Singkat</th>
                                <th class="py-4 px-6 font-semibold text-xs text-neutral-400 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-800 text-sm">
                            
                            @forelse ($portfolios as $portfolio)
                                <tr class="hover:bg-neutral-800/50 transition-colors">
                                    <!-- Kolom Gambar -->
                                    <td class="py-4 px-6">
                                        <div class="w-20 h-20 rounded-xl overflow-hidden border border-neutral-800 bg-neutral-950 shrink-0 shadow-inner">
                                            @if($portfolio->image_path)
                                                <img src="{{ asset('storage/' . $portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-xs text-neutral-600 font-medium">No Image</div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Kolom Judul & Kategori -->
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-white text-base">{{ $portfolio->title }}</div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider mt-1.5
                                            @if(in_array(strtolower($portfolio->category), ['wedding', 'pre-wedding'])) bg-pink-500/10 text-pink-400 border border-pink-500/20
                                            @elseif(strtolower($portfolio->category) == 'event') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                            @elseif(strtolower($portfolio->category) == 'commercial') bg-purple-500/10 text-purple-400 border border-purple-500/20
                                            @else bg-amber-500/10 text-amber-400 border border-amber-500/20 @endif
                                        ">
                                            {{ ucfirst($portfolio->category) }}
                                        </span>
                                    </td>

                                    <!-- Kolom Deskripsi (Hidden di Mobile) -->
                                    <td class="py-4 px-6 hidden md:table-cell text-sm text-neutral-400">
                                        {{ Str::limit($portfolio->description, 60, '...') ?: '-' }}
                                    </td>

                                    <!-- Kolom Aksi -->
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="text-neutral-400 hover:text-amber-500 transition-colors p-1" title="Edit Portofolio">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            
                                            <!-- Tombol Hapus Modal Alpine.js -->
                                            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-portfolio-deletion-{{ $portfolio->id }}')" class="text-neutral-400 hover:text-red-500 transition-colors p-1" title="Hapus Portofolio">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>

                                        <!-- Modal Konfirmasi Hapus (Dark Mode Style) -->
                                        <x-modal name="confirm-portfolio-deletion-{{ $portfolio->id }}" :show="false" focusable>
                                            <form method="post" action="{{ route('admin.portfolios.destroy', $portfolio) }}" class="p-6 text-left bg-neutral-900 border border-neutral-800 rounded-2xl">
                                                @csrf
                                                @method('delete')

                                                <h2 class="text-lg font-bold text-white">
                                                    {{ __('Apakah Anda yakin ingin menghapus portofolio ini?') }}
                                                </h2>

                                                <p class="mt-2 text-sm text-neutral-400">
                                                    Karya <strong class="text-amber-400">"{{ $portfolio->title }}"</strong> dan file gambarnya akan dihapus secara permanen dari server. Tindakan ini tidak dapat dibatalkan.
                                                </p>

                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-neutral-800 hover:bg-neutral-700 border border-neutral-700 rounded-xl font-semibold text-xs text-neutral-300 uppercase tracking-wider transition-colors">
                                                        {{ __('Batal') }}
                                                    </button>

                                                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 active:bg-red-700 rounded-xl font-bold text-xs text-white uppercase tracking-wider transition-colors shadow-[0_0_15px_rgba(239,68,68,0.3)]">
                                                        {{ __('Hapus Permanen') }}
                                                    </button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 px-6 text-center text-neutral-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 mb-3 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <p class="text-lg font-medium text-neutral-300">Belum ada portofolio</p>
                                            <p class="text-xs text-neutral-500 mt-1">Mulai unggah karya visual terbaik ZR LENS STUDIO.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
                
                <!-- Pagination Links -->
                @if($portfolios->hasPages())
                    <div class="px-6 py-4 border-t border-neutral-800 bg-neutral-950/50">
                        {{ $portfolios->links() }}
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</x-app-layout>
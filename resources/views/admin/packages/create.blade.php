<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-neutral-800 dark:text-neutral-100 leading-tight">
            {{ __('Tambah Paket Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-neutral-900 overflow-hidden shadow-xl sm:rounded-2xl border border-neutral-100 dark:border-neutral-800">
                <div class="p-8">
                    
                    <form action="{{ route('admin.packages.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Nama Paket -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Nama Paket Layanan</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 shadow-sm"
                                placeholder="Contoh: Paket Bronze Wedding" required>
                            @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Harga Paket -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Harga (Rp)</label>
                            <div class="relative mt-2">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-neutral-500 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" name="price" id="price" value="{{ old('price') }}" min="0" step="1000"
                                    class="block w-full pl-10 rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 shadow-sm"
                                    placeholder="Contoh: 3500000" required>
                            </div>
                            <p class="mt-1 text-xs text-neutral-500">Masukkan angka murni tanpa titik atau koma.</p>
                            @error('price') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Deskripsi / Fitur Paket</label>
                            <textarea name="description" id="description" rows="5" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 shadow-sm"
                                placeholder="Tekan 'Enter' untuk memisahkan setiap fitur agar otomatis menjadi daftar (bullet list) di halaman klien.">{{ old('description') }}</textarea>
                            @error('description') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4">
                            <a href="{{ route('admin.packages.index') }}" class="mr-4 inline-flex items-center px-4 py-2 border border-neutral-300 rounded-lg font-semibold text-xs text-neutral-700 dark:text-neutral-300 uppercase hover:bg-neutral-100 dark:hover:bg-neutral-800">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-amber-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase hover:bg-amber-700 shadow-md">
                                Simpan Paket
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-neutral-800 dark:text-neutral-100 leading-tight">
            {{ __('Tambah Portofolio Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-neutral-900 overflow-hidden shadow-xl sm:rounded-2xl border border-neutral-100 dark:border-neutral-800">
                <div class="p-8 text-neutral-900 dark:text-neutral-100">
                    
                    <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Judul Karya / Proyek</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 transition-colors shadow-sm"
                                placeholder="Contoh: Prewedding Outdoor Bandung" required>
                            @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Kategori Layanan</label>
                            <select name="category" id="category" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 transition-colors shadow-sm" required>
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Pilih Kategori --</option>
                                <option value="wedding" {{ old('category') == 'wedding' ? 'selected' : '' }}>Wedding / Pre-Wedding</option>
                                <option value="event" {{ old('category') == 'event' ? 'selected' : '' }}>Event & Dokumentasi</option>
                                <option value="graduation" {{ old('category') == 'graduation' ? 'selected' : '' }}>Graduation / Studio</option>
                            </select>
                            @error('category') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Deskripsi Proyek (Opsional)</label>
                            <textarea name="description" id="description" rows="4" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 transition-colors shadow-sm"
                                placeholder="Ceritakan konsep atau detail proyek ini...">{{ old('description') }}</textarea>
                            @error('description') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Image Upload & Preview -->
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-2">Unggah Foto Utama</label>
                            
                            <div class="flex items-center justify-center w-full">
                                <label for="image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-neutral-300 border-dashed rounded-lg cursor-pointer bg-neutral-50 dark:hover:bg-neutral-800 dark:bg-neutral-800 hover:bg-neutral-100 dark:border-neutral-600 dark:hover:border-neutral-500 transition-all relative overflow-hidden group">
                                    
                                    <!-- Image Preview Container -->
                                    <img id="image-preview" src="#" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover z-10 group-hover:opacity-50 transition-opacity" />
                                    
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 z-20">
                                        <svg class="w-8 h-8 mb-4 text-neutral-500 dark:text-neutral-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-neutral-500 dark:text-neutral-400"><span class="font-semibold">Klik untuk mengunggah</span> atau seret dan lepas</p>
                                        <p class="text-xs text-neutral-500 dark:text-neutral-400">JPG, PNG, atau WEBP (Maks. 2MB)</p>
                                    </div>
                                    <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewFile(this);" required />
                                </label>
                            </div>
                            @error('image') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4">
                            <a href="{{ route('admin.portfolios.index') }}" class="mr-4 inline-flex items-center px-4 py-2 bg-transparent border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-xs text-neutral-700 dark:text-neutral-300 uppercase tracking-widest hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-amber-600 dark:bg-amber-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 focus:bg-amber-700 active:bg-amber-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition-all shadow-md">
                                Simpan Portofolio
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Preview Gambar -->
    <script>
        function previewFile(input) {
            var preview = document.getElementById('image-preview');
            var file = input.files[0];
            var reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
                preview.classList.remove('hidden');
            }

            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = "";
                preview.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-neutral-800 dark:text-neutral-100 leading-tight">
            {{ __('Edit Portofolio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-neutral-900 overflow-hidden shadow-xl sm:rounded-2xl border border-neutral-100 dark:border-neutral-800">
                <div class="p-8 text-neutral-900 dark:text-neutral-100">
                    
                    <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Judul Karya / Proyek</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $portfolio->title) }}" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 transition-colors shadow-sm" required>
                            @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Kategori Layanan</label>
                            <select name="category" id="category" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 transition-colors shadow-sm" required>
                                <option value="wedding" {{ old('category', $portfolio->category) == 'wedding' ? 'selected' : '' }}>Wedding / Pre-Wedding</option>
                                <option value="event" {{ old('category', $portfolio->category) == 'event' ? 'selected' : '' }}>Event & Dokumentasi</option>
                                <option value="graduation" {{ old('category', $portfolio->category) == 'graduation' ? 'selected' : '' }}>Graduation / Studio</option>
                            </select>
                            @error('category') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Deskripsi Proyek</label>
                            <textarea name="description" id="description" rows="4" 
                                class="mt-2 block w-full rounded-lg border-neutral-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white focus:border-amber-500 focus:ring-amber-500 transition-colors shadow-sm">{{ old('description', $portfolio->description) }}</textarea>
                            @error('description') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Image Upload & Preview -->
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 dark:text-neutral-300 mb-2">Unggah Foto Baru (Biarkan kosong jika tidak ingin mengubah foto)</label>
                            
                            <div class="flex items-center justify-center w-full">
                                <label for="image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-neutral-300 border-dashed rounded-lg cursor-pointer bg-neutral-50 dark:hover:bg-neutral-800 dark:bg-neutral-800 hover:bg-neutral-100 dark:border-neutral-600 dark:hover:border-neutral-500 transition-all relative overflow-hidden group">
                                    
                                    <!-- Menampilkan gambar yang ada saat ini dari Storage -->
                                    <img id="image-preview" src="{{ asset('storage/' . $portfolio->image_path) }}" alt="Current Portfolio" class="absolute inset-0 w-full h-full object-cover z-10 group-hover:opacity-30 transition-opacity" />
                                    
                                    <!-- Ikon timpa (tampil saat di-hover) -->
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-black/40 w-full h-full">
                                        <svg class="w-10 h-10 mb-2 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="text-sm font-semibold text-white">Klik untuk menimpa foto ini</p>
                                    </div>
                                    
                                    <!-- Input tidak wajib (required dihapus pada Edit) -->
                                    <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewFile(this);" />
                                </label>
                            </div>
                            @error('image') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4">
                            <a href="{{ route('admin.portfolios.index') }}" class="mr-4 inline-flex items-center px-4 py-2 bg-transparent border border-neutral-300 dark:border-neutral-600 rounded-lg font-semibold text-xs text-neutral-700 dark:text-neutral-300 uppercase tracking-widest hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-amber-600 dark:bg-amber-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 transition-all shadow-md">
                                Update Portofolio
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Script Preview Gambar Sama -->
    <script>
        function previewFile(input) {
            var preview = document.getElementById('image-preview');
            var file = input.files[0];
            var reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
                // Pastikan opacity normal saat preview gambar baru dimuat
                preview.classList.remove('group-hover:opacity-30');
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-app-layout>
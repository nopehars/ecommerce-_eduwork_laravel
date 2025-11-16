<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Product: ' . $product->name) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Tambahkan penanganan error validasi di atas form --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <span class="block sm:inline">Ada masalah dengan input Anda.</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100"> {{-- Warna teks diubah agar terlihat di dark mode --}}
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        
                        {{-- 1. Product Name (Ditambahkan old() support) --}}
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Name</label>
                            <input type="text" name="name" id="name"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 @error('name') border-red-500 @enderror" 
                                value="{{ old('name', $product->name) }}" {{-- PERBAIKAN: old() support --}}
                                required>
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- 2. Category (Perbaikan Nama Input & old() support) --}}
                        <div class="mb-4">
                            <label for="product_category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                            <select name="product_category_id" id="product_category_id" {{-- PERBAIKAN KRITIS: Nama input harus 'product_category_id' --}}
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 @error('product_category_id') border-red-500 @enderror">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ (old('product_category_id', $product->product_category_id) == $category->id) ? 'selected' : '' }} > {{-- PERBAIKAN: old() support & logika seleksi --}}
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('product_category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- 3. Description (Ditambahkan old() support) --}}
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea> {{-- PERBAIKAN: old() support --}}
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="price_display" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price</label>
                            <input type="text" id="price_display"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 @error('price') border-red-500 @enderror"
                                placeholder="1.000.000" required>
                            
                            <input type="hidden" name="price" id="price_hidden" value="{{ old('price', $product->price) }}" required>
                            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- 5. Stock (Ditambahkan old() support) --}}
                        <div class="mb-4">
                            <label for="stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stock</label>
                            <input type="number" name="stock" id="stock"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 @error('stock') border-red-500 @enderror"
                                min="0" value="{{ old('stock', $product->stock) }}" required>
                            @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        @if($product->image)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current Image</label>
                                <img src="{{ asset('storage/' . $product->image) }}" {{-- PERBAIKAN: Gunakan asset('storage/'...) --}}
                                    alt="{{ $product->name }}" class="mt-2 h-32 w-32 object-cover">
                            </div>
                        @endif
                        {{-- 7. Image Input --}}
                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Image (New)</label>
                            <input type="file" name="image" id="image"
                                class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-300 @error('image') border-red-500 @enderror" accept="image/*">
                            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm font-medium">Cancel</a>
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Save Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const priceDisplay = document.getElementById('price_display');
        const priceHidden = document.getElementById('price_hidden'); // ID disamakan dengan input hidden

        // PERBAIKAN KRITIS: Fungsi untuk format nilai.
        function formatPrice(value) {
            if (!value) return '';
            let numericValue = String(value).replace(/\D/g, '');
            return new Intl.NumberFormat('id-ID').format(numericValue);
        }

        // PERBAIKAN KRITIS: Inisialisasi nilai terformat saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            const initialPrice = priceHidden.value;
            priceDisplay.value = formatPrice(initialPrice);
        });

        // Event listener untuk input
        priceDisplay.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // hapus non-digit
            e.target.value = formatPrice(value); // format display
            priceHidden.value = value; // simpan angka asli ke input hidden
        });
    </script>
</x-app-layout>
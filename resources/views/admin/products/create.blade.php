<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-900">
                    <!-- Form to create a new product -->
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="name"  class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Name: </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category: </label>
                            <select name="product_category_id" id="category"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description: </label>
                            <textarea name="description" id="description" rows="4"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">value="{{ old('description') }}"</textarea>
                        </div>

                        <!-- FORMATTED PRICE INPUT -->
                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price: </label>
                            <input type="text" id="price_display"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="1.000.000" value="{{ old('price') }}" required>

                            <!-- hidden real input -->
                            <input type="hidden" name="price" id="price" required>
                        </div>

                        <div class="mb-4">
                            <label for="stock"  class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stock: </label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock') }}"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                min="0" required>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Image: </label>
                            <input type="file" name="image" id="image"
                                class="mt-1 block w-full text-sm text-gray-700" accept="image/*">
                        </div>

                        <div class="flex justify-end">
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

    <!-- SCRIPT UNTUK FORMAT HARGA -->
    <script>
        const priceDisplay = document.getElementById('price_display');
        const priceHidden = document.getElementById('price');

        priceDisplay.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // hapus non-digit
            let formatted = new Intl.NumberFormat('id-ID').format(value); // format 1.000.000
            e.target.value = formatted;
            priceHidden.value = value; // simpan angka asli ke input hidden
        });
    </script>
</x-app-layout>

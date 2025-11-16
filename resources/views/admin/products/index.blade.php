<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        {{-- ==================== BLOK PESAN FLASH BARU ==================== --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-4">
            @if (session('success'))
                {{-- Menggunakan {!! !!} agar tag <b> di pesan (dari controller) bisa dirender --}}
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{!! session('success') !!}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{!! session('error') !!}</span>
                </div>
            @endif
        </div>
        {{-- ==================== END BLOK PESAN FLASH ==================== --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Header & Button -->
                    <div class="mb-4 flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Product List</h3>
                        <a href="{{ route('products.create') }}" 
                           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            + Add Product
                        </a>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-300 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">ID</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Product Name</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Category</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Description</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Stock</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold">Image</th>
                                    <th class="px-4 py-2 text-center text-sm font-semibold">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($products as $product)
                                    <tr>
                                        <td class="px-4 py-2 text-sm">{{ $product->id }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $product->name }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $product->product_category->name ?? 'Uncategorized' }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $product->description ?? '-' }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $product->stock ?? 0 }}</td>
                                        <td class="px-4 py-2 text-sm">
                                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover">
                                        </td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center gap-2">
                                                <a href="{{ route('products.edit', $product->id) }}" 
                                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                                   Edit
                                                </a>
                                                <button 
                                                    onclick="openDeleteModal({{ $product->id }}, '{{ addslashes($product->name) }}')" 
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $products->onEachSide(1)->links() }}
                        </div>

                        @if($products->isEmpty())
                            <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                                Tidak ada produk yang tersedia.
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL DELETE ==================== --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-sm shadow-lg text-center">
            <h2 id="deleteMessage" class="text-lg font-semibold mb-4">
                Are you sure you want to delete this product?
            </h2>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="bg-gray-500 text-white px-4 py-1 rounded">Cancel
                    </button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded">Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== JS UNTUK DELETE ==================== --}}
    <script>
    // 1. Dapatkan URL dasar route DELETE menggunakan helper Laravel.
    // Kita gunakan placeholder '0' yang akan diganti dengan ID asli di JS.
    // Contoh output string: "http://domain.com/dashboard/products/0"
    const DELETE_URL_TEMPLATE = "{{ route('products.destroy', 0) }}";

    function openDeleteModal(id, name) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const message = document.getElementById('deleteMessage');

        // Tampilkan nama produk di pesan konfirmasi
        message.textContent = `Are you sure you want to delete the product "${name}"?`;

        // 2. KRITIS: Ganti placeholder '0' dengan ID produk yang sebenarnya.
        form.action = DELETE_URL_TEMPLATE.replace('/0', '/' + id);

        // Tampilkan modal
        modal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>

</x-app-layout>

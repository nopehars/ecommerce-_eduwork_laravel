<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product Categories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <!-- show succes message and error message -->
         {{-- ==================== PESAN FLASH (Success/Error) ==================== --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-4">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
        </div>
        <!-- end show succes message and error message -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Header & Button -->
                    <div class="mb-4 flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Product Categories List</h3>
                        <button onclick="openAddModal()" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            + Add Category
                        </button>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-300 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">ID</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Category Name</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Description</th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Total Products</th>
                                    <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($categories as $category)
                                    <tr>
                                        <td class="px-4 py-2 text-sm">
                                            {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                                        </td>
                                        <td class="px-4 py-2 text-sm">{{ $category->name }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $category->description ?? '-' }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $category->products_count ?? 0 }}</td>
                                        <td class="px-4 py-2 text-center">
                                            <div class="flex justify-center gap-2">
                                                <button 
                                                    onclick="openEditModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description ?? '') }}')"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                                    Edit
                                                </button>
                                                <button 
                                                    onclick="openDeleteModal({{ $category->id }})" 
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
                            {{ $categories->links() }}
                        </div>

                        @if($categories->isEmpty())
                            <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                                Tidak ada kategori yang tersedia.
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL ADD ==================== --}}
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-md shadow-lg">
            <h2 class="text-xl font-semibold mb-4">Add Category</h2>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm mb-1">Name: </label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2 dark:bg-gray-700" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm mb-1">Description: </label>
                    <textarea name="description" value="{{ old('description') }}" class="w-full border rounded px-3 py-2 dark:bg-gray-700"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAddModal()" class="bg-gray-500 text-white px-3 py-1 rounded">Cancel</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL EDIT ==================== --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-md shadow-lg">
            <h2 class="text-xl font-semibold mb-4">Edit Category</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block text-sm mb-1">Name</label>
                    <input id="editName" type="text" name="name" class="w-full border rounded px-3 py-2 dark:bg-gray-700" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm mb-1">Description</label>
                    <textarea id="editDescription" name="description" class="w-full border rounded px-3 py-2 dark:bg-gray-700"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="bg-gray-500 text-white px-3 py-1 rounded">Cancel</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL DELETE ==================== --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-sm shadow-lg text-center">
            <h2 class="text-lg font-semibold mb-4">Are you sure you want to delete this category?</h2>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-center gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="bg-gray-500 text-white px-4 py-1 rounded">Cancel</button>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded">Delete</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== SCRIPT ==================== --}}
    <script>
        // ========== ADD MODAL ==========
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }
        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        // ========== EDIT MODAL ==========
        function openEditModal(id, name, desc) {
            // KOREKSI: Menggunakan helper Blade dan prefix 'dashboard'
            document.getElementById('editForm').action = `{{ url('dashboard/categories') }}/${id}`;
            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = desc;
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // ========== DELETE MODAL ==========
        function openDeleteModal(id) {
            document.getElementById('deleteForm').action = `{{ url('dashboard/categories') }}/${id}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-gray-900 leading-tight flex items-center gap-2">
            <span>📁</span>
            <span class="text-indigo-600">{{ __('Category') }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-tr from-indigo-50 to-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 border-l-8 border-green-500 p-4 rounded-lg shadow-md animate-fade-in">
                    <p class="text-green-800 font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Add Category Form --}}
            <section class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <header class="px-8 py-5 border-b border-gray-100 bg-indigo-50">
                    <h3 class="text-xl font-semibold text-indigo-700 flex items-center gap-2">
                        <span class="text-2xl">➕</span> Add New Category
                    </h3>
                </header>

                <form method="POST" action="{{ route('categories.store') }}" class="px-8 py-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label for="name" class="block font-semibold text-gray-700 mb-2">Category Name <span class="text-red-500">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" 
                                class="w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                                placeholder="e.g. Appetizers" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block font-semibold text-gray-700 mb-2">Description</label>
                            <input id="description" type="text" name="description" value="{{ old('description') }}" 
                                class="w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                placeholder="Optional short description">
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 text-right">
                        <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition focus:outline-none focus:ring-4 focus:ring-indigo-300">
                            ➕ Add Category
                        </button>
                    </div>
                </form>
            </section>

            {{-- Categories Table --}}
            <section class="bg-white shadow-lg rounded-xl border border-gray-200 overflow-hidden">
                <header class="flex items-center justify-between px-8 py-5 border-b border-gray-100 bg-indigo-50">
                    <h3 class="text-xl font-semibold text-indigo-700 flex items-center gap-2">📚 All Categories</h3>
                </header>

                <div class="p-8 overflow-x-auto">
                    <table class="w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-indigo-100 text-indigo-700 uppercase text-xs tracking-wider font-semibold select-none">
                                <th class="px-6 py-3 text-left">Category</th>
                                <th class="px-6 py-3 text-left">Description</th>
                                <th class="px-6 py-3 text-left">Items Count</th>
                                <th class="px-6 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($categories as $category)
                                <tr class="hover:bg-indigo-50 transition">
                                    <td class="px-6 py-4 text-gray-900 font-semibold">{{ $category->name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $category->description ?? '—' }}</td>
                                    <td class="px-6 py-4">
                                        <button type="button" onclick="openItemsModal({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                            class="inline-block px-3 py-1 text-xs font-semibold bg-indigo-100 text-indigo-800 rounded-full hover:bg-indigo-200 transition">
                                            {{ $category->menu_items_count }} {{ Str::plural('item', $category->menu_items_count) }}
                                        </button>
                                    </td>
                                    <td class="px-6 py-4 space-x-4">

                                        <button type="button" onclick="openEditModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->description ?? '') }}')"
                                            class="text-indigo-600 hover:text-indigo-800 font-semibold transition">
                                            ✏ Edit
                                        </button>

                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Delete this category? Items will be uncategorized.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold transition">🗑 Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-500 italic">
                                        No categories found. Add one above!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg transform transition scale-100">

            <form id="editForm" method="POST" class="space-y-6 px-8 py-8">
                @csrf
                @method('PUT')

                <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                    <span>✏</span> Edit Category
                </h3>

                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Category Name <span class="text-red-500">*</span></label>
                    <input id="edit_name" name="name" type="text" 
                        class="w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" required>
                </div>

                <div>
                    <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="edit_description" name="description" rows="3" 
                        class="w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeEditModal()"
                        class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-6 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 shadow-md transition focus:outline-none focus:ring-4 focus:ring-indigo-300">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- Items Modal --}}
    <div id="itemsModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg transform transition scale-100">
            <div class="px-8 py-6">
                <h3 id="itemsModalTitle" class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                    📋 Items
                </h3>
                <ul id="itemsList" class="list-disc pl-6 max-h-64 overflow-y-auto text-gray-700">
                </ul>
                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeItemsModal()"
                        class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(id, name, description) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editForm').action = '/categories/' + id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description || '';
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function openItemsModal(categoryId, categoryName) {
            const modal = document.getElementById('itemsModal');
            const title = document.getElementById('itemsModalTitle');
            const list = document.getElementById('itemsList');

            title.textContent = `📋 Items in "${categoryName}"`;
            list.innerHTML = '<li>Loading...</li>';

            fetch(`/categories/${categoryId}/items`)
                .then(response => response.json())
                .then(data => {
                    if (data.items.length === 0) {
                        list.innerHTML = '<li class="italic text-gray-500">No items in this category.</li>';
                    } else {
                        list.innerHTML = '';
                        data.items.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item.name;
                            list.appendChild(li);
                        });
                    }
                })
                .catch(err => {
                    list.innerHTML = '<li class="text-red-500">Failed to load items.</li>';
                    console.error(err);
                });

            modal.classList.remove('hidden');
        }

        function closeItemsModal() {
            document.getElementById('itemsModal').classList.add('hidden');
        }
    </script>

    <style>
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fade-in {
            animation: fade-in 0.5s ease-in-out;
        }
    </style>

</x-app-layout>
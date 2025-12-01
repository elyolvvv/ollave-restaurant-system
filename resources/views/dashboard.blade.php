<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-4xl text-gray-900 leading-tight tracking-tight">
                🍽️ <span class="text-orange-600">Menu Items</span> Dashboard
            </h2>
        </div>
    </x-slot>

    <div class="py-10 bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">


            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-600 shadow rounded-lg p-4 animate-fade-in">
                    <p class="text-green-700 font-semibold tracking-wide">{{ session('success') }}</p>
                </div>
            @endif


            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white shadow-xl rounded-2xl p-6 border border-orange-100
                    hover:shadow-2xl transition transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-4 bg-orange-500 text-white rounded-xl shadow">
                            <i class="fas fa-utensils text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 font-medium">Total Items</p>
                            <p class="text-4xl font-extrabold text-gray-900">{{ $totalItems }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-xl rounded-2xl p-6 border border-blue-200
                    hover:shadow-2xl transition transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-4 bg-blue-500 text-white rounded-xl shadow">
                            <i class="fas fa-layer-group text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 font-medium">Total Categories</p>
                            <p class="text-4xl font-extrabold text-gray-900">{{ $totalCategories }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-xl rounded-2xl p-6 border border-green-200
                    hover:shadow-2xl transition transform hover:-translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="p-4 bg-green-500 text-white rounded-xl shadow">
                            <i class="fas fa-coins text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 font-medium">Average Price</p>
                            <p class="text-4xl font-extrabold text-gray-900">₱{{ number_format($averagePrice, 2) }}</p>
                        </div>
                    </div>
                </div>

            </div>


            <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200 hover:shadow-2xl transition">
                <h3 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    ➕ <span class="text-orange-600">Add Menu Item</span>
                </h3>

                <form method="POST" action="{{ route('menu-items.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="font-semibold text-gray-700">Item Name *</label>
                            <input type="text"
                                   name="name"
                                   class="mt-2 w-full rounded-xl border-gray-300 bg-gray-50 shadow-sm p-3
                                          focus:ring-2 focus:ring-orange-500 focus:bg-white transition"
                                   required>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">Price (₱) *</label>
                            <input type="number" step="0.01"
                                   name="price"
                                   class="mt-2 w-full rounded-xl border-gray-300 bg-gray-50 shadow-sm p-3
                                          focus:ring-2 focus:ring-orange-500 focus:bg-white transition"
                                   required>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">Category</label>
                            <select name="category_id"
                                    class="mt-2 w-full rounded-xl border-gray-300 bg-gray-50 shadow-sm p-3
                                           focus:ring-2 focus:ring-orange-500 focus:bg-white transition">
                                <option value="">-- Select Category --</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="font-semibold text-gray-700">Description</label>
                            <textarea name="description" rows="3"
                                      class="mt-2 w-full rounded-xl border-gray-300 bg-gray-50 shadow-sm p-3
                                             focus:ring-2 focus:ring-orange-500 focus:bg-white transition"></textarea>
                        </div>

                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="is_available" value="1" checked
                                   class="h-5 w-5 text-orange-600 rounded focus:ring-orange-500">
                            <span class="font-medium text-gray-700">Available</span>
                        </label>

                    </div>

                    <button class="mt-6 px-6 py-3 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition">
                        ➕ Add Item
                    </button>

                </form>
            </div>


            <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200 hover:shadow-2xl transition">
                <h3 class="text-3xl font-bold text-gray-800 mb-6">📋 Menu Items</h3>

                <div class="overflow-x-auto rounded-xl border border-gray-300 shadow-sm">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-100 text-gray-700 uppercase text-sm tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Item</th>
                                <th class="px-6 py-3">Category</th>
                                <th class="px-6 py-3">Price</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($menuItems as $item)
                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-900">{{ $item->name }}</p>
                                        <p class="text-gray-500 text-xs">{{ Str::limit($item->description, 40) }}</p>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($item->category)
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                                {{ $item->category->name }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">None</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 font-bold text-gray-800">
                                        ₱{{ number_format($item->price, 2) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($item->is_available)
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                                Available
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                                Unavailable
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center space-x-3">

                                        <button onclick='openEditModal(@json($item))'
                                            class="text-orange-600 font-semibold hover:text-orange-800 transition">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('menu-items.destroy', $item) }}"
                                              class="inline"
                                              onsubmit="return confirm('Delete this item?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="text-red-600 font-semibold hover:text-red-800 transition">
                                                Delete
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-500">
                                        No menu items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


        </div>
    </div>



    <!-- ⭐ Edit Modal -->
    <div id="editModal"
         class="hidden fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition">

        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl transform scale-95 animate-slide-up">

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="px-6 py-5 border-b">
                    <h3 class="text-2xl font-bold text-gray-800">✏ Edit Menu Item</h3>
                </div>

                <div class="px-6 py-5 space-y-5">

                    <div>
                        <label class="font-semibold text-gray-700">Item Name *</label>
                        <input id="edit_name" name="name" type="text"
                               class="mt-2 w-full rounded-xl p-3 border-gray-300 bg-gray-50 shadow-sm
                                      focus:ring-2 focus:ring-orange-500 transition">
                    </div>

                    <div>
                        <label class="font-semibold text-gray-700">Price *</label>
                        <input id="edit_price" name="price" type="number" step="0.01"
                               class="mt-2 w-full rounded-xl p-3 border-gray-300 bg-gray-50 shadow-sm
                                      focus:ring-2 focus:ring-orange-500 transition">
                    </div>

                    <div>
                        <label class="font-semibold text-gray-700">Category</label>
                        <select id="edit_category_id" name="category_id"
                                class="mt-2 w-full rounded-xl p-3 border-gray-300 bg-gray-50 shadow-sm
                                       focus:ring-2 focus:ring-orange-500 transition">
                            <option value="">-- Select Category --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="font-semibold text-gray-700">Description</label>
                        <textarea id="edit_description" name="description" rows="3"
                                  class="mt-2 w-full rounded-xl p-3 border-gray-300 bg-gray-50 shadow-sm
                                         focus:ring-2 focus:ring-orange-500 transition"></textarea>
                    </div>

                    <label class="flex items-center gap-2">
                        <input id="edit_is_available" type="checkbox" name="is_available" value="1"
                               class="h-5 w-5 text-orange-600 rounded focus:ring-orange-500">
                        <span class="font-semibold text-gray-700">Available</span>
                    </label>

                </div>

                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-2xl">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-4 py-2 rounded-xl bg-white border shadow hover:bg-gray-100 font-medium transition">
                        Cancel
                    </button>

                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold shadow hover:shadow-lg transform hover:-translate-y-0.5 transition">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>


    <script>
        function openEditModal(item) {
            document.getElementById('editForm').action = `/menu-items/${item.id}`;
            document.getElementById('edit_name').value = item.name;
            document.getElementById('edit_price').value = item.price;
            document.getElementById('edit_category_id').value = item.category_id ?? '';
            document.getElementById('edit_description').value = item.description ?? '';
            document.getElementById('edit_is_available').checked = item.is_available == 1;

            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>


    <style>
        @keyframes slide-up {
            from { opacity: 0; transform: translateY(25px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-slide-up {
            animation: slide-up .25s ease-out;
        }
    </style>

</x-app-layout>

@extends('layouts.admin')
@section('title', 'Products')
@section('page_title', 'Product Management')
@section('content')

    <div>
        <div class="flex justify-between items-center mb-6">
            <p class="text-sm text-gray-500">{{ $products->total() }} products total</p>
            <a href="{{ route('admin.products.create') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Add Product
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            @if($products->isEmpty())
                <div class="text-center py-16">
                    <p class="text-gray-400 text-sm mb-3">No products yet.</p>
                    <a href="{{ route('admin.products.create') }}" class="text-brand-600 hover:underline text-sm">Add your first
                        product →</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Artwork</th>
                                <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Type</th>
                                <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Price</th>
                                <th class="text-right px-6 py-3.5 font-semibold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($products as $product)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl overflow-hidden bg-brand-100 shrink-0">
                                                @if(file_exists(storage_path('app/public/' . $product->artwork->image_path)))
                                                    <img src="{{ asset('storage/' . $product->artwork->image_path) }}" alt=""
                                                        class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-brand-200 to-brand-300"></div>
                                                @endif
                                            </div>
                                            <span class="font-medium text-gray-800">{{ $product->artwork->creator_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2.5 py-1 bg-brand-100 text-brand-700 rounded-lg text-xs font-medium">{{ $product->type_label }}</span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900">${{ number_format($product->price, 2) }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold rounded-lg transition"
                                                data-modal="editProductModal" data-product-id="{{ $product->id }}"
                                                data-product-type="{{ $product->type }}" data-product-price="{{ $product->price }}"
                                                data-product-description="{{ $product->description }}">
                                                Edit
                                            </button>
                                            <button type="button"
                                                class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold rounded-lg transition"
                                                data-modal="deleteProductModal" data-product-id="{{ $product->id }}"
                                                data-product-name="{{ $product->artwork->creator_name }} – {{ $product->type_label }}">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

        {{-- =========================================================== --}}
        {{-- EDIT MODAL --}}
        {{-- =========================================================== --}}
        <div id="editProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog"
            aria-modal="true">

            <div id="editProductBackdrop"
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 ease-out"
                data-close-modal></div>

            <div id="editProductPanel"
                class="relative z-10 w-full max-w-lg opacity-0 translate-y-6 scale-95 transition-all duration-300 ease-out">
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Edit Product</h3>
                        </div>
                        <button type="button" data-close-modal
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form id="edit-product-form" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="px-6 py-5 space-y-4">
                            <div>
                                <label
                                    class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Product
                                    Type</label>
                                <select name="type" id="edit-product-type"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white">
                                    <option value="tshirt">T-Shirt</option>
                                    <option value="hoodie">Hoodie</option>
                                    <option value="mug">Mug</option>
                                    <option value="phone_case">Phone Case</option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Price
                                    ($)</label>
                                <input type="number" step="0.01" name="price" id="edit-product-price" min="0" required
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white"
                                    placeholder="0.00">
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Description</label>
                                <textarea name="description" id="edit-product-description" rows="3"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white resize-none"
                                    placeholder="Optional description..."></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <button type="button" data-close-modal
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-100 transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-semibold text-gray-900 bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- =========================================================== --}}
        {{-- DELETE MODAL --}}
        {{-- =========================================================== --}}
        <div id="deleteProductModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog"
            aria-modal="true">

            <div id="deleteProductBackdrop"
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 ease-out"
                data-close-modal></div>

            <div id="deleteProductPanel"
                class="relative z-10 w-full max-w-md opacity-0 translate-y-6 scale-95 transition-all duration-300 ease-out">
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-red-100 text-red-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Delete Product</h3>
                        </div>
                        <button type="button" data-close-modal
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form id="delete-product-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="px-6 py-6">
                            <div class="flex gap-4 items-start">
                                <div
                                    class="w-12 h-12 flex-shrink-0 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 mb-1">Are you sure?</p>
                                    <p class="text-sm text-gray-500">You are about to permanently delete <strong
                                            id="delete-product-name" class="text-gray-800"></strong>. This action cannot be
                                        undone.</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <button type="button" data-close-modal
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-100 transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-semibold text-gray-900 bg-red-600 rounded-xl hover:bg-red-700 transition shadow-sm">
                                Yes, Delete
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modals = {
                editProductModal: { backdrop: 'editProductBackdrop', panel: 'editProductPanel' },
                deleteProductModal: { backdrop: 'deleteProductBackdrop', panel: 'deleteProductPanel' },
            };

            function openModal(modalId) {
                const modal = document.getElementById(modalId);
                const backdrop = document.getElementById(modals[modalId].backdrop);
                const panel = document.getElementById(modals[modalId].panel);
                if (!modal) return;
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                requestAnimationFrame(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    panel.classList.remove('opacity-0', 'translate-y-6', 'scale-95');
                    panel.classList.add('opacity-100', 'translate-y-0', 'scale-100');
                });
            }

            function closeModal(modal) {
                if (!modal) return;
                const modalId = modal.id;
                const backdrop = document.getElementById(modals[modalId].backdrop);
                const panel = document.getElementById(modals[modalId].panel);
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                panel.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
                panel.classList.add('opacity-0', 'translate-y-6', 'scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 300);
            }

            // Open triggers
            document.querySelectorAll('[data-modal]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const modalId = this.dataset.modal;

                    if (modalId === 'editProductModal') {
                        const typeSelect = document.getElementById('edit-product-type');
                        typeSelect.value = this.dataset.productType;
                        document.getElementById('edit-product-price').value = this.dataset.productPrice;
                        document.getElementById('edit-product-description').value = this.dataset.productDescription ?? '';
                        document.getElementById('edit-product-form').action = '/admin/products/' + this.dataset.productId;
                    }

                    if (modalId === 'deleteProductModal') {
                        document.getElementById('delete-product-name').textContent = this.dataset.productName;
                        document.getElementById('delete-product-form').action = '/admin/products/' + this.dataset.productId;
                    }

                    openModal(modalId);
                });
            });

            // Close triggers
            document.querySelectorAll('[data-close-modal]').forEach(el => {
                el.addEventListener('click', function () {
                    closeModal(this.closest('#editProductModal, #deleteProductModal'));
                });
            });

            // ESC key
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('#editProductModal:not(.hidden), #deleteProductModal:not(.hidden)')
                        .forEach(m => closeModal(m));
                }
            });
        });
    </script>
@endsection
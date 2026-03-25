@extends('layouts.admin')
@section('title', 'Products')
@section('page_title', 'Product Management')
@section('content')

    <div class="flex justify-between items-center mb-6">
        <p class="text-sm text-gray-500">{{ $products->total() }} products total</p>
        <a href="{{ route('admin.products.create') }}"
            class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl transition-colors">
            + Add Product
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
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                        onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold rounded-lg transition-colors">
                                            Delete
                                        </button>
                                    </form>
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

@endsection
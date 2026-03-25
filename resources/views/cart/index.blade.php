@extends('layouts.app')
@section('title', 'Cart – Ablers')
@section('content')

    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-16">
        <h1 class="text-4xl font-hand text-brand-900 mb-8">Shopping Cart</h1>

        @if(empty($items))
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-100">
                <div class="w-16 h-16 bg-brand-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Your cart is empty</h2>
                <p class="text-gray-400 mb-6">Discover amazing artwork and add products to your cart.</p>
                <a href="{{ route('home') }}"
                    class="inline-block px-6 py-3 bg-accent-500 text-white rounded-2xl font-bold hover:bg-accent-600 transition-colors shadow-sm">
                    Browse Gallery
                </a>
            </div>
        @else
            <div class="space-y-4 mb-8">
                @foreach($items as $item)
                    <div
                        class="bg-white rounded-2xl border border-gray-100 p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center shadow-sm">
                        {{-- Artwork thumb --}}
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-brand-50 shrink-0">
                            @if(file_exists(storage_path('app/public/' . $item['product']->artwork->image_path)))
                                <img src="{{ asset('storage/' . $item['product']->artwork->image_path) }}" alt=""
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-brand-200 to-brand-300"></div>
                            @endif
                        </div>

                        {{-- Details --}}
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 truncate">{{ $item['product']->artwork->creator_name }}</p>
                            <p class="text-sm text-gray-500">{{ $item['product']->type_label }} ·
                                ${{ number_format($item['product']->price, 2) }}</p>
                        </div>

                        {{-- Quantity --}}
                        <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                            <select name="quantity" onchange="this.form.submit()"
                                class="px-3 py-2 border border-gray-200 rounded-xl text-sm text-gray-700 focus:border-brand-400 outline-none">
                                @for($q = 1; $q <= 10; $q++)
                                    <option value="{{ $q }}" {{ $item['quantity'] == $q ? 'selected' : '' }}>{{ $q }}</option>
                                @endfor
                            </select>
                        </form>

                        {{-- Subtotal --}}
                        <p class="font-bold text-brand-700 text-lg w-20 text-right">${{ number_format($item['subtotal'], 2) }}</p>

                        {{-- Remove --}}
                        <form method="POST" action="{{ route('cart.remove') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                            <button type="submit"
                                class="p-2 text-gray-400 hover:text-red-500 transition-colors rounded-lg hover:bg-red-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center justify-between text-gray-600 mb-2">
                    <span>Subtotal</span>
                    <span class="font-semibold">${{ number_format($total, 2) }}</span>
                </div>
                <div class="flex items-center justify-between text-gray-600 mb-5 pb-5 border-b border-gray-100">
                    <span>Shipping</span>
                    <span class="text-accent-600 font-medium">Free</span>
                </div>
                <div class="flex items-center justify-between text-xl font-bold text-gray-900 mb-6">
                    <span>Total</span>
                    <span class="text-brand-700">${{ number_format($total, 2) }}</span>
                </div>
                <a href="{{ route('checkout.create') }}"
                    class="block w-full text-center py-3.5 bg-warm-500 hover:bg-warm-400 text-brand-900 font-bold rounded-2xl transition-all shadow-lg">
                    Proceed to Checkout
                </a>
                <a href="{{ route('home') }}" class="block text-center text-brand-600 hover:underline text-sm mt-4">
                    ← Continue Shopping
                </a>
            </div>
        @endif
    </div>

@endsection
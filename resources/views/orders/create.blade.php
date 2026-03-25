@extends('layouts.app')
@section('title', 'Checkout – Ablers')
@section('content')

    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-16">
        <h1 class="text-3xl font-bold text-gray-900 mb-10">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            {{-- Order Form --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Shipping Information</h2>
                    <form method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="customer_name">Full Name
                                <span class="text-red-400">*</span></label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}"
                                placeholder="Your full name"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition">
                            @error('customer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="phone">Phone Number <span
                                    class="text-red-400">*</span></label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                placeholder="+962 7X XXX XXXX"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition">
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="address">Delivery Address
                                <span class="text-red-400">*</span></label>
                            <textarea id="address" name="address" rows="3" placeholder="Street, city, postal code…"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition resize-none">{{ old('address') }}</textarea>
                            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 mt-2 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold rounded-2xl transition-all shadow-lg shadow-brand-200 active:scale-[0.98]">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 mb-5">Order Summary</h2>
                    <div class="space-y-3 mb-5">
                        @foreach($items as $item)
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg overflow-hidden bg-brand-100 shrink-0">
                                    @if(file_exists(storage_path('app/public/' . $item['product']->artwork->image_path)))
                                        <img src="{{ asset('storage/' . $item['product']->artwork->image_path) }}" alt=""
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-brand-200 to-brand-300"></div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">{{ $item['product']->type_label }}</p>
                                    <p class="text-xs text-gray-500">by {{ $item['product']->artwork->creator_name }} ×
                                        {{ $item['quantity'] }}</p>
                                </div>
                                <p class="text-sm font-bold text-gray-900">${{ number_format($item['subtotal'], 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-gray-100 pt-4 flex items-center justify-between">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-xl font-extrabold text-brand-700">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
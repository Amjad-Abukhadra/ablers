@extends('layouts.app')
@section('title', 'Shop – Ablers')

@section('content')
<div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">

    {{-- Page Header --}}
    <div class="flex items-end justify-between mb-10">
        <div>
            <h1 class="text-5xl md:text-6xl font-extrabold text-kid-slate font-hand mb-2">
                Our <span class="text-kid-green">Products</span>
            </h1>
            <p class="text-kid-slate/70 font-medium">Each artwork can be printed on quality products.</p>
        </div>
    </div>

    @if($artworks->isEmpty())
        <div class="text-center py-24 bg-white rounded-3xl border-4 border-kid-slate shadow-drawn">
            <div class="w-20 h-20 bg-brand-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-kid-slate font-hand">No products yet</h3>
            <p class="mt-2 text-kid-slate/60 font-medium">Check back soon — new art is being reviewed!</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($artworks as $artwork)
                <div class="group bg-white rounded-3xl overflow-hidden shadow-drawn hover:shadow-drawn-hover border-4 border-kid-slate transition-all duration-300 hover:-translate-y-1">

                    {{-- Artwork Image --}}
                    <div class="relative overflow-hidden aspect-square bg-brand-50">
                        @if(file_exists(storage_path('app/public/' . $artwork->image_path)))
                            <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                alt="{{ $artwork->creator_name }}'s artwork"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-100 to-brand-200">
                                <svg class="w-16 h-16 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="p-5">
                        <div class="mb-3">
                            <p class="text-xs font-semibold text-brand-500 uppercase tracking-widest mb-1">
                                By {{ $artwork->creator_name }}
                            </p>
                            @if($artwork->description)
                                <p class="text-gray-600 text-sm leading-relaxed line-clamp-2">{{ $artwork->description }}</p>
                            @endif
                        </div>

                        {{-- Products --}}
                        @if($artwork->products->count() > 0)
                            <div class="space-y-2 mt-4">
                                @foreach($artwork->products as $product)
                                    <div class="flex items-center justify-between bg-gray-50 rounded-xl px-3 py-2 hover:bg-gray-100 transition-colors">
                                        <a href="{{ route('products.show', $product) }}" class="flex items-center gap-2 group/link">
                                            <span class="text-xs font-medium text-gray-600 group-hover/link:text-brand-600 transition-colors">{{ $product->type_label }}</span>
                                            <svg class="w-3 h-3 text-gray-400 group-hover/link:text-brand-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                        <div class="flex items-center gap-3">
                                            <span class="text-sm font-bold text-brand-700">${{ number_format($product->price, 2) }}</span>
                                            <form method="POST" action="{{ route('cart.add') }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <button type="submit"
                                                    class="px-3 py-1 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                                    + Cart
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-gray-400 mt-3">No products available yet.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-14">
            {{ $artworks->links() }}
        </div>
    @endif
</div>
@endsection
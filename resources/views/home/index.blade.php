@extends('layouts.app')
@section('title', 'Gallery – Ablers')
@section('content')

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-kid-yellow/10 py-24 px-4 border-b-4 border-kid-slate">
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute top-10 left-10 w-24 h-24 border-4 border-kid-red rounded-full"></div>
            <div class="absolute bottom-10 right-10 w-32 h-32 border-4 border-kid-green rounded-lg rotate-12"></div>
            <div class="absolute top-1/2 left-1/4 w-16 h-16 border-4 border-kid-slate opacity-20 rotate-45"></div>
        </div>
        <div class="relative max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 bg-white border-2 border-kid-slate rounded-full px-4 py-1.5 text-kid-slate text-sm font-bold mb-6 shadow-drawn">
                <span class="w-2 h-2 bg-kid-green rounded-full animate-pulse"></span>
                Art with Purpose
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-hand font-bold tracking-tight leading-tight mb-5 text-kid-slate">
                Every piece tells<br><span class="text-kid-red">a unique story.</span>
            </h1>
            <p class="text-kid-slate/80 text-lg sm:text-xl max-w-2xl mx-auto mb-10 leading-relaxed font-medium">
                Browse and shop artwork created by individuals with special needs. Each purchase directly supports an artist
                and their family.
            </p>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="#gallery"
                    class="px-8 py-3.5 bg-kid-red text-white font-bold rounded-2xl border-2 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all">
                    Browse Gallery
                </a>
                <a href="{{ route('submit.create') }}"
                    class="px-8 py-3.5 bg-kid-green text-white font-bold rounded-2xl border-2 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all">
                    Submit Artwork
                </a>
            </div>
        </div>
    </section>

    {{-- Stats Strip --}}
    <div class="bg-white border-b border-gray-100 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 gap-6 text-center">
                <div>
                    <p class="text-2xl font-bold text-brand-700">{{ $artworks->count() }}</p>
                    <p class="text-gray-500 text-sm mt-0.5">Artworks Published</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-brand-700">{{ $artworks->sum(fn($a) => $a->products->count()) }}</p>
                    <p class="text-gray-500 text-sm mt-0.5">Products Available</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-brand-700">{{ $artworks->unique('creator_name')->count() }}</p>
                    <p class="text-gray-500 text-sm mt-0.5">Artists Featured</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Featured Products --}}
    @if(isset($featuredProducts) && $featuredProducts->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-gray-50/50">
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="text-gray-500 mt-1">Check out some of our most loved items.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-brand-600 font-semibold hover:text-brand-700">View All</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
                <div class="group bg-white rounded-3xl overflow-hidden shadow-drawn hover:shadow-drawn-hover border-4 border-kid-slate transition-all duration-300 hover:-translate-y-1 flex flex-col relative">
                    <a href="{{ route('products.show', $product) }}" class="block aspect-square bg-brand-50 p-6 flex items-center justify-center relative overflow-hidden group-hover:bg-brand-100 transition-colors">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ Storage::url($product->images[0]) }}" alt="{{ $product->artwork->title }}"
                                class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500 z-10 relative drop-shadow-md">
                        @elseif($product->artwork->image_path)
                            <img src="{{ Storage::url($product->artwork->image_path) }}" alt="{{ $product->artwork->title }}"
                                class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500 z-10 relative drop-shadow-md">
                        @else
                            <div class="text-gray-400">No Image</div>
                        @endif
                    </a>
                    
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="text-xs font-bold text-kid-red mb-1 uppercase tracking-wider">
                            {{ str_replace('_', ' ', $product->type) }}
                        </div>
                        <h3 class="text-xl font-bold text-kid-slate mb-1 leading-tight line-clamp-1">
                            <a href="{{ route('products.show', $product) }}" class="hover:text-kid-green transition-colors">
                                {{ $product->artwork->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-kid-slate/70 mb-4 font-medium">by {{ $product->artwork->creator_name }}</p>
                        
                        <div class="mt-auto flex items-center justify-between pt-4 border-t-2 border-kid-slate/10">
                            <span class="text-2xl font-bold text-kid-slate">${{ number_format($product->price, 2) }}</span>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="p-2.5 bg-kid-slate text-white rounded-xl hover:bg-kid-green border-2 border-kid-slate hover:-translate-y-1 transition-all active:translate-y-0" title="Add to Cart">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Gallery --}}
    <section id="gallery" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-end justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Art Gallery</h2>
                <p class="text-gray-500 mt-1">Each artwork can be printed on quality products.</p>
            </div>
        </div>

        @if($artworks->isEmpty())
            <div class="text-center py-24">
                <div class="w-20 h-20 bg-brand-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No artworks yet</h3>
                <p class="text-gray-400">Check back soon — new art is being reviewed!</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($artworks as $artwork)
                    <div
                        class="group bg-white rounded-3xl overflow-hidden shadow-drawn hover:shadow-drawn-hover border-4 border-kid-slate transition-all duration-300 hover:-translate-y-1">
                        {{-- Artwork Image --}}
                        <div class="relative overflow-hidden aspect-square bg-brand-50">
                            @if(file_exists(storage_path('app/public/' . $artwork->image_path)))
                                <img src="{{ asset('storage/' . $artwork->image_path) }}" alt="{{ $artwork->creator_name }}'s artwork"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-100 to-brand-200">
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
                                <p class="text-xs font-semibold text-brand-500 uppercase tracking-widest mb-1">By
                                    {{ $artwork->creator_name }}
                                </p>
                                @if($artwork->description)
                                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-2">{{ $artwork->description }}</p>
                                @endif
                            </div>

                            {{-- Products --}}
                            @if($artwork->products->count() > 0)
                                <div class="space-y-2 mt-4">
                                    @foreach($artwork->products as $product)
                                        <div class="flex items-center justify-between bg-gray-50 rounded-xl px-3 py-2">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-medium text-gray-600">{{ $product->type_label }}</span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="text-sm font-bold text-brand-700">${{ number_format($product->price, 2) }}</span>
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
        @endif
    </section>

    <section
        class="bg-white text-kid-slate mx-4 sm:mx-8 lg:mx-auto lg:max-w-7xl rounded-3xl mb-16 px-8 py-16 text-center relative overflow-hidden border-4 border-kid-slate shadow-drawn">
        <div class="relative z-10">
            <h2 class="text-3xl sm:text-5xl font-hand font-bold mb-3 text-kid-red">Know an artist?</h2>
            <p class="text-kid-slate/80 mb-8 max-w-md mx-auto font-medium">Help us showcase their work and give them the recognition they
                deserve.</p>
            <a href="{{ route('submit.create') }}"
                class="inline-block px-8 py-3.5 bg-kid-yellow text-kid-slate font-bold rounded-2xl border-2 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all">
                Submit Their Artwork
            </a>
        </div>
    </section>

@endsection
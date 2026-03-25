@extends('layouts.app')
@section('title', 'Gallery – Ablers')
@section('content')

    {{-- Hero --}}
    <section
        class="relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-950 text-white py-24 px-4">
        <div class="absolute inset-0 opacity-20"
            style="background-image: radial-gradient(circle at 25% 40%, #facc15 0%, transparent 50%), radial-gradient(circle at 75% 60%, #ef4444 0%, transparent 50%)">
        </div>
        <div class="relative max-w-4xl mx-auto text-center">
            <div
                class="inline-flex items-center gap-2 bg-brand-700/50 border border-brand-600 rounded-full px-4 py-1.5 text-brand-200 text-sm font-medium mb-6">
                <span class="w-2 h-2 bg-accent-400 rounded-full animate-pulse"></span>
                Art with Purpose
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-5">
                Every piece tells<br><span class="text-brand-300">a unique story.</span>
            </h1>
            <p class="text-brand-200 text-lg sm:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                Browse and shop artwork created by individuals with special needs. Each purchase directly supports an artist
                and their family.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#gallery"
                    class="px-8 py-3.5 bg-accent-500 text-white font-bold rounded-2xl hover:bg-accent-600 transition-colors shadow-lg">
                    Browse Gallery
                </a>
                <a href="{{ route('submit.create') }}"
                    class="px-8 py-3.5 bg-warm-500 text-brand-900 font-bold rounded-2xl hover:bg-warm-400 transition-colors shadow-lg">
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
                        class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 hover:-translate-y-1">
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

    {{-- CTA --}}
    <section
        class="bg-brand-900 text-white mx-4 sm:mx-8 lg:mx-auto lg:max-w-7xl rounded-3xl mb-16 px-8 py-16 text-center relative overflow-hidden">
        <div
            class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-warm-500 rounded-full mix-blend-multiply filter blur-2xl opacity-50">
        </div>
        <div
            class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-accent-500 rounded-full mix-blend-multiply filter blur-2xl opacity-50">
        </div>
        <div class="relative z-10">
            <h2 class="text-3xl sm:text-4xl font-hand mb-3 text-warm-400">Know an artist?</h2>
            <p class="text-brand-200 mb-8 max-w-md mx-auto">Help us showcase their work and give them the recognition they
                deserve.</p>
            <a href="{{ route('submit.create') }}"
                class="inline-block px-8 py-3.5 bg-accent-500 text-white font-bold rounded-2xl hover:bg-accent-600 transition-colors shadow-lg">
                Submit Their Artwork
            </a>
        </div>
    </section>

@endsection
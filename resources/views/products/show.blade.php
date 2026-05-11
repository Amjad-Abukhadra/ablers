@extends('layouts.app')
@section('title', ($product->artwork->creator_name ?? 'Artwork') . ' - ' . $product->type_label . ' - Ablers')

@section('content')
@php
    $artworkImage = $product->artwork && $product->artwork->image_path
        ? asset('storage/' . $product->artwork->image_path)
        : null;

    $productImages = collect($product->images ?? [])
        ->filter()
        ->map(function ($image) {
            return \Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '/'])
                ? $image
                : asset('storage/' . $image);
        });

    $galleryImages = collect([$artworkImage])
        ->filter()
        ->merge($productImages)
        ->unique()
        ->values();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 lg:py-16">
    <a href="{{ route('products.index') }}"
        class="inline-flex items-center gap-2 text-sm font-bold text-kid-slate/60 hover:text-kid-green transition-colors group mb-8">
        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Products
    </a>

    <section class="flex flex-col md:flex-row items-start gap-8 md:gap-12 lg:gap-16">
        <div x-data="{ images: @js($galleryImages), active: 0 }" class="space-y-3 w-full md:w-1/2">
            <div class="relative overflow-hidden rounded-xl bg-white border-2 border-kid-slate/10 shadow-[0_14px_34px_rgba(15,23,42,0.08)] w-full">
                <div class="aspect-square bg-gradient-to-br from-white via-warm-50 to-brand-100 p-3 sm:p-4 flex items-center justify-center">
                    <template x-if="images.length">
                        <img :src="images[active]" alt="Artwork by {{ $product->artwork->creator_name ?? 'Unknown Artist' }}"
                            class="w-full h-full object-contain object-left drop-shadow-xl">
                    </template>

                    <template x-if="!images.length">
                        <div class="text-center">
                            <svg class="w-20 h-20 text-kid-slate/15 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-kid-slate/40 font-bold">No image available</span>
                        </div>
                    </template>
                </div>

                <span class="absolute top-3 left-3 px-2.5 py-0.5 bg-kid-yellow text-kid-slate text-[11px] font-extrabold uppercase rounded-full border-2 border-kid-slate shadow-sm">
                    {{ $product->type_label }}
                </span>
            </div>

            <template x-if="images.length > 1">
                <div class="grid grid-cols-4 gap-2">
                    <template x-for="(image, index) in images" :key="image">
                        <button type="button" @click="active = index"
                            class="aspect-square rounded-lg overflow-hidden bg-white border-2 transition-all"
                            :class="active === index ? 'border-kid-green shadow-drawn' : 'border-kid-slate/10 hover:border-kid-slate/40'">
                            <img :src="image" alt="" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </template>
        </div>

        <div class="w-full md:w-1/2 max-w-2xl">
            <div class="mb-5">
                <p class="text-sm font-extrabold uppercase tracking-wider text-kid-red mb-3">
                    Artwork by {{ $product->artwork->creator_name ?? 'Unknown Artist' }}
                </p>
                <h1 class="font-hand text-4xl sm:text-5xl font-extrabold text-kid-slate leading-none mb-3">
                    {{ $product->type_label }}
                </h1>
                <p class="text-base text-kid-slate/70 leading-relaxed font-medium">
                    Original artwork brought onto a quality {{ strtolower($product->type_label) }}, made to celebrate the artist behind it.
                </p>
            </div>

            <div class="bg-white border-2 border-kid-slate/10 rounded-xl p-5 shadow-[0_14px_34px_rgba(15,23,42,0.06)] mb-6">
                <div class="flex items-start justify-between gap-5 mb-5">
                    <div>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-kid-slate/50 mb-1">Price</span>
                        <span class="text-3xl font-extrabold text-kid-slate">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-kid-green/10 text-kid-green text-xs font-extrabold uppercase">
                        In stock
                    </span>
                </div>

                @if($product->description)
                    <div class="border-t border-kid-slate/10 pt-5 mb-6">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-kid-slate/50 mb-2">About this product</h2>
                        <p class="text-kid-slate/80 leading-relaxed font-medium">{{ $product->description }}</p>
                    </div>
                @endif

                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-3 px-6 py-3.5 bg-kid-green text-white text-base font-extrabold rounded-xl border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover hover:-translate-y-1 active:translate-y-0 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white/70 rounded-xl border border-kid-slate/10 p-5">
            <p class="text-sm font-extrabold text-kid-slate">Supports the artist</p>
            <p class="text-xs text-kid-slate/55 mt-1">Every order helps showcase original work.</p>
        </div>
        <div class="bg-white/70 rounded-xl border border-kid-slate/10 p-5">
            <p class="text-sm font-extrabold text-kid-slate">Made with care</p>
            <p class="text-xs text-kid-slate/55 mt-1">Artwork is treated as the main feature.</p>
        </div>
        <div class="bg-white/70 rounded-xl border border-kid-slate/10 p-5">
            <p class="text-sm font-extrabold text-kid-slate">Easy checkout</p>
            <p class="text-xs text-kid-slate/55 mt-1">Simple cart and delivery details.</p>
        </div>
    </section>

    <section class="mt-12 lg:mt-16 border-y-2 border-kid-slate/10 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-[0.7fr_1fr] gap-8 lg:gap-14 items-start">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-wider text-kid-red mb-3">Artist story</p>
                <h2 class="font-hand text-4xl sm:text-5xl font-extrabold text-kid-slate leading-tight">
                    Created by {{ $product->artwork->creator_name ?? 'an Ablers artist' }}
                </h2>
            </div>
            <div class="space-y-4 text-kid-slate/75 leading-relaxed font-medium">
                @if($product->artwork && $product->artwork->description)
                    <p>{{ $product->artwork->description }}</p>
                @else
                    <p>This piece is part of the Ablers collection, where original artwork becomes everyday products people can use, gift, and enjoy.</p>
                @endif
                <p class="text-kid-slate/55">
                    Each product keeps the artwork at the center, so the artist's voice stays visible beyond the gallery wall.
                </p>
            </div>
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="mt-12 lg:mt-16">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-extrabold uppercase tracking-wider text-kid-red mb-2">Related products</p>
                    <h2 class="font-hand text-4xl sm:text-5xl font-extrabold text-kid-slate">
                        More from this artwork
                    </h2>
                </div>

                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-kid-slate/60 hover:text-kid-green transition-colors">
                    View all products
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <article class="group bg-white rounded-2xl overflow-hidden border-2 border-kid-slate/10 hover:border-kid-slate/30 shadow-md hover:shadow-lg transition-all">
                        <a href="{{ route('products.show', $related) }}" class="block">
                            <div class="aspect-square bg-gradient-to-br from-white to-warm-50 p-5 flex items-center justify-center">
                                @if($related->artwork && $related->artwork->image_path)
                                    <img src="{{ asset('storage/' . $related->artwork->image_path) }}"
                                        alt="Artwork by {{ $related->artwork->creator_name }}"
                                        class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <span class="text-kid-slate/30 font-bold">No image</span>
                                @endif
                            </div>
                        </a>

                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div>
                                    <h3 class="font-extrabold text-kid-slate leading-tight">
                                        <a href="{{ route('products.show', $related) }}" class="hover:text-kid-green transition-colors">
                                            {{ $related->type_label }}
                                        </a>
                                    </h3>
                                    <p class="text-xs text-kid-slate/50 mt-1">
                                        By {{ $related->artwork->creator_name ?? 'Ablers artist' }}
                                    </p>
                                </div>

                                <span class="text-lg font-extrabold text-kid-slate">
                                    ${{ number_format($related->price, 2) }}
                                </span>
                            </div>

                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $related->id }}">
                                <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-kid-slate text-white rounded-xl hover:bg-kid-green font-extrabold transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Add
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection

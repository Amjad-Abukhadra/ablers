@extends('layouts.app')
@section('title', $product->artwork->creator_name . ' – ' . $product->type_label . ' – Ablers')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

    {{-- Back Link --}}
    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-kid-slate/70 hover:text-kid-green font-bold text-sm mb-8 transition-colors group">
        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Products
    </a>

    <div class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn overflow-hidden">
        <div class="flex flex-col md:flex-row">

            {{-- Image Section --}}
            <div class="w-full md:w-1/2 bg-gradient-to-br from-brand-50 to-warm-100 p-8 md:p-12 flex items-center justify-center relative"
                x-data="{
                    mainImage: '{{ $product->artwork && $product->artwork->image_path ? asset('storage/' . $product->artwork->image_path) : '' }}'
                }">
                <div class="w-full aspect-square flex items-center justify-center">
                    <template x-if="mainImage">
                        <img :src="mainImage" alt="Artwork by {{ $product->artwork->creator_name ?? 'Unknown' }}"
                            class="w-full h-full object-contain drop-shadow-xl">
                    </template>
                    <template x-if="!mainImage">
                        <div class="text-center">
                            <svg class="w-20 h-20 text-kid-slate/15 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-kid-slate/30 font-bold">No Image Available</span>
                        </div>
                    </template>
                </div>

                {{-- Type Badge --}}
                <span class="absolute top-6 left-6 px-4 py-1.5 bg-kid-yellow text-kid-slate text-xs font-bold uppercase tracking-wider rounded-full border-2 border-kid-slate shadow-sm rotate-[-3deg]">
                    {{ $product->type_label }}
                </span>
            </div>

            {{-- Product Details --}}
            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center border-t-4 md:border-t-0 md:border-l-4 border-kid-slate">

                {{-- Artist Info --}}
                <div class="mb-8">
                    <p class="text-sm font-bold text-kid-red uppercase tracking-wider mb-3">
                        Artwork by {{ $product->artwork->creator_name ?? 'Unknown Artist' }}
                    </p>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-kid-slate font-hand mb-3 leading-tight">
                        {{ $product->type_label }}
                    </h1>
                    <p class="text-kid-slate/60 font-medium">
                        A unique {{ strtolower($product->type_label) }} featuring original artwork created by a talented artist with special needs.
                    </p>
                </div>

                {{-- Price --}}
                <div class="mb-8 p-5 bg-warm-50 rounded-2xl border-2 border-kid-slate/10">
                    <span class="text-sm font-bold text-kid-slate/50 uppercase tracking-wider block mb-1">Price</span>
                    <span class="text-4xl font-extrabold text-kid-slate">${{ number_format($product->price, 2) }}</span>
                </div>

                {{-- Description --}}
                @if($product->description)
                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-kid-slate/50 uppercase tracking-wider mb-3">About This Product</h3>
                        <p class="text-kid-slate/80 leading-relaxed font-medium">{{ $product->description }}</p>
                    </div>
                @endif

                {{-- Add to Cart --}}
                <form action="{{ route('cart.add') }}" method="POST" class="mt-auto">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-3 px-8 py-4 bg-kid-green text-white text-lg font-bold rounded-2xl border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all hover:-translate-y-1 active:translate-y-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <div class="mt-20">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-extrabold text-kid-slate font-hand mt-6">
                    More from <span class="text-kid-red">{{ $product->artwork->creator_name ?? 'this artist' }}</span>
                </h2>
                <p class="text-kid-slate/50 font-medium mt-2">Other products featuring the same artwork</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($relatedProducts as $related)
                    <div class="group bg-white rounded-3xl overflow-hidden border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all duration-300 hover:-translate-y-2 flex flex-col">
                        <a href="{{ route('products.show', $related) }}" class="block relative overflow-hidden">
                            <div class="aspect-square bg-gradient-to-br from-brand-50 to-warm-100 flex items-center justify-center p-6">
                                @if($related->artwork && $related->artwork->image_path)
                                    <img src="{{ asset('storage/' . $related->artwork->image_path) }}"
                                        alt="Artwork by {{ $related->artwork->creator_name }}"
                                        class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-500 drop-shadow-lg">
                                @else
                                    <span class="text-kid-slate/30 font-bold">No Image</span>
                                @endif
                            </div>
                            <span class="absolute top-4 left-4 px-3 py-1 bg-kid-yellow text-kid-slate text-xs font-bold uppercase tracking-wider rounded-full border-2 border-kid-slate shadow-sm">
                                {{ $related->type_label }}
                            </span>
                        </a>
                        <div class="p-5 flex flex-col flex-grow border-t-4 border-kid-slate">
                            <h3 class="text-lg font-bold text-kid-slate mb-1 leading-tight line-clamp-1">
                                <a href="{{ route('products.show', $related) }}" class="hover:text-kid-green transition-colors">
                                    {{ $related->type_label }}
                                </a>
                            </h3>
                            <div class="mt-auto flex items-center justify-between pt-3 border-t-2 border-kid-slate/10">
                                <span class="text-xl font-extrabold text-kid-slate py-4">${{ number_format($related->price, 2) }}</span>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $related->id }}">
                                    <button type="submit"
                                        class="p-2.5 bg-kid-slate text-white rounded-xl hover:bg-kid-green border-2 border-kid-slate hover:-translate-y-0.5 transition-all active:translate-y-0"
                                        title="Add to Cart">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
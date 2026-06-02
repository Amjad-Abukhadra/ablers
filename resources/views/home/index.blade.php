@extends('layouts.app')
@section('title', 'Gallery – Ablers')
@section('content')
<style>
    .scroll-animate { opacity: 0; transform: translateY(50px); transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
    .scroll-animate-delay-1 { transition-delay: 150ms; }
    .scroll-animate-delay-2 { transition-delay: 300ms; }
    .scroll-animate-delay-3 { transition-delay: 450ms; }
    .scroll-animate.is-visible { opacity: 1; transform: translateY(0); }
    
    .scroll-scale { opacity: 0; transform: scale(0.9); transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
    .scroll-scale.is-visible { opacity: 1; transform: scale(1); }

    .scroll-slide-left { opacity: 0; transform: translateX(-80px); transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
    .scroll-slide-left.is-visible { opacity: 1; transform: translateX(0); }

    .scroll-slide-right { opacity: 0; transform: translateX(80px); transition: all 1.2s cubic-bezier(0.16, 1, 0.3, 1); }
    .scroll-slide-right.is-visible { opacity: 1; transform: translateX(0); }

    .typing-cursor::after {
        content: '';
        display: inline-block;
        width: 40px;
        height: 40px;
        background-image: url('/logo/cursorr.png');
        background-size: contain;
        background-repeat: no-repeat;
        background-position: bottom left;
        vertical-align: bottom;
        margin-left: 4px;
        margin-bottom: -10px;
        transform-origin: bottom left;
        animation: writing 0.1s infinite alternate;
    }
    @keyframes writing {
        0% { transform: translateY(0) rotate(0deg); }
        100% { transform: translateY(-4px) rotate(-15deg); }
    }
</style>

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
            <div class="min-h-[240px] sm:min-h-[220px] lg:min-h-[260px] flex flex-col justify-start">
                <h1 id="hero-title" class="text-4xl sm:text-5xl lg:text-7xl font-hand font-bold tracking-tight leading-tight mb-5 text-kid-slate"></h1>
                <p id="hero-desc" class="text-kid-slate/80 text-lg sm:text-xl max-w-2xl mx-auto mb-10 leading-relaxed font-medium"></p>
            </div>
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
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center gap-6">

            {{-- Image --}}
            <div class="relative scroll-slide-left">
                <div class="rounded-3xl border-4 border-kid-slate shadow-drawn overflow-hidden">
                    <img src="{{ asset('about-media/team-photo.jpg') }}"
                        alt="Ablers community members wearing custom artwork t-shirts" class="w-full h-auto object-cover">
                </div>

            </div>

            {{-- Text --}}
            <div class="scroll-slide-right">
                <div
                    class="inline-block relative -bottom-6 -right-4 md:-right-6 bg-kid-yellow text-kid-slate font-bold px-5 py-3 rounded-2xl border-4 border-kid-slate shadow-drawn rotate-3 text-sm">
                    🎨 Art with Purpose
                </div>
                <h2 class="text-4xl font-extrabold text-kid-slate font-hand mb-6 leading-tight mt-8">
                    Empowering Artists,<br>One Design at a Time
                </h2>
                <div class="space-y-4 text-kid-slate/80 font-medium leading-relaxed text-xl">
                    <p>
                        Ablers was born from a simple idea: every person's creativity deserves to be seen, celebrated,
                        and shared with the world. We partner with individuals with special needs and
                        their families to collect original artwork and bring it to life on premium products.
                    </p>
                    <p>
                        From hand-drawn illustrations to bold, colorful paintings — every design tells a unique story.
                        When you wear an Ablers product, you're not just wearing a t-shirt — you're carrying a message
                        of
                        inclusion, talent, and heart.
                    </p>
                    <p>
                        We work closely with <strong>Belladonna</strong> (@belladonna.jor) to source, print, and
                        deliver
                        the highest quality merchandise, ensuring that each artist's vision is honored.
                    </p>
                </div>
                {{-- Floating Badge --}}

            </div>

        </div>
    </section>

    {{-- How It Works --}}
    <section class="bg-gradient-to-b from-warm-50 to-white py-24 border-b border-gray-100 overflow-hidden relative">
        <div class="absolute top-0 right-0 w-64 h-64 bg-kid-green/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-kid-red/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16 scroll-animate">
                <span
                    class="inline-block px-5 py-2 bg-kid-red/10 text-kid-red font-bold text-sm uppercase tracking-widest rounded-full mb-6 border border-kid-red/20 shadow-sm">How
                    It Works</span>
                <h2 class="text-5xl font-extrabold text-kid-slate font-hand mb-4">From Artwork to Your Wardrobe</h2>
                <div class="w-24 h-1.5 bg-kid-yellow mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                {{-- Decorative Line --}}
                <div class="hidden md:block absolute top-[20%] left-[15%] right-[15%] h-0.5 border-t-4 border-dashed border-kid-slate/15 -z-10"></div>
                
                {{-- Step 1 --}}
                <div
                    class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-10 text-center hover:-translate-y-2 hover:rotate-1 transition-all duration-300 group scroll-animate scroll-animate-delay-1">
                    <div
                        class="w-20 h-20 bg-kid-green/20 rounded-full flex items-center justify-center mx-auto mb-8 border-4 border-kid-slate group-hover:scale-110 group-hover:rotate-6 transition-transform">
                        <svg class="w-10 h-10 text-kid-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-kid-slate font-hand mb-4">1. Artists Create</h3>
                    <p class="text-kid-slate/70 font-medium text-base leading-relaxed">
                        Talented individuals with special needs create original artwork — paintings, drawings, and
                        illustrations full of imagination.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div
                    class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-10 text-center hover:-translate-y-2 hover:-rotate-1 transition-all duration-300 group md:mt-8 scroll-animate scroll-animate-delay-2">
                    <div
                        class="w-20 h-20 bg-kid-yellow/20 rounded-full flex items-center justify-center mx-auto mb-8 border-4 border-kid-slate group-hover:scale-110 group-hover:-rotate-6 transition-transform">
                        <svg class="w-10 h-10 text-kid-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-kid-slate font-hand mb-4">2. We Print</h3>
                    <p class="text-kid-slate/70 font-medium text-base leading-relaxed">
                        We carefully select the best artwork and print it on high-quality t-shirts, hoodies, mugs, and
                        phone cases using premium materials.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div
                    class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-10 text-center hover:-translate-y-2 hover:rotate-1 transition-all duration-300 group scroll-animate scroll-animate-delay-3">
                    <div
                        class="w-20 h-20 bg-kid-red/20 rounded-full flex items-center justify-center mx-auto mb-8 border-4 border-kid-slate group-hover:scale-110 group-hover:rotate-6 transition-transform">
                        <svg class="w-10 h-10 text-kid-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-kid-slate font-hand mb-4">3. You Support</h3>
                    <p class="text-kid-slate/70 font-medium text-base leading-relaxed">
                        Every purchase supports the artists and spreads awareness. You get a unique, one-of-a-kind
                        product and the artists get the recognition they deserve.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Product Showcase + Video --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

            {{-- Text --}}
            <div class="scroll-slide-left">
                <div
                    class="inline-block bg-kid-red text-kid-slate font-bold px-5 py-3 rounded-2xl border-4 border-kid-slate shadow-drawn -rotate-3 text-sm">
                    ✨ Premium Quality
                </div>
                <h2 class="text-4xl font-extrabold text-kid-slate font-hand mb-6 leading-tight mt-8">
                    Wearable Art,<br>Handpicked with Love
                </h2>
                <div class="space-y-4 text-kid-slate/80 font-medium leading-relaxed text-xl">
                    <p>
                        Every Ablers product is printed on premium-quality clothing sourced and manufactured by
                        <strong>Belladonna</strong>. We ensure that the artwork is faithfully reproduced with vibrant
                        colors and lasting print quality.
                    </p>
                    <p>
                        Our collection includes t-shirts, hoodies, mugs, and phone cases
                    <p>— each featuring a unique
                        design</p> created by a talented artist with special needs. No two designs are alike.
                    </p>
                </div>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}"
                        class="px-8 py-3 bg-kid-green text-white font-bold rounded-2xl border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover hover:-translate-y-1 transition-all">
                        Shop Now
                    </a>
                    <a href="{{ route('submit.create') }}"
                        class="px-8 py-3 bg-white text-kid-slate font-bold rounded-2xl border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover hover:-translate-y-1 transition-all">
                        Submit Artwork
                    </a>
                </div>
            </div>

            {{-- Product Image --}}
            <div class="relative scroll-slide-right">
                <div class="rounded-3xl border-4 border-kid-slate shadow-drawn overflow-hidden">
                    <img src="{{ asset('about-media/product-closeup.jpg') }}"
                        alt="Close-up of an Ablers t-shirt with original artwork print" class="w-full h-auto object-cover">
                </div>

            </div>
        </div>
    </section>

    {{-- Stats Strip --}}
    <div class="bg-white border-b border-gray-100 py-6 scroll-scale">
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
        <div class="flex items-end justify-between mb-10 scroll-animate">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="text-gray-500 mt-1">Check out some of our most loved items.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-brand-600 font-semibold hover:text-brand-700">View All</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
                <div class="group bg-white rounded-3xl overflow-hidden shadow-drawn hover:shadow-drawn-hover border-4 border-kid-slate transition-all duration-300 hover:-translate-y-1 flex flex-col relative scroll-animate">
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
        <div class="flex items-end justify-between mb-10 scroll-animate">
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
                        class="group bg-white rounded-3xl overflow-hidden shadow-drawn hover:shadow-drawn-hover border-4 border-kid-slate transition-all duration-300 hover:-translate-y-1 scroll-animate">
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
        class="bg-white text-black mx-4 sm:mx-8 lg:mx-auto lg:max-w-7xl rounded-[3rem] mb-20 px-8 py-20 text-center relative overflow-hidden border-4 border-kid-slate shadow-drawn scroll-scale">
        <div class="absolute inset-0 opacity-20 pointer-events-none">
             <div class="absolute -top-20 -right-20 w-80 h-80 bg-kid-yellow rounded-full blur-3xl"></div>
             <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-kid-red rounded-full blur-3xl"></div>
        </div>
        <div class="relative z-10">
            <span class="inline-block px-4 py-1.5 bg-black/5 text-black font-bold text-xs uppercase tracking-wider rounded-full mb-6 border border-black/10">Join The Community</span>
            <h2 class="text-4xl sm:text-6xl font-hand font-extrabold mb-6 text-black drop-shadow-sm">Know an artist?</h2>
            <p class="text-black mb-10 max-w-lg mx-auto font-medium text-lg lg:text-xl leading-relaxed">Help us showcase their work and give them the recognition they
                deserve. Every submission is a step towards empowering someone.</p>
            <a href="{{ route('submit.create') }}"
                class="inline-block px-10 py-4 bg-kid-yellow text-black text-lg font-extrabold rounded-2xl border-4 border-kid-slate shadow-[6px_6px_0px_0px_rgba(15,23,42,1)] hover:shadow-[2px_2px_0px_0px_rgba(15,23,42,1)] hover:translate-x-1 hover:translate-y-1 transition-all">
                Submit Their Artwork
            </a>
        </div>
    </section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const observerOptions = { root: null, rootMargin: '0px', threshold: 0.25 };
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const animatedElements = document.querySelectorAll('.scroll-animate, .scroll-scale, .scroll-slide-left, .scroll-slide-right');
        animatedElements.forEach(el => observer.observe(el));

        // Hero Typewriter
        const heroTitle = document.getElementById('hero-title');
        const heroDesc = document.getElementById('hero-desc');
        
        if (heroTitle && heroDesc) {
            const lines = [
                { el: heroTitle, text: 'Every piece tells<br><span class="text-kid-red">a unique story.</span>', speed: 60 },
                { el: heroDesc, text: 'Browse and shop artwork created by individuals with special needs. Each purchase directly supports an artist and their family.', speed: 30 }
            ];
            
            function typeLine(index) {
                if (index >= lines.length) return;
                
                const item = lines[index];
                let charIndex = 0;
                let isTag = false;
                let currentText = '';
                
                item.el.classList.add('typing-cursor');
                
                function typeNextChar() {
                    if (charIndex < item.text.length) {
                        const char = item.text.charAt(charIndex);
                        if (char === '<') isTag = true;
                        currentText += char;
                        if (char === '>') isTag = false;
                        
                        if (isTag) {
                            charIndex++;
                            typeNextChar();
                        } else {
                            item.el.innerHTML = currentText;
                            charIndex++;
                            setTimeout(typeNextChar, item.speed);
                        }
                    } else {
                        item.el.classList.remove('typing-cursor');
                        setTimeout(() => typeLine(index + 1), 400);
                    }
                }
                typeNextChar();
            }
            
            setTimeout(() => typeLine(0), 300);
        }
    });
</script>
@endsection
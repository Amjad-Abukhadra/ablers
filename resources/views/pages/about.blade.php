@extends('layouts.app')
@section('title', 'About Us – Ablers')

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-brand-950 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-kid-green/20 via-transparent to-kid-yellow/20"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 relative z-10">
            <div class="text-center">
                <p class="text-kid-yellow font-bold text-sm uppercase tracking-[0.2em] mb-4">Our Story</p>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white font-hand mb-6 leading-tight">
                    Art That Speaks From<br>
                    <span class="text-kid-green">Special Hearts</span>
                </h1>
                <p class="text-brand-300 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed">
                    Ablers transforms original artwork created by people with special needs into quality products
                    you can wear and use — turning creativity into connection.
                </p>
            </div>
        </div>
    </section>

    {{-- Mission Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center gap-6">

            {{-- Image --}}
            <div class="relative">
                <div class="rounded-3xl border-4 border-kid-slate shadow-drawn overflow-hidden">
                    <img src="{{ asset('about-media/team-photo.jpg') }}"
                        alt="Ablers community members wearing custom artwork t-shirts" class="w-full h-auto object-cover">
                </div>

            </div>

            {{-- Text --}}
            <div>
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
    <section class="bg-warm-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span
                    class="inline-block px-4 py-1.5 bg-kid-red/10 text-kid-red font-bold text-xs uppercase tracking-wider rounded-full mb-4">How
                    It Works</span>
                <h2 class="text-4xl font-extrabold text-kid-slate font-hand mb-10">From Artwork to Your Wardrobe</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Step 1 --}}
                <div
                    class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-8 text-center hover:-translate-y-1 transition-transform">
                    <div
                        class="w-16 h-16 bg-kid-green/15 rounded-2xl flex items-center justify-center mx-auto mb-6 border-2 border-kid-slate">
                        <svg class="w-8 h-8 text-kid-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-kid-slate font-hand mb-3">1. Artists Create</h3>
                    <p class="text-kid-slate/70 font-medium text-sm">
                        Talented individuals with special needs create original artwork — paintings, drawings, and
                        illustrations full of imagination.
                    </p>
                </div>

                {{-- Step 2 --}}
                <div
                    class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-8 text-center hover:-translate-y-1 transition-transform">
                    <div
                        class="w-16 h-16 bg-kid-yellow/15 rounded-2xl flex items-center justify-center mx-auto mb-6 border-2 border-kid-slate">
                        <svg class="w-8 h-8 text-kid-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-kid-slate font-hand mb-3">2. We Print</h3>
                    <p class="text-kid-slate/70 font-medium text-sm">
                        We carefully select the best artwork and print it on high-quality t-shirts, hoodies, mugs, and
                        phone cases using premium materials.
                    </p>
                </div>

                {{-- Step 3 --}}
                <div
                    class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-8 text-center hover:-translate-y-1 transition-transform">
                    <div
                        class="w-16 h-16 bg-kid-red/15 rounded-2xl flex items-center justify-center mx-auto mb-6 border-2 border-kid-slate">
                        <svg class="w-8 h-8 text-kid-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-kid-slate font-hand mb-3">3. You Support</h3>
                    <p class="text-kid-slate/70 font-medium text-sm">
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
            <div>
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
            <div class="relative">
                <div class="rounded-3xl border-4 border-kid-slate shadow-drawn overflow-hidden">
                    <img src="{{ asset('about-media/product-closeup.jpg') }}"
                        alt="Close-up of an Ablers t-shirt with original artwork print" class="w-full h-auto object-cover">
                </div>

            </div>
        </div>
    </section>

    {{-- Videos Section --}}
    <section class="bg-brand-950 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span
                    class="inline-block px-4 py-1.5 bg-kid-green/20 text-kid-green font-bold text-xs uppercase tracking-wider rounded-full mb-4">Behind
                    the Scenes</span>
                <h2 class="text-4xl font-extrabold text-white font-hand mb-3">See Us in Action</h2>
                <p class="text-brand-400 font-medium max-w-xl mx-auto">
                    Watch how we bring artwork to life and connect with our community.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="rounded-3xl border-4 border-kid-slate overflow-hidden shadow-drawn bg-black">
                    <video controls class="w-full aspect-[9/16] object-cover" preload="metadata">
                        <source src="{{ asset('about-media/video-1.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="rounded-3xl border-4 border-kid-slate overflow-hidden shadow-drawn bg-black">
                    <video controls class="w-full aspect-[9/16] object-cover" preload="metadata">
                        <source src="{{ asset('about-media/video-2.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="rounded-3xl border-4 border-kid-slate overflow-hidden shadow-drawn bg-black">
                    <video controls class="w-full aspect-[9/16] object-cover" preload="metadata">
                        <source src="{{ asset('about-media/video-3.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </section>

    {{-- Instagram / CTA Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div
            class="bg-gradient-to-br from-kid-green/5 via-white to-kid-yellow/5 rounded-3xl border-4 border-kid-slate shadow-drawn p-10 md:p-16 text-center relative overflow-hidden p-3">

            {{-- Decorative blobs --}}
            <div class="absolute top-0 right-0 w-40 h-40 bg-kid-yellow/10 rounded-bl-full -z-10"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-kid-red/5 rounded-tr-full -z-10"></div>

            <div
                class="w-20 h-20 bg-gradient-to-br from-kid-red to-kid-yellow rounded-2xl flex items-center justify-center mx-auto mb-6 border-4 border-kid-slate shadow-drawn">
                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                </svg>
            </div>

            <h2 class="text-4xl font-extrabold text-kid-slate font-hand mb-4">Follow Our Journey</h2>
            <p class="text-kid-slate/70 font-medium max-w-lg mx-auto mb-8 leading-relaxed">
                Stay connected with the Ablers community on Instagram. See new artwork, behind-the-scenes moments,
                and be the first to know about upcoming events and products.
            </p>
            <a href="https://www.instagram.com/the.ablers/" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-3 px-8 py-4 bg-kid-slate text-white font-bold rounded-2xl border-4 border-kid-slate shadow-drawn hover:bg-kid-green hover:-translate-y-1 transition-all text-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z" />
                    <circle cx="12" cy="12" r="3.15" />
                    <circle cx="18.406" cy="5.594" r="1.44" />
                </svg>
                @the.ablers
            </a>
        </div>
    </section>

@endsection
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
    <section class="py-20 bg-warm-50 relative overflow-hidden border-y-4 border-kid-slate">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-kid-yellow/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-kid-red/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-kid-slate font-hand mb-4">Why We Exist</h2>
                <div class="w-24 h-1.5 bg-kid-green mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                {{-- Mission Card --}}
                <div class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-10 lg:p-12 hover:-translate-y-2 hover:rotate-1 transition-all duration-300 group">
                    <div class="w-20 h-20 bg-kid-red/10 rounded-2xl flex items-center justify-center mb-8 border-4 border-kid-slate group-hover:scale-110 group-hover:-rotate-3 transition-transform shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]">
                        <svg class="w-10 h-10 text-kid-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-kid-slate font-hand mb-4">Our Mission</h3>
                    <p class="text-kid-slate/80 font-medium text-lg leading-relaxed">
                        To provide a dedicated platform where the remarkable talents of individuals with special needs are recognized, celebrated, and transformed into tangible support. We believe that art knows no boundaries and every creative mind deserves a spotlight.
                    </p>
                </div>

                {{-- Vision Card --}}
                <div class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-10 lg:p-12 hover:-translate-y-2 hover:-rotate-1 transition-all duration-300 group md:mt-10">
                    <div class="w-20 h-20 bg-kid-yellow/10 rounded-2xl flex items-center justify-center mb-8 border-4 border-kid-slate group-hover:scale-110 group-hover:rotate-3 transition-transform shadow-[4px_4px_0px_0px_rgba(15,23,42,1)]">
                        <svg class="w-10 h-10 text-kid-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-kid-slate font-hand mb-4">Our Vision</h3>
                    <p class="text-kid-slate/80 font-medium text-lg leading-relaxed">
                        A world where inclusion is not just a buzzword, but a lived reality. We envision a society that universally embraces neurodiversity and proudly wears the incredible artwork created by artists from all walks of life.
                    </p>
                </div>
            </div>
            
            {{-- Core Values --}}
            <div class="mt-24 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-white rounded-3xl border-2 border-kid-slate/20 hover:border-kid-green hover:shadow-drawn transition-all duration-300">
                    <div class="w-14 h-14 bg-kid-green/10 rounded-xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-kid-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" /></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-kid-slate font-hand mb-2">Empowerment</h4>
                    <p class="text-kid-slate/70 font-medium text-sm leading-relaxed">Giving artists the confidence and platform they deserve.</p>
                </div>
                <div class="text-center p-8 bg-white rounded-3xl border-2 border-kid-slate/20 hover:border-kid-yellow hover:shadow-drawn transition-all duration-300 md:-translate-y-4">
                    <div class="w-14 h-14 bg-kid-yellow/10 rounded-xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-kid-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-kid-slate font-hand mb-2">Inclusion</h4>
                    <p class="text-kid-slate/70 font-medium text-sm leading-relaxed">Building a community where everyone belongs.</p>
                </div>
                <div class="text-center p-8 bg-white rounded-3xl border-2 border-kid-slate/20 hover:border-kid-red hover:shadow-drawn transition-all duration-300">
                    <div class="w-14 h-14 bg-kid-red/10 rounded-xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-kid-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    </div>
                    <h4 class="text-2xl font-bold text-kid-slate font-hand mb-2">Creativity</h4>
                    <p class="text-kid-slate/70 font-medium text-sm leading-relaxed">Celebrating the unique and beautiful ways we express ourselves.</p>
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
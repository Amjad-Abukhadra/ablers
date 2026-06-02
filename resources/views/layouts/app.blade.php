<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Ablers – Celebrate artwork created by people with special needs. Shop unique T-shirts, hoodies, and more.">
    <title>@yield('title', 'Ablers – Art with Purpose')</title>
    <link rel="apple-touch-icon" href="{{ asset('logo/logo0.jpeg') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('logo/fav.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo/fav.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Patrick+Hand&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('cursor.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .nav-link {
            position: relative;
            padding-bottom: 4px;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 2px;
            background-color: #0f172a; /* brand-900 */
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        .nav-link:hover::after, .nav-link.active::after {
            transform: scaleX(1);
        }
        .nav-link.active {
            color: #0f172a;
            font-weight: 700;
        }
        
        .mobile-link {
            transition: all 0.3s ease;
        }
        .mobile-link:hover {
            background-color: #f1f5f9; /* brand-100 */
            transform: translateX(4px);
            color: #0f172a;
        }
        .mobile-link.active {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
            border-left: 4px solid #0f172a;
        }
    </style>
</head>

<body class="bg-warm-50 text-gray-800 font-sans antialiased" x-data>

    {{-- Navigation --}}
    <nav class="bg-white/80 backdrop-blur-md border-b border-brand-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <img src="{{ asset('logo/logo00.png') }}" alt="Ablers Logo" class="h-16 w-auto">
                    <span class="text-3xl text-brand-900 leading-none pt-1"
                        style="font-family: 'Patrick Hand', cursive;">Ablers</span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('products.index') }}"
                        class="nav-link text-gray-600 hover:text-brand-900 font-medium transition-colors {{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
                    <a href="{{ route('events.index') }}"
                        class="nav-link text-gray-600 hover:text-brand-900 font-medium transition-colors {{ request()->routeIs('events.*') ? 'active' : '' }}">Events</a>
                    <a href="{{ route('submit.create') }}"
                        class="nav-link text-gray-600 hover:text-brand-900 font-medium transition-colors {{ request()->routeIs('submit.*') ? 'active' : '' }}">Submit Artwork</a>
                    <a href="{{ route('about') }}"
                        class="nav-link text-gray-600 hover:text-brand-900 font-medium transition-colors {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('contact') }}"
                        class="nav-link text-gray-600 hover:text-brand-900 font-medium transition-colors {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                </div>

                {{-- Cart & Actions --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('cart.index') }}"
                        class="relative flex items-center gap-1.5 px-4 py-2 bg-brand-50 hover:bg-brand-100 text-brand-700 rounded-xl font-medium text-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Cart
                        @php $cartCount = array_sum(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span
                                class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-brand-600 text-white text-xs rounded-full flex items-center justify-center font-bold">{{ $cartCount }}</span>
                        @endif
                    </a>

                    {{-- Mobile menu toggle --}}
                    <button class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" x-data="{}"
                        @click="$dispatch('toggle-menu')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-data="{ open: false }" @toggle-menu.window="open = !open" x-show="open"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-white border-t border-gray-100 px-4 py-3 space-y-2">
            <a href="{{ route('products.index') }}" 
                class="mobile-link block px-4 py-2 rounded-xl text-gray-700 font-medium {{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
            <a href="{{ route('events.index') }}" 
                class="mobile-link block px-4 py-2 rounded-xl text-gray-700 font-medium {{ request()->routeIs('events.*') ? 'active' : '' }}">Events</a>
            <a href="{{ route('submit.create') }}" 
                class="mobile-link block px-4 py-2 rounded-xl text-gray-700 font-medium {{ request()->routeIs('submit.*') ? 'active' : '' }}">Submit Artwork</a>
            <a href="{{ route('about') }}" 
                class="mobile-link block px-4 py-2 rounded-xl text-gray-700 font-medium {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            <a href="{{ route('contact') }}" 
                class="mobile-link block px-4 py-2 rounded-xl text-gray-700 font-medium {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            class="fixed top-20 right-4 z-50 bg-accent-500 text-white px-6 py-3 rounded-2xl shadow-lg flex items-center gap-3 text-sm font-medium"
            x-transition>
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-brand-950 text-brand-200 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-10">

                {{-- Brand --}}
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <img src="{{ asset('logo/logo0.jpeg') }}" alt="Ablers Logo"
                            class="h-10 w-auto object-contain rounded-lg">
                        <span class="text-2xl text-white leading-none"
                            style="font-family: 'Patrick Hand', cursive;">Ablers</span>
                    </div>
                    <p class="text-brand-400 text-sm leading-relaxed">
                        Celebrating art created by people with special needs. Every purchase supports an artist and
                        helps showcase their incredible talent.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('home') }}"
                                class="text-brand-400 hover:text-white text-sm transition-colors">Home</a></li>
                        <li><a href="{{ route('products.index') }}"
                                class="text-brand-400 hover:text-white text-sm transition-colors">Products</a></li>
                        <li><a href="{{ route('events.index') }}"
                                class="text-brand-400 hover:text-white text-sm transition-colors">Events</a></li>
                        <li><a href="{{ route('about') }}"
                                class="text-brand-400 hover:text-white text-sm transition-colors">About</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="text-brand-400 hover:text-white text-sm transition-colors">Contact</a></li>
                        <li><a href="{{ route('submit.create') }}"
                                class="text-brand-400 hover:text-white text-sm transition-colors">Submit Artwork</a>
                        </li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Contact Us</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-brand-500 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:+962791234567"
                                class="text-brand-400 hover:text-white text-sm transition-colors">+962 79 123 4567</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-brand-500 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:info@ablers.com"
                                class="text-brand-400 hover:text-white text-sm transition-colors">info@ablers.com</a>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-brand-500 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-brand-400 text-sm">Amman, Jordan</span>
                        </li>
                    </ul>
                </div>

                {{-- Socials --}}
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Follow Us</h4>
                    <div class="flex items-center gap-3">
                        {{-- Instagram --}}
                        <a href="#"
                            class="w-10 h-10 bg-brand-900 hover:bg-brand-700 rounded-xl flex items-center justify-center text-brand-400 hover:text-white transition-all"
                            aria-label="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </a>
                        {{-- Facebook --}}
                        <a href="#"
                            class="w-10 h-10 bg-brand-900 hover:bg-brand-700 rounded-xl flex items-center justify-center text-brand-400 hover:text-white transition-all"
                            aria-label="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        {{-- Twitter / X --}}
                        <a href="#"
                            class="w-10 h-10 bg-brand-900 hover:bg-brand-700 rounded-xl flex items-center justify-center text-brand-400 hover:text-white transition-all"
                            aria-label="Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                            </svg>
                        </a>
                        {{-- TikTok --}}
                        <a href="#"
                            class="w-10 h-10 bg-brand-900 hover:bg-brand-700 rounded-xl flex items-center justify-center text-brand-400 hover:text-white transition-all"
                            aria-label="TikTok">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
                            </svg>
                        </a>
                    </div>
                    <p class="text-brand-500 text-xs mt-5 leading-relaxed">
                        Stay connected and be the first to see new artwork and products.
                    </p>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="border-t border-brand-900 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
                <p class="text-brand-600 text-xs">© {{ date('Y') }} Ablers. All rights reserved.</p>
                <a href="{{ route('admin.login') }}"
                    class="text-brand-700 hover:text-brand-400 text-xs transition-colors">Admin</a>
            </div>
        </div>
    </footer>

</body>

</html>
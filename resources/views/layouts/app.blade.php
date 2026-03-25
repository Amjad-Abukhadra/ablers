<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Ablers – Celebrate artwork created by people with special needs. Shop unique T-shirts, hoodies, and more.">
    <title>@yield('title', 'Ablers – Art with Purpose')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Patrick+Hand&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-warm-50 text-gray-800 font-sans antialiased" x-data>

    {{-- Navigation --}}
    <nav class="bg-white/80 backdrop-blur-md border-b border-brand-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    @if(file_exists(public_path('images/logo.png')) || file_exists(public_path('images/logo.jpg')))
                        <img src="{{ file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : asset('images/logo.jpg') }}"
                            alt="Ablers Logo" class="h-10 w-auto object-contain">
                    @else
                        <div
                            class="w-9 h-9 rounded-xl bg-accent-500 flex items-center justify-center shadow-md group-hover:shadow-brand-300 transition-shadow">
                            <span class="text-white font-bold text-sm"
                                style="font-family: 'Patrick Hand', cursive;">A</span>
                        </div>
                    @endif
                    <span class="text-3xl text-brand-900 leading-none pt-1"
                        style="font-family: 'Patrick Hand', cursive;">Ablers</span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-600 hover:text-brand-600 font-medium transition-colors">Gallery</a>
                    <a href="{{ route('submit.create') }}"
                        class="text-gray-600 hover:text-brand-600 font-medium transition-colors">Submit Artwork</a>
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
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-brand-600 font-medium">Gallery</a>
            <a href="{{ route('submit.create') }}"
                class="block py-2 text-gray-700 hover:text-brand-600 font-medium">Submit Artwork</a>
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
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-2 flex-col md:flex-row">
                    @if(file_exists(public_path('images/logo.png')) || file_exists(public_path('images/logo.jpg')))
                        <img src="{{ file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : asset('images/logo.jpg') }}"
                            alt="Ablers Logo" class="h-12 w-auto object-contain filter brightness-0 invert">
                    @else
                        <div class="w-8 h-8 rounded-xl bg-accent-500 flex items-center justify-center">
                            <span class="text-white font-bold text-xs"
                                style="font-family: 'Patrick Hand', cursive;">A</span>
                        </div>
                    @endif
                    <span class="text-3xl text-white leading-none pt-1"
                        style="font-family: 'Patrick Hand', cursive;">Ablers</span>
                </div>
                <p class="text-brand-400 text-sm text-center">Celebrating art created by people with special needs.
                    Every purchase supports an artist.</p>
                <a href="{{ route('admin.login') }}"
                    class="text-brand-600 hover:text-brand-400 text-xs transition-colors">Admin</a>
            </div>
            <div class="border-t border-brand-900 mt-8 pt-6 text-center text-brand-600 text-xs">
                © {{ date('Y') }} Ablers. All rights reserved.
            </div>
        </div>
    </footer>

</body>

</html>
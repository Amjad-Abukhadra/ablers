@extends('layouts.app')
@section('title', 'Events – Ablers')

@section('content')
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="text-center mb-14">
            <h1 class="text-5xl md:text-6xl font-extrabold text-kid-slate font-hand mb-4">
                Upcoming <span class="text-kid-yellow">Events</span>
            </h1>
            <p class="text-lg text-kid-slate/70 max-w-2xl mx-auto font-medium">
                Join us at our next gathering! Meet the artists, see their work, and be part of the Ablers community.
            </p>
        </div>

        @if($events->isEmpty())
            <div class="text-center py-24 bg-white rounded-3xl border-4 border-kid-slate shadow-drawn">
                <div class="w-20 h-20 bg-kid-yellow/20 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-kid-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-kid-slate font-hand">No events scheduled right now</h3>
                <p class="mt-2 text-kid-slate/60 font-medium">Check back later for exciting upcoming events.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($events as $event)
                    <div
                        class="group bg-white rounded-3xl overflow-hidden border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all duration-300 hover:-translate-y-1 flex flex-col">

                        {{-- Event Image --}}
                        @if($event->image)
                            <div class="relative overflow-hidden">
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->name }}"
                                    class="w-full h-56 object-contain group-hover:scale-105 transition-transform duration-500">
                                {{-- Date Badge --}}
                                <div
                                    class="absolute top-4 right-4 bg-kid-red text-white font-bold px-4 py-2 rounded-xl border-2 border-kid-slate shadow-sm rotate-3 text-center leading-tight">
                                    <span class="block text-xs uppercase">{{ \Carbon\Carbon::parse($event->date)->format('M') }}</span>
                                    <span class="block text-xl">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</span>
                                </div>
                            </div>
                        @else
                            <div
                                class="relative w-full h-56 bg-gradient-to-br from-kid-yellow/20 to-kid-red/10 flex items-center justify-center">
                                <svg class="w-16 h-16 text-kid-slate/15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{-- Date Badge --}}
                                <div
                                    class="absolute top-4 right-4 bg-kid-red text-white font-bold px-4 py-2 rounded-xl border-2 border-kid-slate shadow-sm rotate-3 text-center leading-tight">
                                    <span class="block text-xs uppercase">{{ \Carbon\Carbon::parse($event->date)->format('M') }}</span>
                                    <span class="block text-xl">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Event Info --}}
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-2xl font-bold text-kid-slate font-hand mb-4 leading-tight">{{ $event->name }}</h3>

                            <div class="space-y-3 mt-auto">
                                {{-- Place --}}
                                <div class="flex items-center text-kid-slate/80 font-medium">
                                    <svg class="w-5 h-5 mr-3 text-kid-green shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $event->place }}
                                </div>
                                {{-- Date --}}
                                <div class="flex items-center text-kid-slate/80 font-medium">
                                    <svg class="w-5 h-5 mr-3 text-kid-yellow shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ \Carbon\Carbon::parse($event->date)->format('F j, Y') }}
                                </div>
                                {{-- Time --}}
                                <div class="flex items-center text-kid-slate/80 font-medium">
                                    <svg class="w-5 h-5 mr-3 text-kid-red shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-14">
                {{ $events->links() }}
            </div>
        @endif
    </div>
@endsection
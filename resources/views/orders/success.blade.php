@extends('layouts.app')
@section('title', 'Order Placed – Ablers')
@section('content')

    <div class="max-w-lg mx-auto px-4 sm:px-6 py-24 text-center">
        <div
            class="w-20 h-20 bg-gradient-to-br from-accent-400 to-accent-600 rounded-full flex items-center justify-center mx-auto mb-7 shadow-lg shadow-green-200">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Order Placed!</h1>
        <p class="text-gray-500 text-lg leading-relaxed mb-10">
            Thank you for your purchase! We'll process your order and get it shipped soon. Every purchase supports an
            artist.
        </p>
        <a href="{{ route('home') }}"
            class="inline-block px-8 py-3.5 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold rounded-2xl transition-all shadow-lg shadow-brand-200">
            Continue Shopping
        </a>
    </div>

@endsection
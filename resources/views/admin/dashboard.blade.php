@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('content')

    <div class="space-y-6">

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $statCards = [
                    ['label' => 'Pending Artworks', 'value' => $stats['pending_artworks'], 'color' => 'text-warm-500', 'bg' => 'bg-warm-100', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Approved Artworks', 'value' => $stats['approved_artworks'], 'color' => 'text-accent-600', 'bg' => 'bg-green-100', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
                    ['label' => 'Total Orders', 'value' => $stats['total_orders'], 'color' => 'text-brand-600', 'bg' => 'bg-brand-100', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['label' => 'Pending Orders', 'value' => $stats['pending_orders'], 'color' => 'text-purple-600', 'bg' => 'bg-purple-100', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ];
            @endphp
            @foreach($statCards as $card)
                <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4">
                    <div class="w-11 h-11 {{ $card['bg'] }} rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 {{ $card['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $card['icon'] }}" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $card['value'] }}</p>
                        <p class="text-xs text-gray-500 leading-tight">{{ $card['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Recent Artworks --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Recent Artworks</h3>
                    <a href="{{ route('admin.artworks.index') }}" class="text-brand-600 hover:underline text-sm">View
                        all</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($recentArtworks as $artwork)
                                <div class="flex items-center gap-3 px-6 py-3">
                                    <div class="w-10 h-10 rounded-xl bg-brand-100 overflow-hidden shrink-0">
                                        @if(file_exists(storage_path('app/public/' . $artwork->image_path)))
                                            <img src="{{ asset('storage/' . $artwork->image_path) }}" alt=""
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-brand-200 to-brand-300"></div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $artwork->creator_name }}</p>
                                        <p class="text-xs text-gray-500">by {{ $artwork->submitter_name }}</p>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $artwork->status === 'approved' ? 'bg-green-100 text-green-700'
                        : ($artwork->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-warm-100 text-warm-500') }}">
                                        {{ ucfirst($artwork->status) }}
                                    </span>
                                </div>
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-gray-400">No artworks yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Recent Orders</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-brand-600 hover:underline text-sm">View all</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($recentOrders as $order)
                                <div class="flex items-center gap-3 px-6 py-3">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->phone }}</p>
                                    </div>
                                    <p class="font-semibold text-brand-700 text-sm">${{ number_format($order->total, 2) }}</p>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-700'
                        : ($order->status === 'cancelled' ? 'bg-red-100 text-red-700'
                            : ($order->status === 'processing' ? 'bg-blue-100 text-blue-700' : 'bg-warm-100 text-warm-500')) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-gray-400">No orders yet.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

@endsection
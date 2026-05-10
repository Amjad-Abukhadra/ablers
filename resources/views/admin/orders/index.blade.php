@extends('layouts.admin')
@section('title', 'Orders')
@section('page_title', 'Order Management')
@section('content')

<div class="space-y-6">

    {{-- Filter Bar --}}
    <div class="flex flex-wrap items-center gap-2 pb-4">
        @php $activeStatus = request('status'); @endphp

        <a href="{{ route('admin.orders.index') }}" 
           class="px-4 py-2 text-sm font-semibold rounded-xl transition-all border {{ !$activeStatus ? 'bg-brand-600 text-white border-brand-600 shadow-md' : 'bg-white text-gray-600 border-gray-100 hover:bg-gray-50' }}">
            All Orders
        </a>

        @foreach(['pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
            <a href="{{ route('admin.orders.index', ['status' => $value]) }}" 
               class="px-4 py-2 text-sm font-semibold rounded-xl transition-all border {{ $activeStatus === $value ? 'bg-brand-600 text-white border-brand-600 shadow-md' : 'bg-white text-gray-600 border-gray-100 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 text-center py-16">
            <p class="text-gray-400 text-sm">No orders placed yet.</p>
        </div>
    @else
        @foreach($orders as $order)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                {{-- Order Header --}}
                <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 bg-gray-50 border-b border-gray-100">
                    <div class="flex items-center gap-4">
                        <span class="font-mono text-sm font-bold text-gray-700">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ $order->status === 'completed'  ? 'bg-green-100 text-green-700'
                             : ($order->status === 'cancelled'  ? 'bg-red-100 text-red-700'
                             : ($order->status === 'processing' ? 'bg-blue-100 text-blue-700'
                             : 'bg-yellow-100 text-yellow-700')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y') }}</span>
                    </div>

                    <div class="flex items-center gap-6">
                        <span class="text-sm font-bold text-brand-700">${{ number_format($order->total, 2) }}</span>

                        {{-- Status updater --}}
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs text-gray-700 focus:border-brand-400 outline-none bg-white">
                                <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </div>
                </div>

                {{-- Customer Info + Items --}}
                <div class="px-5 py-4 grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- Customer Details --}}
                    <div class="space-y-1">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Customer</p>
                        <p class="font-semibold text-gray-900 text-sm">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-500 flex items-center gap-1">
                            {{ $order->phone }}
                        </p>
                        <p class="text-xs text-gray-500 flex items-start gap-1">
                            {{ $order->address }}
                        </p>
                    </div>

                    {{-- Order Items --}}
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Items ({{ $order->items->count() }})</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr class="text-gray-400 border-b border-gray-100">
                                        <th class="text-left pb-2 font-semibold">Product</th>
                                        <th class="text-left pb-2 font-semibold">Type</th>
                                        <th class="text-center pb-2 font-semibold">Qty</th>
                                        <th class="text-right pb-2 font-semibold">Unit Price</th>
                                        <th class="text-right pb-2 font-semibold">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td class="py-2 pr-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-7 h-7 rounded-lg overflow-hidden bg-brand-100 shrink-0">
                                                        @if($item->product && $item->product->artwork && file_exists(storage_path('app/public/' . $item->product->artwork->image_path)))
                                                            <img src="{{ asset('storage/' . $item->product->artwork->image_path) }}" class="w-full h-full object-cover">
                                                        @else
                                                            <div class="w-full h-full bg-gradient-to-br from-brand-200 to-brand-300"></div>
                                                        @endif
                                                    </div>
                                                    <span class="font-medium text-gray-800 truncate max-w-28">{{ $item->product->artwork->creator_name ?? '–' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-2 pr-3">
                                                <span class="px-2 py-0.5 bg-brand-50 text-brand-700 rounded text-xs font-medium">
                                                    {{ $item->product->type_label ?? $item->product->type ?? '–' }}
                                                </span>
                                            </td>
                                            <td class="py-2 text-center text-gray-600">{{ $item->quantity }}</td>
                                            <td class="py-2 text-right text-gray-600">${{ number_format($item->unit_price, 2) }}</td>
                                            <td class="py-2 text-right font-semibold text-gray-900">${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="mt-2">{{ $orders->links() }}</div>
    @endif

</div>

@endsection
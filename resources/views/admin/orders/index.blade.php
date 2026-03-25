@extends('layouts.admin')
@section('title', 'Orders')
@section('page_title', 'Order Management')
@section('content')

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($orders->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-400 text-sm">No orders placed yet.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">#</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Customer</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Phone</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Items</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Total</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Status</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Date</th>
                            <th class="text-right px-6 py-3.5 font-semibold text-gray-600">Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($orders as $order)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-gray-500 font-mono">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-gray-400 truncate max-w-32" title="{{ $order->address }}">
                                            {{ $order->address }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">{{ $order->phone }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $order->items->count() }} item(s)</td>
                                    <td class="px-6 py-4 font-semibold text-brand-700">${{ number_format($order->total, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-700'
                            : ($order->status === 'cancelled' ? 'bg-red-100 text-red-700'
                                : ($order->status === 'processing' ? 'bg-blue-100 text-blue-700' : 'bg-warm-100 text-warm-500')) }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <form method="POST" action="{{ route('admin.orders.update', $order) }}"
                                            class="flex justify-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs text-gray-700 focus:border-brand-400 outline-none">
                                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending
                                                </option>
                                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>
                                                    Processing</option>
                                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed
                                                </option>
                                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled
                                                </option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

@endsection
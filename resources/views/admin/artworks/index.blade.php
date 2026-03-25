@extends('layouts.admin')
@section('title', 'Artworks')
@section('page_title', 'Artwork Management')
@section('content')

    {{-- Filter Tabs --}}
    <div class="flex gap-2 mb-6">
        @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('admin.artworks.index', ['status' => $key]) }}"
                class="px-4 py-2 rounded-xl text-sm font-medium transition-colors
                      {{ $status === $key ? 'bg-brand-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        @if($artworks->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-400 text-sm">No artworks found for this filter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Artwork</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Artist</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Submitter</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Status</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Products</th>
                            <th class="text-left px-6 py-3.5 font-semibold text-gray-600">Date</th>
                            <th class="text-right px-6 py-3.5 font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($artworks as $artwork)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-brand-100">
                                            @if(file_exists(storage_path('app/public/' . $artwork->image_path)))
                                                <img src="{{ asset('storage/' . $artwork->image_path) }}" alt=""
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-br from-brand-200 to-brand-300"></div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $artwork->creator_name }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $artwork->submitter_name }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $artwork->status === 'approved' ? 'bg-green-100 text-green-700'
                            : ($artwork->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-warm-100 text-warm-500') }}">
                                            {{ ucfirst($artwork->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">{{ $artwork->products->count() }}</td>
                                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $artwork->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            @if($artwork->status !== 'approved')
                                                <form method="POST" action="{{ route('admin.artworks.approve', $artwork) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-green-100 hover:bg-green-200 text-green-700 text-xs font-semibold rounded-lg transition-colors">
                                                        Approve
                                                    </button>
                                                </form>
                                            @endif
                                            @if($artwork->status !== 'rejected')
                                                <form method="POST" action="{{ route('admin.artworks.reject', $artwork) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold rounded-lg transition-colors">
                                                        Reject
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $artworks->links() }}
            </div>
        @endif
    </div>

@endsection
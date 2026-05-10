@extends('layouts.admin')
@section('title', 'Edit Event')
@section('page_title', 'Edit Event')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Event Name</label>
            <input type="text" name="name" value="{{ old('name', $event->name) }}" class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Place / Location</label>
            <input type="text" name="place" value="{{ old('place', $event->place) }}" class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500" required>
            @error('place') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" name="date" value="{{ old('date', $event->date) }}" class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500" required>
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                <input type="time" name="time" value="{{ old('time', \Carbon\Carbon::parse($event->time)->format('H:i')) }}" class="w-full rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500" required>
                @error('time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Event Image</label>
            @if($event->image)
                <div class="mb-2">
                    <img src="{{ Storage::url($event->image) }}" class="h-32 rounded object-cover">
                </div>
            @endif
            <input type="file" name="image" class="w-full rounded-lg border border-gray-300 px-3 py-2">
            <span class="text-xs text-gray-500">Leave empty to keep current image.</span>
            @error('image') <br><span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="px-6 py-2 bg-brand-600 text-white rounded-lg hover:bg-brand-700 transition">Update Event</button>
            <a href="{{ route('admin.events.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
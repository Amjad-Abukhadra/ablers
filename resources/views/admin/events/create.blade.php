@extends('layouts.admin')
@section('title', 'Create Event')
@section('page_title', 'Create New Event')
@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="name">Event Name <span class="text-red-400">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="place">Place <span class="text-red-400">*</span></label>
                    <input type="text" id="place" name="place" value="{{ old('place') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                    @error('place') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="date">Date <span class="text-red-400">*</span></label>
                        <input type="date" id="date" name="date" value="{{ old('date') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                        @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="time">Time <span class="text-red-400">*</span></label>
                        <input type="time" id="time" name="time" value="{{ old('time') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                        @error('time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="image">Event Image</label>

                    {{-- Preview area (hidden until image is selected) --}}
                    <div id="image-preview-wrapper" class="hidden mb-3 relative">
                        <img id="image-preview" src="#" alt="Preview"
                            class="w-full h-56 object-contain rounded-xl border border-gray-200 bg-gray-50">
                        <button type="button" id="remove-image"
                            class="absolute top-2 right-2 w-7 h-7 flex items-center justify-center bg-white border border-gray-200 rounded-full shadow text-gray-500 hover:text-red-500 hover:border-red-300 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Upload zone --}}
                    <label for="image" id="upload-zone"
                        class="flex flex-col items-center justify-center gap-2 w-full px-4 py-8 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 hover:bg-brand-50 hover:border-brand-300 transition cursor-pointer">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span id="upload-label" class="text-sm font-medium text-gray-500">Click to upload an image</span>
                        <span class="text-xs text-gray-400">PNG, JPG, GIF up to 10MB</span>
                        <input type="file" id="image" name="image" accept="image/*" class="sr-only">
                    </label>

                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <script>
                    (function () {
                        const input       = document.getElementById('image');
                        const preview     = document.getElementById('image-preview');
                        const wrapper     = document.getElementById('image-preview-wrapper');
                        const uploadZone  = document.getElementById('upload-zone');
                        const uploadLabel = document.getElementById('upload-label');
                        const removeBtn   = document.getElementById('remove-image');

                        input.addEventListener('change', function () {
                            const file = this.files[0];
                            if (!file) return;
                            const reader = new FileReader();
                            reader.onload = e => {
                                preview.src = e.target.result;
                                wrapper.classList.remove('hidden');
                                uploadZone.classList.add('hidden');
                            };
                            reader.readAsDataURL(file);
                        });

                        removeBtn.addEventListener('click', function () {
                            input.value = '';
                            preview.src = '#';
                            wrapper.classList.add('hidden');
                            uploadZone.classList.remove('hidden');
                        });
                    })();
                </script>

                <div class="flex gap-3 pt-4 border-t border-gray-100">
                    <button type="submit"
                        class="flex-1 py-3 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold rounded-xl transition-all">
                        Create Event
                    </button>
                    <a href="{{ route('admin.events.index') }}"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection
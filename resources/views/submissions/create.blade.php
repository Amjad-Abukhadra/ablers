@extends('layouts.app')
@section('title', 'Submit Artwork – Ablers')
@section('content')

    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-16">

        {{-- Header --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-brand-100 rounded-2xl mb-5">
                <svg class="w-7 h-7 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h1 class="text-4xl font-hand text-brand-900 mb-2">Submit an Artwork</h1>
            <p class="text-gray-500 leading-relaxed">Share the incredible talent of someone with special needs.<br>We'll
                review and publish it on our gallery.</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('submit.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="creator_name">
                        Name of the Artist <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="creator_name" name="creator_name" value="{{ old('creator_name') }}"
                        placeholder="e.g. Ahmad Al-Rashid"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                    @error('creator_name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="submitter_name">
                        Your Name (Submitter) <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="submitter_name" name="submitter_name" value="{{ old('submitter_name') }}"
                        placeholder="e.g. Rania Al-Rashid"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                    @error('submitter_name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ preview: null }">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="image">
                        Artwork Image <span class="text-red-400">*</span>
                    </label>

                    <label for="image"
                        class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer hover:border-brand-400 hover:bg-brand-50 transition-colors relative overflow-hidden">
                        <img x-show="preview" :src="preview"
                            class="absolute inset-0 w-full h-full object-cover rounded-2xl opacity-80" alt="Preview">
                        <div x-show="!preview" class="text-center">
                            <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-gray-500">Click to upload <span
                                    class="text-brand-600 font-medium">artwork image</span></p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP up to 5MB</p>
                        </div>
                        <input type="file" id="image" name="image" accept="image/*" class="hidden"
                            @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                    </label>
                    @error('image') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="description">
                        Description <span class="text-gray-400 font-normal">(optional)</span>
                    </label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Tell us a little about this artwork and the artist…"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800 resize-none">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-accent-500 hover:bg-accent-600 text-white font-bold rounded-2xl transition-all shadow-lg active:scale-[0.98]">
                    Submit Artwork for Review
                </button>
            </form>
        </div>
    </div>

@endsection
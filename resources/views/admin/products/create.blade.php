@extends('layouts.admin')
@section('title', 'Add Product')
@section('page_title', 'Add Product')
@section('content')

    <div class="max-w-xl">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="artwork_id">Artwork <span
                            class="text-red-400">*</span></label>
                    <select id="artwork_id" name="artwork_id"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                        <option value="">— Select an approved artwork —</option>
                        @foreach($artworks as $artwork)
                            <option value="{{ $artwork->id }}" {{ old('artwork_id') == $artwork->id ? 'selected' : '' }}>
                                {{ $artwork->creator_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('artwork_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="type">Product Type <span
                            class="text-red-400">*</span></label>
                    <select id="type" name="type"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                        <option value="">— Select type —</option>
                        <option value="tshirt" {{ old('type') === 'tshirt' ? 'selected' : '' }}>T-Shirt</option>
                        <option value="hoodie" {{ old('type') === 'hoodie' ? 'selected' : '' }}>Hoodie</option>
                        <option value="mug" {{ old('type') === 'mug' ? 'selected' : '' }}>Mug</option>
                        <option value="phone_case" {{ old('type') === 'phone_case' ? 'selected' : '' }}>Phone Case</option>
                    </select>
                    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="price">Price (USD) <span
                            class="text-red-400">*</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-medium">$</span>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0"
                            placeholder="0.00"
                            class="w-full pl-8 pr-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="description">Description</label>
                    <textarea id="description" name="description" rows="3" placeholder="Optional product description…"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition resize-none">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="images">Product Images</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/*"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition text-gray-800">
                    <p class="text-xs text-gray-500 mt-1">You can select multiple images to showcase this product.</p>
                    @error('images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="featured" name="featured" value="1" {{ old('featured') ? 'checked' : '' }} class="h-4 w-4 text-brand-600 border-gray-300 rounded focus:ring-brand-500">
                    <label for="featured" class="ml-2 block text-sm text-gray-900">
                        Feature this product on homepage
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 py-3 bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold rounded-xl transition-all">
                        Create Product
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                        class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection
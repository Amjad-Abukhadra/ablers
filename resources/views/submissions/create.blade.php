@extends('layouts.app')
@section('title', 'Submit Artwork – Ablers')
@section('content')

    <div class="min-h-screen bg-gradient-to-b from-warm-50 to-white relative overflow-hidden">
        {{-- Animated Background Shapes & Dots --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            {{-- Large Shapes --}}
            {{-- Red Circle - Top Left --}}
            <div class="absolute top-20 left-10 w-32 h-32 border-4 border-kid-red rounded-full opacity-15 animate-pulse"
                style="animation: float 6s ease-in-out infinite;"></div>

            {{-- Yellow Circle - Top Right --}}
            <div class="absolute top-32 right-5 w-24 h-24 border-4 border-kid-yellow rounded-full opacity-15"
                style="animation: float 8s ease-in-out infinite reverse;"></div>

            {{-- Green Square - Bottom Left --}}
            <div class="absolute bottom-32 left-1/4 w-28 h-28 border-4 border-kid-green opacity-10 rotate-45"
                style="animation: bob 7s ease-in-out infinite;"></div>

            {{-- Small Animated Dots --}}
            {{-- Red Dot - Top Left --}}
            <div class="absolute top-16 left-8 w-3 h-3 bg-kid-red rounded-full opacity-40"
                style="animation: float 5s ease-in-out infinite;"></div>

            {{-- Yellow Dot - Top Right --}}
            <div class="absolute top-24 right-12 w-2 h-2 bg-kid-yellow rounded-full opacity-50"
                style="animation: float 6s ease-in-out infinite reverse;"></div>

            {{-- Green Dot - Left Side --}}
            <div class="absolute top-1/3 left-6 w-2.5 h-2.5 bg-kid-green rounded-full opacity-35"
                style="animation: bob 7s ease-in-out infinite;"></div>

            {{-- Red Dot - Right Side --}}
            <div class="absolute top-2/5 right-8 w-2 h-2 bg-kid-red rounded-full opacity-45"
                style="animation: bob 6.5s ease-in-out infinite reverse;"></div>

            {{-- Yellow Dot - Lower Left --}}
            <div class="absolute bottom-1/3 left-1/4 w-3 h-3 bg-kid-yellow rounded-full opacity-40"
                style="animation: float 7s ease-in-out infinite;"></div>

            {{-- Green Dot - Lower Right --}}
            <div class="absolute bottom-1/4 right-1/6 w-2.5 h-2.5 bg-kid-green rounded-full opacity-35"
                style="animation: float 8s ease-in-out infinite reverse;"></div>

            {{-- Slate Dot - Middle --}}
            <div class="absolute top-1/2 left-1/3 w-1.5 h-1.5 bg-kid-slate rounded-full opacity-25"
                style="animation: bob 5.5s ease-in-out infinite;"></div>

            {{-- Red Dot - Bottom --}}
            <div class="absolute bottom-20 right-1/4 w-2 h-2 bg-kid-red rounded-full opacity-40"
                style="animation: float 6.5s ease-in-out infinite;"></div>

            {{-- 9 Dot Grid Pattern (3x3 Square) --}}
            <div class="absolute top-96 right-12 pointer-events-none">
                <div class="grid grid-cols-3 gap-4">
                    <div class="w-3 h-3 bg-kid-red rounded-full opacity-50"></div>
                    <div class="w-3 h-3 bg-kid-yellow rounded-full opacity-50"></div>
                    <div class="w-3 h-3 bg-kid-red rounded-full opacity-50"></div>

                    <div class="w-3 h-3 bg-kid-green rounded-full opacity-50"></div>
                    <div class="w-3 h-3 bg-kid-red rounded-full opacity-50"></div>
                    <div class="w-3 h-3 bg-kid-green rounded-full opacity-50"></div>

                    <div class="w-3 h-3 bg-kid-yellow rounded-full opacity-50"></div>
                    <div class="w-3 h-3 bg-kid-red rounded-full opacity-50"></div>
                    <div class="w-3 h-3 bg-kid-yellow rounded-full opacity-50"></div>
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 relative z-10">

            {{-- Header Section --}}
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-kid-red to-accent-500 rounded-3xl mb-6 shadow-lg hover:shadow-drawn transition-shadow"
                    style="animation: slideUp 0.8s ease-out;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12 6.477 2 12 2zm0 2a8 8 0 100 16 8 8 0 000-16zm-1 11h2v2h-2v-2zm0-8h2v6h-2V7z" />
                    </svg>
                </div>
                <h1 class="text-5xl font-hand text-brand-900 mb-3" style="animation: slideUp 0.8s ease-out 0.1s both;">
                    Share Incredible Art
                </h1>
                <p class="text-lg text-gray-600 leading-relaxed max-w-lg mx-auto"
                    style="animation: slideUp 0.8s ease-out 0.2s both;">
                    Celebrate the extraordinary talent of someone with special needs. Submit their artwork to our gallery
                    and help the world discover their creativity.
                </p>
            </div>

            {{-- Form Card --}}
            <div class="bg-white rounded-3xl shadow-lg border-2 border-gray-100 overflow-hidden"
                style="animation: slideUp 0.8s ease-out 0.3s both;">
                <div class="bg-gradient-to-r from-accent-50 to-warm-50 px-8 py-6 border-b-2 border-gray-100">
                    <h2 class="text-xl font-bold text-brand-900 font-hand">Submission Form</h2>
                    <p class="text-sm text-gray-600 mt-1">Tell us about the artist and their amazing work</p>
                </div>

                <form method="POST" action="{{ route('submit.store') }}" enctype="multipart/form-data"
                    class="p-8 space-y-8">
                    @csrf

                    {{-- Step 1: Artist Information --}}
                    <div class="border-l-4 border-kid-red pl-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div
                                class="flex items-center justify-center w-8 h-8 bg-kid-red text-white rounded-lg font-bold text-sm">
                                1</div>
                            <h3 class="text-lg font-bold text-brand-900">Artist Information</h3>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-800 mb-2" for="creator_name">
                                    Name of the Artist <span class="text-accent-500">*</span>
                                </label>
                                <input type="text" id="creator_name" name="creator_name" value="{{ old('creator_name') }}"
                                    placeholder="e.g. Ahmad Al-Rashid"
                                    class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 focus:border-accent-400 focus:ring-4 focus:ring-accent-100 outline-none transition text-gray-800 placeholder-gray-400 font-medium">
                                @error('creator_name')
                                    <p class="text-accent-500 text-sm mt-2 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-800 mb-2" for="submitter_name">
                                    Your Name (You're Submitting For) <span class="text-accent-500">*</span>
                                </label>
                                <input type="text" id="submitter_name" name="submitter_name"
                                    value="{{ old('submitter_name') }}"
                                    placeholder="e.g. Rania Al-Rashid (teacher, parent, guardian)"
                                    class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 focus:border-accent-400 focus:ring-4 focus:ring-accent-100 outline-none transition text-gray-800 placeholder-gray-400 font-medium">
                                @error('submitter_name')
                                    <p class="text-accent-500 text-sm mt-2 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="border-t-2 border-gray-100"></div>

                    {{-- Step 2: Artwork Upload --}}
                    <div class="border-l-4 border-kid-yellow pl-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div
                                class="flex items-center justify-center w-8 h-8 bg-kid-yellow text-brand-900 rounded-lg font-bold text-sm">
                                2</div>
                            <h3 class="text-lg font-bold text-brand-900">Artwork Image</h3>
                        </div>

                        <div x-data="{ preview: null, fileName: '' }">
                            <label for="image"
                                class="flex flex-col items-center justify-center w-full h-56 border-3 border-dashed border-gray-300 rounded-2xl cursor-pointer hover:border-kid-yellow hover:bg-yellow-50 transition-all relative overflow-hidden group">
                                <img x-show="preview" :src="preview"
                                    class="absolute inset-0 w-full h-full object-contain rounded-2xl opacity-85 group-hover:opacity-100 transition"
                                    alt="Preview">
                                <div x-show="!preview" class="text-center z-10">
                                    <div class="flex justify-center mb-3">
                                        <svg class="w-12 h-12 text-gray-400 group-hover:text-kid-yellow transition"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="text-base font-bold text-gray-700 mb-1">Drop your artwork here</p>
                                    <p class="text-sm text-gray-500">or <span class="text-kid-yellow font-bold">click to
                                            browse</span></p>
                                    <p class="text-xs text-gray-400 mt-2">JPG, PNG, WEBP (max 5MB)</p>
                                </div>
                                <input type="file" id="image" name="image" accept="image/*" class="hidden"
                                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null; fileName = $event.target.files[0] ? $event.target.files[0].name : ''">
                            </label>
                            <div x-show="preview"
                                class="mt-4 flex items-center justify-between bg-green-50 p-3 rounded-xl border-2 border-kid-green">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-kid-green" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div class="text-sm">
                                        <p class="font-semibold text-brand-900">Image uploaded!</p>
                                        <p class="text-gray-600" x-text="fileName"></p>
                                    </div>
                                </div>
                                <button type="button"
                                    @click="preview = null; fileName = ''; document.getElementById('image').value = ''"
                                    class="text-kid-green hover:text-accent-500 font-bold">✕</button>
                            </div>
                            @error('image') <p class="text-accent-500 text-sm mt-3 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p> @enderror
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="border-t-2 border-gray-100"></div>

                    {{-- Step 3: Description --}}
                    <div class="border-l-4 border-kid-green pl-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div
                                class="flex items-center justify-center w-8 h-8 bg-kid-green text-white rounded-lg font-bold text-sm">
                                3</div>
                            <h3 class="text-lg font-bold text-brand-900">Details (Optional)</h3>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-2" for="description">
                                Tell us about the artwork
                            </label>
                            <textarea id="description" name="description" rows="5"
                                placeholder="Share the story behind this artwork, the artist's inspiration, or anything else you'd like us to know…"
                                class="w-full px-4 py-3.5 rounded-xl border-2 border-gray-200 focus:border-kid-green focus:ring-4 focus:ring-green-100 outline-none transition text-gray-800 placeholder-gray-400 font-medium resize-none">{{ old('description') }}</textarea>
                            <p class="text-xs text-gray-500 mt-2">This helps our community connect with the artist's journey
                            </p>
                            @error('description') <p class="text-accent-500 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p> @enderror
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-6">
                        <button type="submit"
                            class="w-full py-4 px-6 bg-gradient-to-r from-accent-500 to-red-600 hover:from-accent-600 hover:to-red-700 text-white font-bold text-lg rounded-2xl transition-all shadow-lg hover:shadow-xl active:scale-95 duration-200 flex items-center justify-center gap-2 group">
                            <span>Submit Artwork for Review</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                        <p class="text-center text-sm text-gray-500 mt-4">
                            ✓ Your submission will be reviewed within 48 hours
                        </p>
                    </div>
                </form>
            </div>

            {{-- Trust Section --}}
            <div class="mt-12 grid md:grid-cols-3 gap-6">
                <div
                    class="bg-white rounded-2xl p-6 text-center border-2 border-gray-100 hover:border-kid-green transition">
                    <div class="flex justify-center mb-3">
                        <svg class="w-8 h-8 text-kid-green" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-brand-900 mb-1">Safe & Secure</h4>
                    <p class="text-sm text-gray-600">Your information is protected</p>
                </div>

                <div
                    class="bg-white rounded-2xl p-6 text-center border-2 border-gray-100 hover:border-kid-yellow transition">
                    <div class="flex justify-center mb-3">
                        <svg class="w-8 h-8 text-kid-yellow" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M6.267 3.455a3.066 3.066 0 001.745-2.77 3.066 3.066 0 00-3.58 3.048A3.066 3.066 0 1010 12.069a3.066 3.066 0 001.745-5.614m2.828 9.145a6 6 0 00-8.496 0M20 13a2 2 0 11-4 0 2 2 0 014 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-brand-900 mb-1">Recognition</h4>
                    <p class="text-sm text-gray-600">Artists get full credit</p>
                </div>

                <div
                    class="bg-white rounded-2xl p-6 text-center border-2 border-gray-100 hover:border-accent-500 transition">
                    <div class="flex justify-center mb-3">
                        <svg class="w-8 h-8 text-accent-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-brand-900 mb-1">Impact</h4>
                    <p class="text-sm text-gray-600">Help showcase their talent</p>
                </div>
            </div>
        </div>
    </div>

    {{-- CSS Animations --}}
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes bob {

            0%,
            100% {
                transform: translateY(0px) rotate(45deg);
            }

            50% {
                transform: translateY(-15px) rotate(45deg);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

@endsection
@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
<div class="max-w-4xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
        <h1 class="text-5xl font-extrabold text-kid-slate font-hand mb-4">Get in <span class="text-kid-red">Touch!</span></h1>
        <p class="text-xl text-kid-slate/80 font-medium max-w-2xl mx-auto">Have questions, feedback, or need support? We'd love to hear from you. Drop us a message below.</p>
    </div>

    <div class="bg-white rounded-3xl border-4 border-kid-slate shadow-drawn p-8 md:p-10 relative">
        <form action="#" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="name" class="block text-lg font-bold text-kid-slate mb-2">Your Name</label>
                <input type="text" name="name" id="name" class="w-full px-4 py-3 rounded-xl border-2 border-kid-slate focus:border-kid-green focus:ring-0 outline-none transition font-medium">
            </div>
            <div>
                <label for="email" class="block text-lg font-bold text-kid-slate mb-2">Your Email</label>
                <input type="email" name="email" id="email" class="w-full px-4 py-3 rounded-xl border-2 border-kid-slate focus:border-kid-green focus:ring-0 outline-none transition font-medium">
            </div>
            <div>
                <label for="message" class="block text-lg font-bold text-kid-slate mb-2">Message</label>
                <textarea name="message" id="message" rows="5" class="w-full px-4 py-3 rounded-xl border-2 border-kid-slate focus:border-kid-green focus:ring-0 outline-none transition font-medium resize-none"></textarea>
            </div>
            <div class="text-center pt-4">
                <button type="submit" class="px-10 py-4 bg-kid-red text-white text-xl font-bold rounded-2xl border-4 border-kid-slate shadow-drawn hover:shadow-drawn-hover transition-all hover:-translate-y-1 active:translate-y-0 w-full sm:w-auto">
                    Send Message
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
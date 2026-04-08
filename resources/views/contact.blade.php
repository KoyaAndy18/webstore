@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl p-8">
            <h1 class="text-4xl font-extrabold mb-4">Contact Us</h1>
            <p class="text-red-100/90 text-lg mb-6">Have questions? Reach out anytime and we will get back to you promptly.</p>

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-emerald-500/20 border border-emerald-300/50 p-4 text-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 mb-8">
                <div class="bg-black/20 border border-white/15 rounded-xl p-4">
                    <h2 class="text-xl font-bold mb-2">Email</h2>
                    <a href="mailto:andydawsiya@gmail.com" class="text-red-100 font-semibold hover:text-white">andydawsiya@gmail.com</a>
                </div>
                <div class="bg-black/20 border border-white/15 rounded-xl p-4">
                    <h2 class="text-xl font-bold mb-2">Phone</h2>
                    <a href="tel:+639067673812" class="text-red-100 font-semibold hover:text-white">+63 906 767 3812</a>
                </div>
            </div>

            <div class="bg-black/10 border border-white/10 p-5 rounded-xl">
                <h3 class="text-lg font-semibold mb-2">Address</h3>
                <p class="text-red-100/80">Your location information can go here if needed.</p>
            </div>

            <div class="mt-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-red-200 hover:text-white">
                    ← Back to Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
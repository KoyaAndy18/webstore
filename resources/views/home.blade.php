@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-10 text-center">
            <h1 class="text-5xl sm:text-6xl font-extrabold mb-4">Find Your Perfect Ride</h1>
            <p class="text-lg sm:text-xl text-red-100/90 mb-6">Discover our premium motorcycle collection with confidence and style.</p>
            <a href="{{ route('motorcycles.index') }}" class="inline-flex items-center justify-center px-8 py-3 rounded-xl bg-white text-red-600 font-bold hover:bg-red-50 transition">
                Browse Motorcycles
            </a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredMotorcycles as $motorcycle)
                <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl overflow-hidden hover:-translate-y-1 transform transition">
                    @if($motorcycle->image)
                        <div class="h-52 w-full overflow-hidden">
                            <img src="{{ asset('storage/'.$motorcycle->image) }}" alt="{{ $motorcycle->brand }} {{ $motorcycle->model }}" class="h-full w-full object-cover" />
                        </div>
                    @endif
                    <div class="p-5">
                        <h3 class="text-2xl font-bold mb-1 text-white">{{ $motorcycle->brand }} {{ $motorcycle->model }}</h3>
                        <p class="text-red-100/80 mb-2">Year: {{ $motorcycle->year }}</p>
                        <p class="text-red-200 font-extrabold text-2xl mb-4">₱{{ number_format($motorcycle->price, 2) }}</p>
                        <a href="{{ route('motorcycles.show', $motorcycle) }}" class="inline-block mt-2 rounded-lg bg-red-600 px-4 py-2 text-white font-semibold hover:bg-red-700 transition">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 bg-white/10 border border-white/20 rounded-3xl p-8"> 
            <h2 class="text-3xl font-bold text-white mb-6 text-center">Why Choose Us</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-5 bg-white/5 rounded-2xl border border-white/10">
                    <div class="text-4xl mb-3">🏍️</div>
                    <h3 class="text-xl font-bold mb-2">Premium Quality</h3>
                    <p>Top brands and well-maintained motorcycles for confident choices.</p>
                </div>
                <div class="text-center p-5 bg-white/5 rounded-2xl border border-white/10">
                    <div class="text-4xl mb-3">💰</div>
                    <h3 class="text-xl font-bold mb-2">Best Prices</h3>
                    <p>Competitive pricing and flexible options for every rider.</p>
                </div>
                <div class="text-center p-5 bg-white/5 rounded-2xl border border-white/10">
                    <div class="text-4xl mb-3">🔧</div>
                    <h3 class="text-xl font-bold mb-2">Expert Support</h3>
                    <p>Professional service and maintenance you can trust.</p>
                </div>
            </div>
        </div>

        <div class="mt-12">
            <h2 class="text-3xl font-bold mb-8 text-center">What Our Riders Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($testimonials as $testimonial)
                    <div class="bg-white/10 border border-white/20 rounded-3xl p-6">
                        <div class="flex mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-amber-300">{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                        <p class="text-red-100 italic mb-4">"{{ $testimonial->content }}"</p>
                        <p class="font-semibold">- {{ $testimonial->customer_name }}</p>
                        @if($testimonial->motorcycle_model)
                            <p class="text-sm text-red-100/70">Rides: {{ $testimonial->motorcycle_model }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
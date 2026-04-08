@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('motorcycles.index') }}" class="inline-flex items-center text-white/90 hover:text-white mb-6 font-semibold transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" /></svg>
            Back to inventory
        </a>

        <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
            <div class="relative h-72 sm:h-96">
                <img src="{{ strpos($motorcycle->image, 'http') === 0 ? $motorcycle->image : asset('storage/' . $motorcycle->image) }}" alt="{{ $motorcycle->brand }} {{ $motorcycle->model }}" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                    <div class="text-3xl sm:text-5xl font-extrabold tracking-tight">{{ $motorcycle->brand }} {{ $motorcycle->model }}</div>
                    <div class="text-sm sm:text-base text-white/75">{{ $motorcycle->year }} • {{ $motorcycle->engine_size }} • {{ $motorcycle->color }}</div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div class="grid gap-4 sm:grid-cols-2 mb-6">
                    <div class="bg-white/15 border border-white/20 rounded-xl p-4">
                        <h3 class="text-xs uppercase text-red-200 tracking-wider">Price</h3>
                        <p class="text-2xl font-bold">₱{{ number_format($motorcycle->price, 2) }}</p>
                    </div>
                    <div class="bg-white/15 border border-white/20 rounded-xl p-4">
                        <h3 class="text-xs uppercase text-red-200 tracking-wider">Availability</h3>
                        <p class="text-xl font-semibold {{ $motorcycle->is_available ? 'text-emerald-300' : 'text-rose-300' }}">
                            {{ $motorcycle->is_available ? 'Available' : 'Sold' }}
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="text-sm text-white/80">Mileage: <span class="font-medium text-white">{{ $motorcycle->mileage ? number_format($motorcycle->mileage).' km' : 'N/A' }}</span></p>
                    <p class="text-sm text-white/80">Description:</p>
                    <div class="rounded-xl bg-black/25 p-4 text-sm text-white/90 leading-relaxed">{{ $motorcycle->description }}</div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if($motorcycle->is_available)
                        @auth
                            <form action="{{ route('cart.add', $motorcycle->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-5 py-2 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold">
                                    🛒 Add to Cart
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold">
                                🔐 Login to Purchase
                            </a>
                        @endauth
                    @endif
                    
                    @can('admin')
                        <a href="{{ route('motorcycles.edit', $motorcycle->id) }}" class="px-5 py-2 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">Edit listing</a>
                    @endcan
                    
                    <a href="{{ route('motorcycles.index') }}" class="px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition font-semibold">Explore more</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
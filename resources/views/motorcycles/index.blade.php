@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold">🏍 Browse Motorcycles</h2>
                <p class="text-sm text-red-100/70">Updated collection of available motorcycles</p>
            </div>
            <span class="bg-black/25 border border-white/20 text-white text-sm font-semibold px-4 py-2 rounded-full">
                Total: {{ $motorcycles->count() }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($motorcycles as $motorcycle)
        <div class="motorcycle-card cursor-pointer bg-white/10 border border-white/20 rounded-3xl overflow-hidden relative hover:shadow-2xl transition-all duration-300"
             role="button"
             data-id="{{ $motorcycle->id }}"
             data-title="{{ $motorcycle->brand }} {{ $motorcycle->model }}"
             data-year="{{ $motorcycle->year }}"
             data-engine="{{ $motorcycle->engine_size }}"
             data-color="{{ $motorcycle->color }}"
             data-mileage="{{ $motorcycle->mileage }}"
             data-price="{{ number_format($motorcycle->price, 2) }}"
             data-description="{{ $motorcycle->description }}"
             data-available="{{ $motorcycle->is_available ? 'Available' : 'Sold' }}"
             data-featured="{{ $motorcycle->is_featured ? 'Yes' : 'No' }}">

            {{-- FEATURED BADGE --}}
            @if($motorcycle->is_featured)
            <div class="absolute top-3 left-3 bg-yellow-400 text-gray-900 font-semibold text-xs px-3 py-1 rounded-full shadow">
                ⭐ Featured
            </div>
            @endif

            {{-- IMAGE --}}
            <div class="h-48 w-full overflow-hidden">
                <img src="{{ strpos($motorcycle->image, 'http') === 0 ? $motorcycle->image : asset('storage/' . $motorcycle->image) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $motorcycle->brand }} {{ $motorcycle->model }}">
            </div>

            {{-- BODY --}}
            <div class="p-4 flex flex-col h-full">

                {{-- TITLE --}}
                <h3 class="text-lg font-bold text-gray-800 mb-1">
                    {{ $motorcycle->brand }} {{ $motorcycle->model }}
                </h3>

                {{-- BASIC INFO --}}
                <p class="text-gray-500 text-sm mb-1">
                    {{ $motorcycle->year }} • {{ $motorcycle->engine_size }}
                </p>

                <p class="text-gray-500 text-sm mb-1">
                    Color: {{ $motorcycle->color }}
                </p>

                @if($motorcycle->mileage)
                <p class="text-gray-500 text-sm mb-2">
                    Mileage: {{ number_format($motorcycle->mileage) }} km
                </p>
                @endif

                {{-- DESCRIPTION --}}
                <p class="text-gray-400 text-sm mb-4">
                    {{ Str::limit($motorcycle->description, 80) }}
                </p>

                {{-- PRICE --}}
                <div class="mt-auto flex items-center justify-between">
                    <span class="text-2xl font-extrabold text-white">
                        ₱{{ number_format($motorcycle->price, 2) }}
                    </span>

                    {{-- AVAILABILITY --}}
                    @if($motorcycle->is_available)
                    <span class="bg-emerald-500/20 text-emerald-100 text-xs font-semibold px-2 py-1 rounded-full">
                        Available
                    </span>
                    @else
                    <span class="bg-rose-500/20 text-rose-100 text-xs font-semibold px-2 py-1 rounded-full">
                        Sold
                    </span>
                    @endif
                </div>

                {{-- ACTIONS --}}
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('motorcycles.show', $motorcycle->id) }}" 
                       class="px-4 py-2 rounded-lg bg-white/20 text-white text-sm font-semibold hover:bg-white/30 transition">
                        View
                    </a>
                    
                    @if($motorcycle->is_available)
                        @auth
                            <form action="{{ route('cart.add', $motorcycle->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition">
                                    🛒 Add to Cart
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition">
                                🔐 Login
                            </a>
                        @endauth
                    @endif
                    
                    @can('admin')
                        <a href="{{ route('motorcycles.edit', $motorcycle->id) }}" 
                           class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                            Edit
                        </a>
                    @endcan
                </div>

            </div>

        </div>
        @empty
        <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-16">
            <h5 class="text-xl font-semibold text-gray-700 mb-2">No motorcycles found</h5>
            <p class="text-gray-400">Try adding some listings.</p>
        </div>
        @endforelse

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.motorcycle-card').forEach(function (card) {
            card.addEventListener('click', function (event) {
                if (event.target.closest('a')) {
                    return; // keep link buttons functional
                }

                const data = {
                    title: this.dataset.title,
                    year: this.dataset.year,
                    engine: this.dataset.engine,
                    color: this.dataset.color,
                    mileage: this.dataset.mileage,
                    price: this.dataset.price,
                    description: this.dataset.description,
                    available: this.dataset.available,
                    featured: this.dataset.featured,
                };

                Swal.fire({
                    title: data.title,
                    html:
                        `<p><strong>Year:</strong> ${data.year}</p>` +
                        `<p><strong>Engine:</strong> ${data.engine}</p>` +
                        `<p><strong>Color:</strong> ${data.color}</p>` +
                        `<p><strong>Mileage:</strong> ${data.mileage ? data.mileage.toLocaleString() + ' km' : 'N/A'}</p>` +
                        `<p><strong>Price:</strong> ₱${data.price}</p>` +
                        `<p><strong>Availability:</strong> ${data.available}</p>` +
                        `<p><strong>Featured:</strong> ${data.featured}</p>` +
                        `<hr class="my-2"/>` +
                        `<p><strong>Description:</strong></p><p>${data.description}</p>`,
                    showCloseButton: true,
                    showConfirmButton: false,
                    width: 650,
                });
            });
        });
    });
</script>
@endsection
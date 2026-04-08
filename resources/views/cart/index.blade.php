@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold">🛒 Shopping Cart</h2>
                <p class="text-sm text-red-100/70">Review your items before checkout</p>
            </div>
            
            @if($cart && $cart->items->count() > 0)
                <div class="flex items-center space-x-4">
                    <span class="bg-black/25 border border-white/20 text-white text-sm font-semibold px-4 py-2 rounded-full">
                        {{ $cart->item_count }} item(s)
                    </span>
                    <span class="text-2xl font-bold">
                        Total: ₱{{ number_format($cart->total, 2) }}
                    </span>
                </div>
            @endif
        </div>

        @if($cart && $cart->items->count() > 0)
            <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-white/20">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Motorcycle</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Price</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Quantity</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Subtotal</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                <tr class="border-b border-white/10 hover:bg-white/5">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center">
                                            <div class="h-16 w-24 flex-shrink-0 overflow-hidden rounded-lg">
                                                <img src="{{ strpos($item->motorcycle->image, 'http') === 0 ? $item->motorcycle->image : asset('storage/' . $item->motorcycle->image) }}"
                                                     alt="{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}"
                                                     class="h-full w-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <h4 class="text-lg font-semibold">{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}</h4>
                                                <p class="text-sm text-white/70">{{ $item->motorcycle->year }} • {{ $item->motorcycle->engine_size }}</p>
                                                <p class="text-sm text-white/70">{{ $item->motorcycle->color }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-lg font-semibold">₱{{ number_format($item->price, 2) }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" 
                                                   name="quantity" 
                                                   value="{{ $item->quantity }}" 
                                                   min="1" 
                                                   max="10"
                                                   class="w-20 px-3 py-1 bg-white/10 border border-white/20 rounded text-white text-center">
                                            <button type="submit" class="px-3 py-1 bg-white/20 hover:bg-white/30 rounded text-sm transition">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="text-lg font-bold">₱{{ number_format($item->subtotal, 2) }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 py-1 bg-red-600 hover:bg-red-700 rounded text-sm transition"
                                                    onclick="return confirm('Remove this item from cart?')">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 flex flex-wrap justify-between items-center">
                        <div class="space-x-3">
                            <a href="{{ route('motorcycles.index') }}" 
                               class="px-5 py-2 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">
                                ← Continue Shopping
                            </a>
                            
                            <form action="{{ route('cart.clear') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition font-semibold"
                                        onclick="return confirm('Clear all items from cart?')">
                                    Clear Cart
                                </button>
                            </form>
                        </div>
                        
                        <div class="text-right">
                            <div class="text-2xl font-bold mb-2">
                                Total: ₱{{ number_format($cart->total, 2) }}
                            </div>
                            <a href="{{ route('checkout') }}" 
                               class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-lg">
                                🛒 Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden text-center py-16">
                <div class="text-6xl mb-4">🛒</div>
                <h3 class="text-2xl font-bold mb-2">Your cart is empty</h3>
                <p class="text-white/70 mb-6">Add some motorcycles to your cart to get started!</p>
                <a href="{{ route('motorcycles.index') }}" 
                   class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-lg">
                    Browse Motorcycles
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
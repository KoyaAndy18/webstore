@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <a href="{{ route('orders.index') }}" class="inline-flex items-center text-white/90 hover:text-white mb-4 font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Back to Orders
            </a>
            
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold">Order #{{ $order->order_number }}</h2>
                    <p class="text-sm text-red-100/70">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                </div>
                
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30',
                        'processing' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                        'completed' => 'bg-green-500/20 text-green-300 border-green-500/30',
                        'cancelled' => 'bg-red-500/20 text-red-300 border-red-500/30',
                        'refunded' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                    ];
                @endphp
                <span class="px-4 py-2 rounded-full text-sm font-semibold border {{ $statusColors[$order->status] ?? 'bg-gray-500/20 text-gray-300 border-gray-500/30' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Order Details --}}
            <div class="lg:col-span-2">
                <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden mb-6">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-4">Order Items</h3>
                        
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                                <div class="flex items-center">
                                    <div class="h-16 w-24 flex-shrink-0 overflow-hidden rounded-lg">
                                        <img src="{{ strpos($item->motorcycle->image, 'http') === 0 ? $item->motorcycle->image : asset('storage/' . $item->motorcycle->image) }}"
                                             alt="{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}"
                                             class="h-full w-full object-cover">
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-semibold">{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}</h4>
                                        <p class="text-sm text-white/70">{{ $item->motorcycle->year }} • {{ $item->motorcycle->engine_size }}</p>
                                        <p class="text-sm text-white/70">Quantity: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold">₱{{ number_format($item->unit_price, 2) }} each</div>
                                    <div class="font-bold">₱{{ number_format($item->subtotal, 2) }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="mt-6 pt-6 border-t border-white/20">
                            <div class="flex justify-between text-lg mb-2">
                                <span>Subtotal:</span>
                                <span>₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg mb-2">
                                <span>Shipping:</span>
                                <span>₱0.00</span>
                            </div>
                            <div class="flex justify-between text-2xl font-bold mt-4 pt-4 border-t border-white/20">
                                <span>Total:</span>
                                <span>₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payment Information --}}
                <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-4">Payment Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold mb-3">Billing Details</h4>
                                <div class="space-y-2">
                                    @if($order->billing_details)
                                        <div>
                                            <span class="text-white/70">Name:</span>
                                            <p class="font-medium">{{ $order->billing_details['name'] ?? 'N/A' }}</p>
                                        </div>
                                        <div>
                                            <span class="text-white/70">Email:</span>
                                            <p class="font-medium">{{ $order->billing_details['email'] ?? 'N/A' }}</p>
                                        </div>
                                        <div>
                                            <span class="text-white/70">Address:</span>
                                            <p class="font-medium">{{ $order->billing_details['address'] ?? 'N/A' }}</p>
                                        </div>
                                    @else
                                        <p class="text-white/70">No billing details available</p>
                                    @endif
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="text-lg font-semibold mb-3">Payment Details</h4>
                                <div class="space-y-2">
                                    <div>
                                        <span class="text-white/70">Payment Method:</span>
                                        <p class="font-medium">Credit Card (Stripe)</p>
                                    </div>
                                    <div>
                                        <span class="text-white/70">Payment ID:</span>
                                        <p class="font-medium text-sm">{{ $order->stripe_payment_id ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-white/70">Payment Status:</span>
                                        <p class="font-medium">
                                            @if($order->stripe_payment_id)
                                                <span class="text-green-300">Paid</span>
                                            @else
                                                <span class="text-yellow-300">Pending</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden sticky top-6">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-4">Order Summary</h3>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span>Order Number:</span>
                                <span class="font-semibold">{{ $order->order_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Date:</span>
                                <span>{{ $order->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Items:</span>
                                <span>{{ $order->items->sum('quantity') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Subtotal:</span>
                                <span>₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Shipping:</span>
                                <span>₱0.00</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-3 border-t border-white/20">
                                <span>Total:</span>
                                <span>₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <a href="{{ route('motorcycles.index') }}" 
                               class="block w-full text-center px-4 py-3 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">
                                Continue Shopping
                            </a>
                            
                            @if($order->status === 'completed')
                                <button class="block w-full text-center px-4 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold">
                                    Download Invoice
                                </button>
                            @endif
                            
                            @if($order->status === 'pending' || $order->status === 'processing')
                                <button class="block w-full text-center px-4 py-3 rounded-lg bg-red-600 hover:bg-red-700 transition font-semibold">
                                    Cancel Order
                                </button>
                            @endif
                        </div>

                        <div class="mt-6 pt-6 border-t border-white/20 text-sm text-white/70">
                            <p class="mb-2">Need help with your order?</p>
                            <a href="mailto:support@webstore.com" class="text-red-300 hover:text-red-200 font-semibold">
                                Contact Support →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
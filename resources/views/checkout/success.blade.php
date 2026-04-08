@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">🎉</div>
            <h2 class="text-3xl sm:text-4xl font-extrabold">Payment Successful!</h2>
            <p class="text-sm text-red-100/70">Thank you for your purchase</p>
        </div>

        <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
            <div class="p-8">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-500/20 rounded-full mb-4">
                        <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Order Confirmed</h3>
                    <p class="text-white/70">Your order has been successfully processed.</p>
                </div>

                <div class="bg-black/25 rounded-xl p-6 mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-lg font-semibold mb-3">Order Details</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-white/70">Order Number:</span>
                                    <span class="font-semibold">{{ $order->order_number }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Date:</span>
                                    <span>{{ $order->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Status:</span>
                                    <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded-full text-sm">{{ ucfirst($order->status) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Payment Method:</span>
                                    <span>Credit Card (Stripe)</span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-3">Order Summary</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-white/70">Items:</span>
                                    <span>{{ $order->items->sum('quantity') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Subtotal:</span>
                                    <span>₱{{ number_format($order->total_amount, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Shipping:</span>
                                    <span>₱0.00</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold pt-2 border-t border-white/20">
                                    <span>Total:</span>
                                    <span>₱{{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <h4 class="text-lg font-semibold mb-4">Order Items</h4>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-center justify-between bg-white/5 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="h-12 w-16 flex-shrink-0 overflow-hidden rounded-lg">
                                    <img src="{{ strpos($item->motorcycle->image, 'http') === 0 ? $item->motorcycle->image : asset('storage/' . $item->motorcycle->image) }}"
                                         alt="{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}"
                                         class="h-full w-full object-cover">
                                </div>
                                <div class="ml-4">
                                    <h5 class="font-semibold">{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}</h5>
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
                </div>

        <div class="text-center">
            <div class="mb-6 p-4 bg-green-500/10 border border-green-500/20 rounded-xl">
                <p class="text-white/70 mb-2">🎉 Payment Successful! Redirecting to dashboard in <span id="countdown">5</span> seconds...</p>
                <p class="text-sm text-green-300/70">A confirmation email has been sent to your email address.</p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('dashboard') }}" 
                   class="px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 transition font-semibold">
                    Go to Dashboard Now
                </a>
                <a href="{{ route('orders.show', $order) }}" 
                   class="px-6 py-3 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">
                    View Order Details
                </a>
                <a href="{{ route('orders.index') }}" 
                   class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold">
                    View All Orders
                </a>
                <a href="{{ route('motorcycles.index') }}" 
                   class="px-6 py-3 rounded-lg bg-red-600 hover:bg-red-700 transition font-semibold">
                    Continue Shopping
                </a>
            </div>
        </div>

        <script>
            // Auto-redirect countdown
            let seconds = 5;
            const countdownElement = document.getElementById('countdown');
            const countdownInterval = setInterval(() => {
                seconds--;
                countdownElement.textContent = seconds;
                
                if (seconds <= 0) {
                    clearInterval(countdownInterval);
                    window.location.href = "{{ route('dashboard') }}";
                }
            }, 1000);
            
            // Manual redirect button
            document.querySelector('a[href="{{ route('dashboard') }}"]').addEventListener('click', function(e) {
                e.preventDefault();
                clearInterval(countdownInterval);
                window.location.href = "{{ route('dashboard') }}";
            });
        </script>
            </div>
        </div>
    </div>
</div>
@endsection
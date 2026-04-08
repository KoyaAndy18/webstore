@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold">
                    @if($status === 'pending') ⏳ Pending Orders
                    @elseif($status === 'processing') 🚚 Orders To Ship
                    @elseif($status === 'completed') ✅ Completed Orders
                    @elseif($status === 'cancelled_refunded') ❌ Cancelled/Returned Orders
                    @else 📦 All Orders
                    @endif
                </h2>
                <p class="text-sm text-red-100/70">
                    @if($status === 'pending') Orders awaiting payment or confirmation
                    @elseif($status === 'processing') Orders being prepared for shipment
                    @elseif($status === 'completed') Successfully delivered orders
                    @elseif($status === 'cancelled_refunded') Cancelled or refunded orders
                    @else View your complete purchase history
                    @endif
                </p>
            </div>
            
            <a href="{{ route('dashboard') }}" 
               class="px-5 py-2 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('orders.index') }}" 
               class="px-4 py-2 rounded-lg {{ !$status ? 'bg-white/20 border border-white/30' : 'bg-white/10 border border-white/20 hover:bg-white/15' }} transition font-semibold">
                All Orders
            </a>
            <a href="{{ route('orders.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-lg {{ $status === 'pending' ? 'bg-yellow-500/20 border border-yellow-500/30' : 'bg-white/10 border border-white/20 hover:bg-white/15' }} transition font-semibold">
                ⏳ Pending
            </a>
            <a href="{{ route('orders.index', ['status' => 'processing']) }}" 
               class="px-4 py-2 rounded-lg {{ $status === 'processing' ? 'bg-blue-500/20 border border-blue-500/30' : 'bg-white/10 border border-white/20 hover:bg-white/15' }} transition font-semibold">
                🚚 To Ship
            </a>
            <a href="{{ route('orders.index', ['status' => 'completed']) }}" 
               class="px-4 py-2 rounded-lg {{ $status === 'completed' ? 'bg-green-500/20 border border-green-500/30' : 'bg-white/10 border border-white/20 hover:bg-white/15' }} transition font-semibold">
                ✅ Completed
            </a>
            <a href="{{ route('orders.index', ['status' => 'cancelled_refunded']) }}" 
               class="px-4 py-2 rounded-lg {{ $status === 'cancelled_refunded' ? 'bg-red-500/20 border border-red-500/30' : 'bg-white/10 border border-white/20 hover:bg-white/15' }} transition font-semibold">
                ❌ Cancelled/Returned
            </a>
        </div>

        @if($orders->count() > 0)
            <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-white/20">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Order #</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Date</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Items</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Total</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Status</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-red-200">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr class="border-b border-white/10 hover:bg-white/5">
                                    <td class="py-4 px-4">
                                        <span class="font-semibold">{{ $order->order_number }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="py-4 px-4">
                                        {{ $order->items->sum('quantity') }} item(s)
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="font-bold">₱{{ number_format($order->total_amount, 2) }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-500/20 text-yellow-300',
                                                'processing' => 'bg-blue-500/20 text-blue-300',
                                                'completed' => 'bg-green-500/20 text-green-300',
                                                'cancelled' => 'bg-red-500/20 text-red-300',
                                                'refunded' => 'bg-purple-500/20 text-purple-300',
                                            ];
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-500/20 text-gray-300' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <a href="{{ route('orders.show', $order) }}" 
                                           class="px-3 py-1 bg-white/20 hover:bg-white/30 rounded text-sm transition">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden text-center py-16">
                <div class="text-6xl mb-4">📦</div>
                <h3 class="text-2xl font-bold mb-2">No orders yet</h3>
                <p class="text-white/70 mb-6">Start shopping to see your orders here!</p>
                <a href="{{ route('motorcycles.index') }}" 
                   class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-lg">
                    Browse Motorcycles
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
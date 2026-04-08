<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl sm:text-4xl font-extrabold">📊 Order Dashboard</h2>
                <p class="text-sm text-red-100/70">Manage and track your orders</p>
            </div>

            {{-- Order Statistics --}}
            @php
                $stats = app(\App\Http\Controllers\OrderController::class)->statistics();
            @endphp
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
                <div class="bg-white/10 border border-white/20 rounded-2xl shadow-xl backdrop-blur-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-red-200/80 mb-1">Total Orders</p>
                            <p class="text-3xl font-bold">{{ $stats['all'] }}</p>
                        </div>
                        <div class="text-3xl">📦</div>
                    </div>
                </div>
                
                <div class="bg-white/10 border border-white/20 rounded-2xl shadow-xl backdrop-blur-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-yellow-300/80 mb-1">Pending</p>
                            <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
                        </div>
                        <div class="text-3xl">⏳</div>
                    </div>
                </div>
                
                <div class="bg-white/10 border border-white/20 rounded-2xl shadow-xl backdrop-blur-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-blue-300/80 mb-1">To Ship</p>
                            <p class="text-3xl font-bold">{{ $stats['processing'] }}</p>
                        </div>
                        <div class="text-3xl">🚚</div>
                    </div>
                </div>
                
                <div class="bg-white/10 border border-white/20 rounded-2xl shadow-xl backdrop-blur-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-green-300/80 mb-1">Completed</p>
                            <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
                        </div>
                        <div class="text-3xl">✅</div>
                    </div>
                </div>
                
                <div class="bg-white/10 border border-white/20 rounded-2xl shadow-xl backdrop-blur-md p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-red-300/80 mb-1">Cancelled/Returned</p>
                            <p class="text-3xl font-bold">{{ $stats['cancelled_refunded'] }}</p>
                        </div>
                        <div class="text-3xl">❌</div>
                    </div>
                </div>
            </div>

            {{-- Order Filter Cards --}}
            <div class="mb-10">
                <h3 class="text-2xl font-bold mb-6">View Orders by Status</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {{-- All Orders Card --}}
                    <a href="{{ route('orders.index') }}" 
                       class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden hover:bg-white/15 hover:scale-[1.02] transition-all duration-300">
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-5xl">📦</div>
                                <div class="text-right">
                                    <div class="text-3xl font-bold">{{ $stats['all'] }}</div>
                                    <div class="text-sm text-red-200/70">orders</div>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-2">All Orders</h4>
                            <p class="text-sm text-white/70">View all your orders regardless of status</p>
                        </div>
                    </a>
                    
                    {{-- Pending Orders Card --}}
                    <a href="{{ route('orders.index', ['status' => 'pending']) }}" 
                       class="bg-yellow-500/10 border border-yellow-500/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden hover:bg-yellow-500/15 hover:scale-[1.02] transition-all duration-300">
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-5xl">⏳</div>
                                <div class="text-right">
                                    <div class="text-3xl font-bold">{{ $stats['pending'] }}</div>
                                    <div class="text-sm text-yellow-300/70">orders</div>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Pending Orders</h4>
                            <p class="text-sm text-white/70">Orders awaiting payment or confirmation</p>
                        </div>
                    </a>
                    
                    {{-- To Ship Card --}}
                    <a href="{{ route('orders.index', ['status' => 'processing']) }}" 
                       class="bg-blue-500/10 border border-blue-500/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden hover:bg-blue-500/15 hover:scale-[1.02] transition-all duration-300">
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-5xl">🚚</div>
                                <div class="text-right">
                                    <div class="text-3xl font-bold">{{ $stats['processing'] }}</div>
                                    <div class="text-sm text-blue-300/70">orders</div>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-2">To Ship</h4>
                            <p class="text-sm text-white/70">Orders being prepared for shipment</p>
                        </div>
                    </a>
                    
                    {{-- Completed Orders Card --}}
                    <a href="{{ route('orders.index', ['status' => 'completed']) }}" 
                       class="bg-green-500/10 border border-green-500/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden hover:bg-green-500/15 hover:scale-[1.02] transition-all duration-300">
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-5xl">✅</div>
                                <div class="text-right">
                                    <div class="text-3xl font-bold">{{ $stats['completed'] }}</div>
                                    <div class="text-sm text-green-300/70">orders</div>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Completed Orders</h4>
                            <p class="text-sm text-white/70">Successfully delivered orders</p>
                        </div>
                    </a>
                    
                    {{-- Cancelled/Returned Card --}}
                    <a href="{{ route('orders.index', ['status' => 'cancelled_refunded']) }}" 
                       class="bg-red-500/10 border border-red-500/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden hover:bg-red-500/15 hover:scale-[1.02] transition-all duration-300">
                        <div class="p-8">
                            <div class="flex items-center justify-between mb-4">
                                <div class="text-5xl">❌</div>
                                <div class="text-right">
                                    <div class="text-3xl font-bold">{{ $stats['cancelled_refunded'] }}</div>
                                    <div class="text-sm text-red-300/70">orders</div>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Cancelled/Returned</h4>
                            <p class="text-sm text-white/70">Cancelled or refunded orders</p>
                        </div>
                    </a>
                    
                    {{-- Quick Actions Card --}}
                    <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
                        <div class="p-8">
                            <div class="text-5xl mb-4">⚡</div>
                            <h4 class="text-xl font-bold mb-4">Quick Actions</h4>
                            <div class="space-y-3">
                                <a href="{{ route('motorcycles.index') }}" 
                                   class="block w-full px-4 py-3 bg-white/15 border border-white/25 rounded-lg text-center hover:bg-white/30 transition font-semibold">
                                    Continue Shopping
                                </a>
                                <a href="{{ route('cart.view') }}" 
                                   class="block w-full px-4 py-3 bg-green-600/80 hover:bg-green-700 rounded-lg text-center transition font-semibold">
                                    View Cart
                                </a>
                                <a href="{{ route('orders.index') }}" 
                                   class="block w-full px-4 py-3 bg-blue-600/80 hover:bg-blue-700 rounded-lg text-center transition font-semibold">
                                    Order History
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Orders Preview --}}
            @php
                $recentOrders = Auth::user()->orders()->with('items.motorcycle')->latest()->take(3)->get();
            @endphp
            
            @if($recentOrders->count() > 0)
                <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold">Recent Orders</h3>
                            <a href="{{ route('orders.index') }}" 
                               class="px-4 py-2 bg-white/15 border border-white/25 rounded-lg text-sm hover:bg-white/30 transition font-semibold">
                                View All
                            </a>
                        </div>
                        
                        <div class="space-y-4">
                            @foreach($recentOrders as $order)
                                <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg border border-white/10">
                                    <div class="flex items-center">
                                        <div class="text-2xl mr-4">
                                            @if($order->status === 'pending') ⏳
                                            @elseif($order->status === 'processing') 🚚
                                            @elseif($order->status === 'completed') ✅
                                            @elseif(in_array($order->status, ['cancelled', 'refunded'])) ❌
                                            @else 📦
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-semibold">{{ $order->order_number }}</h4>
                                            <p class="text-sm text-white/70">{{ $order->created_at->format('M d, Y') }} • {{ $order->items->sum('quantity') }} item(s)</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold">₱{{ number_format($order->total_amount, 2) }}</div>
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-500/20 text-yellow-300',
                                                'processing' => 'bg-blue-500/20 text-blue-300',
                                                'completed' => 'bg-green-500/20 text-green-300',
                                                'cancelled' => 'bg-red-500/20 text-red-300',
                                                'refunded' => 'bg-purple-500/20 text-purple-300',
                                            ];
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-500/20 text-gray-300' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

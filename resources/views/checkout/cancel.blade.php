@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <div class="text-6xl mb-4">😔</div>
            <h2 class="text-3xl sm:text-4xl font-extrabold">Payment Cancelled</h2>
            <p class="text-sm text-red-100/70">Your payment was not completed</p>
        </div>

        <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
            <div class="p-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-500/20 rounded-full mb-4">
                    <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-bold mb-4">Payment Not Processed</h3>
                
                <div class="max-w-2xl mx-auto mb-8">
                    <p class="text-white/70 mb-4">
                        Your payment was cancelled or could not be processed. No charges have been made to your account.
                    </p>
                    
                    <div class="bg-black/25 rounded-xl p-6 text-left">
                        <h4 class="text-lg font-semibold mb-3">Possible reasons:</h4>
                        <ul class="space-y-2">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-400 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span>You cancelled the payment process</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-400 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span>Your card was declined or has insufficient funds</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-400 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span>There was a technical issue with the payment processor</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-yellow-400 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span>The payment session timed out</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-white/70 mb-6">Your items are still in your cart. You can try again or contact support if you need assistance.</p>
                    
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('checkout') }}" 
                           class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold">
                            Try Again
                        </a>
                        <a href="{{ route('cart.view') }}" 
                           class="px-6 py-3 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">
                            View Cart
                        </a>
                        <a href="{{ route('motorcycles.index') }}" 
                           class="px-6 py-3 rounded-lg bg-red-600 hover:bg-red-700 transition font-semibold">
                            Continue Shopping
                        </a>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-white/20">
                        <p class="text-white/70 mb-2">Need help with your payment?</p>
                        <a href="mailto:support@webstore.com" class="text-red-300 hover:text-red-200 font-semibold">
                            Contact Support →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
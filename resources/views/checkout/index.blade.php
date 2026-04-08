@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f87171,_#ef4444_25%,_#b91c1c_80%,_#7f1d1d_100%)] text-white py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-3xl sm:text-4xl font-extrabold">💳 Checkout</h2>
            <p class="text-sm text-red-100/70">Complete your purchase securely</p>
        </div>

        {{-- Flash Messages --}}
        @if(session('error') || session('success'))
        <div id="flash-message" class="mb-6 animate-fade-in">
            @if(session('error'))
            <div class="flex items-center justify-between bg-red-500/10 border border-red-500/20 text-red-300 p-4 rounded-xl">
                <div class="flex items-center">
                    <span class="text-xl mr-3">❌</span>
                    <div>
                        <p class="font-semibold">{{ session('error') }}</p>
                    </div>
                </div>
                <button onclick="dismissMessage()" class="text-red-400 hover:text-red-300 text-lg">✕</button>
            </div>
            @endif
            
            @if(session('success'))
            <div class="flex items-center justify-between bg-green-500/10 border border-green-500/20 text-green-300 p-4 rounded-xl">
                <div class="flex items-center">
                    <span class="text-xl mr-3">✅</span>
                    <div>
                        <p class="font-semibold">{{ session('success') }}</p>
                    </div>
                </div>
                <button onclick="dismissMessage()" class="text-green-400 hover:text-green-300 text-lg">✕</button>
            </div>
            @endif
        </div>

        <script>
            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                dismissMessage();
            }, 5000);
            
            function dismissMessage() {
                const message = document.getElementById('flash-message');
                if (message) {
                    message.style.opacity = '0';
                    message.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        message.remove();
                    }, 500);
                }
            }
        </script>
        @endif

        @if($cart && $cart->items->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Order Summary --}}
                <div class="lg:col-span-2">
                    <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden mb-6">
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-4">Order Summary</h3>
                            
                            <div class="space-y-4">
                                @foreach($cart->items as $item)
                                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                                    <div class="flex items-center">
                                        <div class="h-16 w-24 flex-shrink-0 overflow-hidden rounded-lg">
                                            <img src="{{ strpos($item->motorcycle->image, 'http') === 0 ? $item->motorcycle->image : asset('storage/' . $item->motorcycle->image) }}"
                                                 alt="{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}"
                                                 class="h-full w-full object-cover">
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="font-semibold">{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}</h4>
                                            <p class="text-sm text-white/70">Quantity: {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-semibold">₱{{ number_format($item->price, 2) }} each</div>
                                        <div class="font-bold">₱{{ number_format($item->subtotal, 2) }}</div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-6 pt-6 border-t border-white/20">
                                <div class="flex justify-between text-lg mb-2">
                                    <span>Subtotal:</span>
                                    <span>₱{{ number_format($cart->total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-lg mb-2">
                                    <span>Shipping:</span>
                                    <span>₱0.00</span>
                                </div>
                                <div class="flex justify-between text-2xl font-bold mt-4 pt-4 border-t border-white/20">
                                    <span>Total:</span>
                                    <span>₱{{ number_format($cart->total, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Billing Information --}}
                    <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-4">Billing Information</h3>
                            
                            <form id="payment-form" action="{{ route('process.payment') }}" method="POST">
                                @csrf
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label class="block text-sm font-medium mb-2">Full Name</label>
                                        <input type="text" 
                                               name="name" 
                                               value="{{ old('name', auth()->user()->name) }}"
                                               class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white @error('name') border-red-500 @enderror"
                                               required>
                                        @error('name')
                                            <div class="text-red-300 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-2">Email</label>
                                        <input type="email" 
                                               name="email" 
                                               value="{{ old('email', auth()->user()->email) }}"
                                               class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white @error('email') border-red-500 @enderror"
                                               required>
                                        @error('email')
                                            <div class="text-red-300 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-6">
                                    <label class="block text-sm font-medium mb-2">Address</label>
                                    <textarea name="address" 
                                              rows="3"
                                              class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white @error('address') border-red-500 @enderror"
                                              placeholder="Enter your shipping address"
                                              required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <div class="text-red-300 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-6">
                                    <h4 class="text-lg font-semibold mb-3">Payment Details</h4>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label class="block text-sm font-medium mb-2">Card Number</label>
                                            <input type="text" 
                                                   id="card-number" 
                                                   class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white"
                                                   placeholder="4242 4242 4242 4242"
                                                   maxlength="19"
                                                   required>
                                            <div id="card-number-errors" class="text-red-300 text-sm mt-1"></div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium mb-2">Cardholder Name</label>
                                            <input type="text" 
                                                   id="cardholder-name" 
                                                   class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white"
                                                   placeholder="John Doe"
                                                   value="{{ old('cardholder_name', auth()->user()->name) }}"
                                                   required>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <label class="block text-sm font-medium mb-2">Expiration Month</label>
                                            <select id="card-exp-month" 
                                                    class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white" required>
                                                <option value="">Month</option>
                                                @for($i = 1; $i <= 12; $i++)
                                                    <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium mb-2">Expiration Year</label>
                                            <select id="card-exp-year" 
                                                    class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white" required>
                                                <option value="">Year</option>
                                                @for($i = date('Y'); $i <= date('Y') + 10; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium mb-2">CVC</label>
                                            <input type="text" 
                                                   id="card-cvc" 
                                                   class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white"
                                                   placeholder="123"
                                                   maxlength="4"
                                                   required>
                                            <div id="card-cvc-errors" class="text-red-300 text-sm mt-1"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium mb-2">Billing ZIP Code</label>
                                        <input type="text" 
                                               id="card-zip" 
                                               class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white"
                                               placeholder="12345"
                                               maxlength="10">
                                    </div>
                                    
                                    <div id="card-errors" class="text-red-300 text-sm mt-2" role="alert"></div>
                                    
                                    <div class="text-xs text-white/50 mt-4">
                                        <p>🔒 Your card details are secured by Stripe. We never store your card information.</p>
                                        <p class="mt-1">Test Card: 4242 4242 4242 4242 | Exp: 12/34 | CVC: 123 | ZIP: 12345</p>
                                    </div>
                                </div>

                                <div class="flex items-center mb-6">
                                    <input type="checkbox" id="terms" name="terms" class="mr-2" value="1" required>
                                    <label for="terms" class="text-sm">
                                        I agree to the <a href="#" class="text-red-300 hover:text-red-200">Terms of Service</a> and <a href="#" class="text-red-300 hover:text-red-200">Privacy Policy</a>
                                    </label>
                                    @error('terms')
                                        <div class="text-red-300 text-sm mt-1 ml-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="flex justify-between items-center">
                                    <a href="{{ route('cart.view') }}" 
                                       class="px-5 py-2 rounded-lg bg-white/15 border border-white/25 text-white hover:bg-white/30 transition font-semibold">
                                        ← Back to Cart
                                    </a>
                                    
                                    <button type="submit" 
                                            id="submit-button"
                                            class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-lg disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span id="button-text">Pay ₱{{ number_format($cart->total, 2) }}</span>
                                        <span id="spinner" class="hidden ml-2">⏳</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Order Total & Actions --}}
                <div class="lg:col-span-1">
                    <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden sticky top-6">
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-4">Order Total</h3>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between">
                                    <span>Subtotal:</span>
                                    <span>₱{{ number_format($cart->total, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Shipping:</span>
                                    <span>₱0.00</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold pt-3 border-t border-white/20">
                                    <span>Total:</span>
                                    <span>₱{{ number_format($cart->total, 2) }}</span>
                                </div>
                            </div>

                            <div class="text-sm text-white/70 mb-6">
                                <p class="mb-2">🔒 Secure payment powered by Stripe</p>
                                <p class="mb-2">✅ 30-day money-back guarantee</p>
                                <p>📦 Free shipping on all orders</p>
                            </div>

                            <div class="text-center">
                                <div class="text-xs text-white/50 mb-4">
                                    Test Card: 4242 4242 4242 4242<br>
                                    Exp: 12/34 | CVC: 123 | ZIP: 12345
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white/10 border border-white/20 rounded-3xl shadow-2xl backdrop-blur-md overflow-hidden text-center py-16">
                <div class="text-6xl mb-4">🛒</div>
                <h3 class="text-2xl font-bold mb-2">Your cart is empty</h3>
                <p class="text-white/70 mb-6">Add some motorcycles to your cart to checkout!</p>
                <a href="{{ route('motorcycles.index') }}" 
                   class="px-6 py-3 rounded-lg bg-green-600 hover:bg-green-700 transition font-semibold text-lg">
                    Browse Motorcycles
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    console.log('Checkout script started - DOM may not be ready yet');
    
    // Wait for DOM to be fully loaded before setting up event handlers
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM fully loaded - setting up payment form');
        
        // Use STRIPE_KEY from .env directly since config('cashier.key') might not be set
        const stripeKey = '{{ env("STRIPE_KEY") }}';
        console.log('Stripe Key:', stripeKey ? 'Loaded' : 'MISSING!');
        
        if (!stripeKey) {
            console.error('STRIPE_KEY is missing! Check your .env file.');
            alert('Payment system configuration error. Please contact support.');
        }
        
        let stripe = null;
        let stripeLoaded = false;
        
        // Try to initialize Stripe
        try {
            if (typeof Stripe === 'function') {
                stripe = Stripe(stripeKey);
                stripeLoaded = true;
                console.log('Stripe library loaded successfully');
            } else {
                console.error('Stripe library not loaded - check network or Stripe.js script');
                alert('Payment system error: Stripe library failed to load. Please refresh the page.');
            }
        } catch (stripeError) {
            console.error('Stripe initialization error:', stripeError);
            stripeLoaded = false;
        }
        
        const form = document.getElementById('payment-form');
        const submitButton = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const spinner = document.getElementById('spinner');
        const cardErrors = document.getElementById('card-errors');
        
        // Debug: Log form elements
        console.log('Form element:', form);
        console.log('Submit button:', submitButton);
        console.log('Button text:', buttonText);
        console.log('Spinner:', spinner);
        
        if (!form) {
            console.error('Payment form not found! Check HTML ID "payment-form"');
            return;
        }
        
        if (!submitButton) {
            console.error('Submit button not found! Check HTML ID "submit-button"');
            return;
        }
        
        // Format card number with spaces
        const cardNumberInput = document.getElementById('card-number');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
                let formatted = '';
                for (let i = 0; i < value.length; i++) {
                    if (i > 0 && i % 4 === 0) formatted += ' ';
                    formatted += value[i];
                }
                e.target.value = formatted.substring(0, 19);
            });
        }
        
        // Format CVC (numbers only)
        const cardCvcInput = document.getElementById('card-cvc');
        if (cardCvcInput) {
            cardCvcInput.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/[^0-9]/g, '').substring(0, 4);
            });
        }
        
        // Format ZIP code
        const cardZipInput = document.getElementById('card-zip');
        if (cardZipInput) {
            cardZipInput.addEventListener('input', function(e) {
                e.target.value = e.target.value.substring(0, 10);
            });
        }
        
        // Validate card number
        function validateCardNumber(number) {
            const cleaned = number.replace(/\s+/g, '');
            return cleaned.length >= 13 && cleaned.length <= 19 && /^\d+$/.test(cleaned);
        }
        
        // Validate expiration date
        function validateExpirationDate(month, year) {
            if (!month || !year) return false;
            
            const currentYear = new Date().getFullYear();
            const currentMonth = new Date().getMonth() + 1;
            
            if (year < currentYear) return false;
            if (year == currentYear && month < currentMonth) return false;
            
            return true;
        }
        
        // Validate CVC
        function validateCVC(cvc) {
            return cvc.length >= 3 && cvc.length <= 4 && /^\d+$/.test(cvc);
        }
        
        // Form submission handler
        async function handleFormSubmit(event) {
            console.log('Form submit event triggered');
            event.preventDefault();
            console.log('Default prevented');
            
            // Get form values
            const cardNumber = document.getElementById('card-number').value.replace(/\s+/g, '');
            const cardholderName = document.getElementById('cardholder-name').value;
            const expMonth = document.getElementById('card-exp-month').value;
            const expYear = document.getElementById('card-exp-year').value;
            const cvc = document.getElementById('card-cvc').value;
            const zip = document.getElementById('card-zip').value;
            
            console.log('Card number:', cardNumber ? 'Provided' : 'Missing');
            console.log('Expiration:', expMonth, '/', expYear);
            console.log('CVC:', cvc ? 'Provided' : 'Missing');
            
            // Clear previous errors
            document.getElementById('card-number-errors').textContent = '';
            document.getElementById('card-cvc-errors').textContent = '';
            if (cardErrors) cardErrors.textContent = '';
            
            // Validate form
            let isValid = true;
            
            if (!validateCardNumber(cardNumber)) {
                document.getElementById('card-number-errors').textContent = 'Please enter a valid card number';
                console.error('Invalid card number');
                isValid = false;
            }
            
            if (!validateExpirationDate(expMonth, expYear)) {
                if (cardErrors) cardErrors.textContent = 'Please enter a valid expiration date';
                console.error('Invalid expiration date');
                isValid = false;
            }
            
            if (!validateCVC(cvc)) {
                document.getElementById('card-cvc-errors').textContent = 'Please enter a valid CVC';
                console.error('Invalid CVC');
                isValid = false;
            }
            
            if (!isValid) {
                console.log('Form validation failed');
                return;
            }
            
            console.log('Form validation passed');
            
            // Disable the submit button
            submitButton.disabled = true;
            buttonText.textContent = 'Processing...';
            spinner.classList.remove('hidden');
            console.log('Button disabled, showing spinner');
            
            // If Stripe failed to load, show error and re-enable button
            if (!stripeLoaded || !stripe) {
                console.error('Stripe not available - cannot process payment');
                if (cardErrors) cardErrors.textContent = 'Payment system error. Please refresh and try again.';
                submitButton.disabled = false;
                buttonText.textContent = `Pay ₱{{ number_format($cart->total, 2) }}`;
                spinner.classList.add('hidden');
                return;
            }
            
            try {
                console.log('Creating Stripe token...');
                // Create Stripe token from card details
                const { token, error } = await stripe.createToken('card', {
                    number: cardNumber,
                    exp_month: expMonth,
                    exp_year: expYear,
                    cvc: cvc,
                    name: cardholderName,
                    address_zip: zip,
                });
                
                if (error) {
                    console.error('Stripe token error:', error);
                    if (cardErrors) cardErrors.textContent = error.message;
                    submitButton.disabled = false;
                    buttonText.textContent = `Pay ₱{{ number_format($cart->total, 2) }}`;
                    spinner.classList.add('hidden');
                } else {
                    console.log('Stripe token created:', token.id);
                    // Add token to form
                    const hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    hiddenInput.setAttribute('name', 'stripe_token');
                    hiddenInput.setAttribute('value', token.id);
                    form.appendChild(hiddenInput);
                    
                    console.log('Submitting form with token...');
                    // Submit the form
                    form.submit();
                }
            } catch (error) {
                console.error('Unexpected error:', error);
                if (cardErrors) cardErrors.textContent = 'An error occurred. Please try again.';
                submitButton.disabled = false;
                buttonText.textContent = `Pay ₱{{ number_format($cart->total, 2) }}`;
                spinner.classList.add('hidden');
            }
        }
        
        // Attach event listener to form
        form.addEventListener('submit', handleFormSubmit);
        
        console.log('Payment form handler initialized successfully');
        console.log('Form:', form);
        console.log('Submit button:', submitButton);
    });
    
    // Log that script loaded (even before DOM ready)
    console.log('Checkout script loaded - waiting for DOM');
</script>
@endpush
@endsection
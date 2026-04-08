<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Mail\OrderConfirmationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Cashier\Cashier;
use Stripe\Exception\CardException;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function checkout()
    {
        $user = Auth::user();
        $cart = $user->getOrCreateCart();
        
        // Load cart items with motorcycle details
        $cart->load('items.motorcycle');
        
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.view')->with('error', 'Your cart is empty!');
        }
        
        return view('checkout.index', compact('cart'));
    }

    /**
     * Process the payment and create an order.
     */
    public function processPayment(Request $request)
    {
        $user = Auth::user();
        $cart = $user->getOrCreateCart();
        $cart->load('items.motorcycle');
        
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.view')->with('error', 'Your cart is empty!');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required|string',
            'stripe_token' => 'required|string',
            'terms' => 'required|accepted',
        ]);
        
        try {
            // Create or retrieve Stripe customer
            if (!$user->stripe_id) {
                $user->createAsStripeCustomer();
            }
            
            // Create payment using token
            $payment = $user->charge(
                $cart->total * 100, // Convert to cents
                $request->stripe_token,
                [
                    'description' => 'Motorcycle Purchase - Order #' . uniqid(),
                    'metadata' => [
                        'user_id' => $user->id,
                        'cart_id' => $cart->id,
                    ],
                ]
            );
            
            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $cart->total,
                'status' => 'completed',
                'stripe_payment_id' => $payment->id,
                'stripe_customer_id' => $user->stripe_id,
                'billing_details' => [
                    'name' => $request->name,
                    'email' => $request->email,
                    'address' => $request->address,
                ],
            ]);
            
            // Create order items
            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'motorcycle_id' => $cartItem->motorcycle_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->price,
                    'subtotal' => $cartItem->subtotal,
                ]);
            }
            
            // Clear the cart
            $cart->items()->delete();
            
            // Send order confirmation email
            try {
                Mail::to($request->email)->send(new OrderConfirmationMail($order));
            } catch (\Exception $e) {
                // Log email error but don't fail the order
                \Log::error('Failed to send order confirmation email: ' . $e->getMessage());
            }
            
            // Redirect to success page
            return redirect()->route('payment.success', $order);
            
        } catch (\Stripe\Exception\CardException $e) {
            // Handle specific card errors
            $error = $e->getError();
            $errorType = $error->type ?? 'card_error';
            $errorMessage = $error->message ?? 'Your card was declined.';
            
            // Map Stripe error codes to user-friendly messages
            $errorMessages = [
                'card_declined' => '❌ Payment Failed: Your card was declined by your bank.',
                'expired_card' => '❌ Payment Failed: Your card has expired. Please use a different card.',
                'incorrect_cvc' => '❌ Payment Failed: The CVC code is incorrect. Please check and try again.',
                'incorrect_number' => '❌ Payment Failed: Invalid card number. Please check your card details.',
                'invalid_cvc' => '❌ Payment Failed: Invalid CVC code. Please check and try again.',
                'invalid_expiry_month' => '❌ Payment Failed: Invalid expiration month.',
                'invalid_expiry_year' => '❌ Payment Failed: Invalid expiration year.',
                'invalid_number' => '❌ Payment Failed: Invalid card number.',
                'insufficient_funds' => '❌ Payment Failed: Insufficient funds. Please use a different payment method.',
                'processing_error' => '❌ Payment Failed: There was an error processing your payment. Please try again.',
            ];
            
            $userMessage = $errorMessages[$error->code ?? 'card_declined'] ?? "❌ Payment Failed: {$errorMessage}";
            return redirect()->back()->with('error', $userMessage)->withInput();
            
        } catch (\Stripe\Exception\RateLimitException $e) {
            return redirect()->back()->with('error', '❌ Payment Failed: Too many requests. Please try again later.')->withInput();
            
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            return redirect()->back()->with('error', '❌ Payment Failed: Invalid request. Please check your information and try again.')->withInput();
            
        } catch (\Stripe\Exception\AuthenticationException $e) {
            return redirect()->back()->with('error', '❌ Payment Failed: Authentication error. Please try again.')->withInput();
            
        } catch (\Stripe\Exception\ApiConnectionException $e) {
            return redirect()->back()->with('error', '❌ Payment Failed: Network error. Please check your connection and try again.')->withInput();
            
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return redirect()->back()->with('error', '❌ Payment Failed: Stripe API error. Please try again.')->withInput();
            
        } catch (\Exception $e) {
            \Log::error('Payment processing error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', '❌ Payment Failed: An unexpected error occurred. Please try again or contact support.')->withInput();
        }
    }

    /**
     * Display payment success page.
     */
    public function paymentSuccess(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('checkout.success', compact('order'));
    }

    /**
     * Display payment cancellation page.
     */
    public function paymentCancel()
    {
        return view('checkout.cancel');
    }
}

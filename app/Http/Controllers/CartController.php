<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the user's shopping cart.
     */
    public function viewCart()
    {
        $user = Auth::user();
        $cart = $user->getOrCreateCart();
        
        // Load cart items with motorcycle details
        $cart->load('items.motorcycle');
        
        return view('cart.index', compact('cart'));
    }

    /**
     * Add a motorcycle to the cart.
     */
    public function addToCart(Motorcycle $motorcycle)
    {
        $user = Auth::user();
        $cart = $user->getOrCreateCart();
        
        // Check if motorcycle is available
        if (!$motorcycle->is_available) {
            return redirect()->back()->with('error', 'This motorcycle is not available for purchase.');
        }
        
        // Check if item already exists in cart
        $existingItem = $cart->items()->where('motorcycle_id', $motorcycle->id)->first();
        
        if ($existingItem) {
            // Update quantity if item exists
            $existingItem->update([
                'quantity' => $existingItem->quantity + 1,
            ]);
        } else {
            // Add new item to cart
            CartItem::create([
                'cart_id' => $cart->id,
                'motorcycle_id' => $motorcycle->id,
                'quantity' => 1,
                'price' => $motorcycle->price,
            ]);
        }
        
        return redirect()->route('cart.view')->with('success', 'Motorcycle added to cart!');
    }

    /**
     * Update cart item quantity.
     */
    public function updateCart(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);
        
        // Ensure the cart item belongs to the authenticated user
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }
        
        $cartItem->update([
            'quantity' => $request->quantity,
        ]);
        
        return redirect()->route('cart.view')->with('success', 'Cart updated!');
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(CartItem $cartItem)
    {
        // Ensure the cart item belongs to the authenticated user
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }
        
        $cartItem->delete();
        
        return redirect()->route('cart.view')->with('success', 'Item removed from cart!');
    }

    /**
     * Clear all items from the cart.
     */
    public function clearCart()
    {
        $user = Auth::user();
        
        if ($user->cart) {
            $user->cart->items()->delete();
        }
        
        return redirect()->route('cart.view')->with('success', 'Cart cleared!');
    }
}

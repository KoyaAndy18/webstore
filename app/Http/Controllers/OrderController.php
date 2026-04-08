<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the user's orders.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');
        
        $query = $user->orders()->with('items.motorcycle');
        
        if ($status) {
            // Handle special cases
            if ($status === 'cancelled_refunded') {
                $query->whereIn('status', ['cancelled', 'refunded']);
            } else {
                $query->where('status', $status);
            }
        }
        
        $orders = $query->latest()->paginate(10);
        
        return view('orders.index', compact('orders', 'status'));
    }
    
    /**
     * Get order statistics for the dashboard.
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'all' => $user->orders()->count(),
            'pending' => $user->orders()->where('status', 'pending')->count(),
            'processing' => $user->orders()->where('status', 'processing')->count(),
            'completed' => $user->orders()->where('status', 'completed')->count(),
            'cancelled_refunded' => $user->orders()->whereIn('status', ['cancelled', 'refunded'])->count(),
        ];
        
        return $stats;
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load('items.motorcycle');
        
        return view('orders.show', compact('order'));
    }
}

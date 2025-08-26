<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
   public function index()
{
    $orders = \App\Models\Order::with('items.food')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

    return view('orders.index', compact('orders'));
}


    public function store()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('food')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $cartItems->sum(fn($i) => $i->food->price * $i->quantity),
            'status' => 'pending'
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'food_id' => $item->food_id,
                'quantity' => $item->quantity,
                'price' => $item->food->price,
            ]);
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }

    public function show(Order $order)
    {
        $order->load('items.food');
        return view('orders.show', compact('order'));
    }
}

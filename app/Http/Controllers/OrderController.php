<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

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


public function store(Request $request)
{
    $cartItems = Cart::with('food')->where('user_id', Auth::id())->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
    }

    // Calculate total price
    $total = $cartItems->sum(function ($item) {
        return $item->food->price * $item->quantity;
    });

    // Create order including total_price
    $order = Order::create([
        'user_id' => Auth::id(),
        'status' => 'placed',
        'total_price' => $total,   // ✅ Add this line
    ]);

    foreach ($cartItems as $item) {
        $order->items()->create([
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

public function download(Order $order)
{
    $pdf = Pdf::loadView('orders.bill', compact('order'));
    return $pdf->download('Order-' . $order->id . '.pdf');
}

public function updateAjax(Request $request)
{
    $request->validate([
        'food_id' => 'required|integer|exists:foods,id',
        'quantity' => 'required|integer|min:0',
    ]);

    $cart = session()->get('cart', []);

    if ($request->quantity > 0) {
        // Add or update item
        $cart[$request->food_id] = [
            'quantity' => $request->quantity
        ];
    } else {
        // Remove item if qty = 0
        unset($cart[$request->food_id]);
    }

    session()->put('cart', $cart);

    return response()->json([
        'success' => true,
        'cart' => $cart
    ]);
}

}


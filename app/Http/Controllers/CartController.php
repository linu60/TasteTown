<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Show all items in the authenticated user's cart
     */
    public function index()
    {
        $cartItems = Cart::with('food')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Add a food item to the cart
     */
    public function store(Request $request)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $food = Food::findOrFail($request->food_id);
        $quantity = $request->quantity ?? 1;

        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('food_id', $food->id)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'food_id' => $food->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')
                         ->with('success', 'Item added to cart successfully!');
    }

    /**
     * Update the quantity of an item in the cart
     */
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')
                         ->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove an item from the cart
     */
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $cart->delete();

        return redirect()->route('cart.index')
                         ->with('success', 'Item removed from cart successfully!');
    }

    /**
     * Clear all items in the cart
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully!');
    }

    /**
     * Place an order from the cart
     */
  public function placeOrder()
{
    $userId = Auth::id();

    // Get all cart items for the logged-in user
    $cartItems = Cart::with('food')->where('user_id', $userId)->get();

    if ($cartItems->isEmpty()) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
    }

    // Create a new order
    $order = \App\Models\Order::create([
        'user_id' => $userId,
        'status' => 'placed',
        'total_price' => $cartItems->sum(fn($item) => $item->food->price * $item->quantity),

    ]);

    // Insert each cart item into order_items
    foreach ($cartItems as $item) {
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'food_id' => $item->food_id,
            'quantity' => $item->quantity,
            'price' => $item->food->price,
        ]);
    }

    // Clear the cart after placing order
    Cart::where('user_id', $userId)->delete();

    return redirect()->route('orders.index')->with('success', '✅ Order placed successfully!');
}

}

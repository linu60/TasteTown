@extends('layouts.foodapp')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 py-10 px-4">
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-6">

        <!-- Title -->
        <h1 class="text-3xl font-extrabold text-green-700 mb-6 flex items-center">
            🛒 Your Cart
        </h1>

        @if($cartItems->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-10">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png"
                     alt="Empty Cart" class="w-40 mx-auto opacity-70 mb-4">
                <p class="text-gray-500 text-lg">Your cart is empty. Add some delicious food 🍕🍔🍦</p>
                <a href="{{ url('/foods') }}"
                   class="mt-6 inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow-md transition">
                    ➕ Browse Menu
                </a>
            </div>
        @else
            <!-- Cart Items -->
            <div class="space-y-6">
                @foreach($cartItems as $item)
                    <div class="flex flex-col sm:flex-row items-center sm:items-start justify-between bg-gray-50 p-4 rounded-xl shadow-sm hover:shadow-md transition">
                        <div class="flex items-center space-x-4">
                            <!-- Food Image -->
                            <img src="{{ $item->food->image }}" alt="{{ $item->food->name }}"
                                 class="w-24 h-20 rounded-lg object-cover border">

                            <!-- Food Info -->
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">{{ $item->food->name }}</h2>
                                <p class="text-gray-600 text-sm">{{ $item->food->description }}</p>
                                <p class="text-green-600 font-bold mt-1">₹{{ $item->food->price }}</p>
                            </div>
                        </div>

                        <!-- Quantity & Actions -->
                        <div class="flex items-center mt-4 sm:mt-0 space-x-4">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                       class="w-16 px-2 py-1 border rounded-lg text-center">
                                <button type="submit" class="ml-2 text-green-600 hover:text-green-800">✔️</button>
                            </form>

                            <!-- Delete -->
                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">🗑 Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Cart Summary -->
            <div class="mt-8 p-6 bg-green-50 rounded-xl shadow-inner">
                <div class="flex justify-between text-lg font-semibold text-gray-700">
                    <span>Total Items:</span>
                    <span>{{ $cartItems->sum('quantity') }}</span>
                </div>
                <div class="flex justify-between text-xl font-bold text-green-700 mt-2">
                    <span>Total Price:</span>
                    <span>₹{{ $cartItems->sum(fn($item) => $item->food->price * $item->quantity) }}</span>
                </div>

                <!-- Checkout Button -->
              @if($cartItems->count() > 0)
    <form action="{{ route('cart.placeOrder') }}" method="POST" class="mt-6 text-center">
        @csrf
        <button type="submit"
            class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg shadow">
            ✅ Place Order
        </button>
    </form>
@endif

            </div>
        @endif
    </div>
</div>
@endsection

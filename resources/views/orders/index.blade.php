@extends('layouts.foodapp')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    <h1 class="text-4xl font-extrabold mb-8 text-center text-green-700 flex items-center justify-center">
        📦 My Orders
    </h1>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-gradient-to-r from-orange-50 to-yellow-50 shadow-lg rounded-2xl p-6 border border-yellow-200 hover:shadow-xl transition">

                    <!-- Order Header -->
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800">
                            🛍️ Order #{{ $order->id }}
                        </h2>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full
                            {{ $order->status == 'Placed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <!-- Order Items -->
                    <ul class="space-y-2 text-gray-700">
                        @foreach($order->items as $item)
                            <li class="flex items-center justify-between">
                                <span class="flex items-center">
                                    🍽️ {{ $item->food->name }}
                                    <span class="ml-2 text-gray-500">x {{ $item->quantity }}</span>
                                </span>
                                <span class="font-semibold text-green-600">₹{{ $item->food->price * $item->quantity }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Total Price -->
                    <div class="mt-4 text-right">
                        <span class="text-lg font-bold text-purple-700">
                            💰 Total: ₹{{ $order->total_price }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center bg-white p-10 rounded-xl shadow-md">
            <p class="text-gray-600 text-lg mb-4">😔 You haven’t placed any orders yet.</p>
            <a href="{{ url('/foods') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow">
                🍔 Order Now
            </a>
        </div>
    @endif
</div>
@endsection

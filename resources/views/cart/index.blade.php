@extends('layouts.foodapp')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center mb-6">
        <i data-lucide="shopping-cart" class="w-7 h-7 mr-3 text-green-600"></i>
        <h1 class="text-3xl font-extrabold text-green-700">My Cart</h1>
    </div>

    @if(!isset($cartItems) || $cartItems->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-600 text-lg">Your cart is empty.</p>
            <a href="{{ url('/foods') }}" class="inline-block mt-4 bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                Browse Foods
            </a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($cartItems as $item)
                <div class="flex items-center bg-white shadow rounded-lg p-4">
                    <!-- Image -->
                    <img
                        src="{{ optional($item->food)->image ?? asset('images/placeholder-food.png') }}"
                        alt="{{ optional($item->food)->name ?? 'Item' }}"
                        class="w-20 h-20 rounded-md object-cover mr-4"
                    >

                    <!-- Info -->
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold text-gray-800">
                            {{ optional($item->food)->name ?? 'Deleted Item' }}
                        </h2>
                        <p class="text-sm text-gray-500">
                            ₹{{ number_format(optional($item->food)->price ?? 0, 2) }} × {{ $item->quantity }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-3">
                        <!-- optional: quantity update buttons could go here -->
                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Remove this item from cart?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-md text-red-500 hover:bg-red-50" title="Remove">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

            <!-- Summary -->
            <div class="bg-white shadow rounded-lg p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-gray-600">Items: <span class="font-semibold">{{ $cartItems->count() }}</span></p>
                    <p class="text-gray-600 mt-1">Subtotal:</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">
                        ₹{{ number_format($cartItems->sum(fn($i) => (optional($i->food)->price ?? 0) * $i->quantity), 2) }}
                    </p>
                </div>



                    <form action="{{ route('orders.store') }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-md font-semibold shadow">
                            ✅ Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- ensure lucide icons get rendered -->
<script> if (window.lucide) lucide.createIcons(); </script>
@endsection

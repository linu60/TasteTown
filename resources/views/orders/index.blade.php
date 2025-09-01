@extends('layouts.foodapp')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-extrabold text-green-700 mb-6 text-center">📦 My Orders</h1>

    @if($orders->isEmpty())
        <p class="text-gray-500 text-center">You have no orders yet.</p>
    @else
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow-md p-5 md:p-6 hover:shadow-lg transition">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center">

                        <!-- Order Info -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">
                                Order #{{ $order->id }}
                            </h2>
                            <p class="text-gray-600 text-sm mt-1">
                                Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                            </p>
                            <p class="text-green-700 font-bold mt-2">₹{{ $order->total_price }}</p>
                        </div>

                        <!-- Button -->
                        <div class="mt-4 md:mt-0">
                            <a href="{{ route('orders.download', $order->id) }}"
                               class="inline-block bg-green-600 hover:bg-green-700 text-white
                                      text-xs sm:text-sm md:text-base px-3 sm:px-4 md:px-6
                                      py-1.5 sm:py-2 md:py-2.5
                                      rounded-lg shadow transition">
                                ⬇ Download Bill
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

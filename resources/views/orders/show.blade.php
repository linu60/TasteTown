@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Order #{{ $order->id }}</h1>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4 text-left">Food</th>
                <th class="py-2 px-4 text-left">Quantity</th>
                <th class="py-2 px-4 text-left">Price</th>
                <th class="py-2 px-4 text-left">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr class="border-b">
                    <td class="py-2 px-4">{{ $item->food->name }}</td>
                    <td class="py-2 px-4">{{ $item->quantity }}</td>
                    <td class="py-2 px-4">₹{{ $item->price }}</td>
                    <td class="py-2 px-4">₹{{ $item->price * $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6 text-right font-bold text-xl">
        Grand Total: ₹{{ $order->total }}
    </div>
</div>
@endsection

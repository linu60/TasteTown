@extends('layouts.foodapp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-4xl font-extrabold text-center mb-10 text-green-700">🍽️ Our Delicious Menu</h1>

    @if($foods->isEmpty())
        <p class="text-gray-500 text-center">No food items available right now.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($foods as $food)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
                    <img src="{{ $food->image ?? 'https://via.placeholder.com/300x200' }}"
                         alt="{{ $food->name }}"
                         class="w-full h-44 object-cover">

                    <div class="p-5">
                        <h2 class="text-xl font-bold text-gray-800">{{ $food->name }}</h2>
                        <p class="text-gray-600 text-sm mt-1 line-clamp-2">{{ $food->description }}</p>
                        <p class="text-2xl font-semibold text-green-600 mt-3">₹{{ $food->price }}</p>

                        <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="food_id" value="{{ $food->id }}">
                            <button type="submit"
                                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg shadow-md transition duration-200">
                                ➕ Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

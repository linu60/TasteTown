@extends('layouts.foodapp')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-4xl font-extrabold text-center mb-10 text-green-700">
        <i data-lucide="utensils-crossed" class="inline w-8 h-8 mr-2"></i>Delicious Menu
    </h1>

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

                        <!-- Add to Cart / Quantity Controls -->
                        <div id="cart-controls-{{ $food->id }}">
                            <form action="{{ route('cart.store') }}" method="POST" class="mt-4 add-to-cart-form">
                                @csrf
                                <input type="hidden" name="food_id" value="{{ $food->id }}">
                                <button type="submit"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg shadow-md transition duration-200">
                                    <i data-lucide="shopping-cart" class="inline w-5 h-5 mr-1"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".add-to-cart-form").forEach(form => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();

            const foodId = this.querySelector("input[name='food_id']").value;
            const container = document.getElementById(`cart-controls-${foodId}`);

            // Send to backend (cart.store)
          fetch(this.action, {
    method: "POST",
    body: new FormData(this),
    headers: {
        "X-Requested-With": "XMLHttpRequest" // 👈 tell Laravel it's AJAX
    }
})
.then(res => res.json())
.then(() => {
    container.innerHTML = `
        <div class="flex items-center justify-center gap-4 mt-4 bg-gray-50 p-2 rounded-lg border">
            <button onclick="updateQty(${foodId}, -1)"
                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">-</button>

            <span id="qty-${foodId}" class="mx-3 font-bold">1</span>

            <button onclick="updateQty(${foodId}, 1)"
                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">+</button>
        </div>
        <a href="{{ url('/cart') }}"
            class="block w-full mt-3 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded shadow">
            Go to Cart
        </a>
    `;
});

        });
    });
});

function updateQty(foodId, change) {
    const qtyEl = document.getElementById(`qty-${foodId}`);
    let qty = parseInt(qtyEl.innerText);

    qty += change;
    if (qty < 1) qty = 1;

    qtyEl.innerText = qty;

    // Send AJAX to backend to update DB
    fetch(`/cart/update/${foodId}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify({ quantity: qty })
    });
}
</script>
@endsection

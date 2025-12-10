<x-layout>
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>

        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             class="w-64 h-64 object-contain mb-4 mx-auto">

        <p class="text-gray-700 mb-4">{{ $product->description }}</p>
        <p class="text-lg font-semibold text-green-600 mb-2">€{{ number_format($product->price, 2) }}</p>
        <x-forms.form method="POST" action="{{ route('cart.add', $product->id) }}" onsubmit="event.stopPropagation();">
        <x-forms.button>Add to cart</x-forms.button>
         </x-forms.form>
    </div>
</x-layout>

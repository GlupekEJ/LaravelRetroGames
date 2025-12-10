@props(['product'])
<x-panel class="flex flex-col text-center w-50" onclick="window.location='{{ url('/products/' . $product->id) }}'">
           @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 mx-auto object-contain mb-2">
          @endif
          <h2 class="text-lg font-semibold">{{ $product->name }}</h2>
          <p class="text-gray-600 text-sm mb-2">{{ Str::limit($product->description, 50) }}</p>
          <p class="font-bold text-green-600 mb-2">€{{ number_format($product->price, 2) }}</p>
          @if ($product->availableQuantity > 0)
            <p class="text-sm text-gray-500">Stock: {{ $product->availableQuantity }}</p>
          @else
            <p class="text-sm text-red-500">Out of stock</p>
          @endif
          <x-forms.form method="POST" 
          action="{{ route('cart.add', $product->id) }}"
          onsubmit="event.stopPropagation();" >

            <x-forms.button>Add to cart</x-forms.button>
          </x-forms.form>
           
        </x-panel>
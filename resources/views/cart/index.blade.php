<x-layout>
    <h1 class="text-3xl font-bold mb-6">Your Cart</h1>

    @if (empty($cart))
        <p>Your cart is empty.</p>
    @else
        <div class="space-y-4">
            @foreach ($cart as $id => $item)
                <div class="flex items-center justify-between bg-gray-800 p-4 rounded-lg shadow">
                    <div class="flex items-center gap-4">
                        @if ($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}"
                                 alt="{{ $item['name'] }}"
                                 class="w-16 h-16 object-contain rounded">
                        @endif
                        <div>
                            <h2 class="font-semibold text-lg">{{ $item['name'] }}</h2>
                            <p>€{{ number_format($item['price'], 2) }}</p>
                            <p class="text-sm text-gray-400">Quantity: {{ $item['quantity'] }}</p>
                        </div>
                    </div>

                    <x-forms.form method="DELETE" action="{{ route('cart.remove', $id) }}">
                        <x-forms.button class="bg-red-600 hover:bg-red-500">Remove</x-forms.button>
                    </x-forms.form>
                </div>
            @endforeach
        </div>

        <div class="text-right mt-6">
            <p class="text-xl font-bold">Total: €{{ number_format($total, 2) }}</p>
        </div>
    @endif
</x-layout>

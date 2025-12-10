<x-layout>
    <h1 class="text-3xl font-bold mb-6">Results</h1>

    <div class="space-y-6">
        @foreach($products as $product)
            <x-product-card :$product />
        @endforeach
    </div>
</x-layout>
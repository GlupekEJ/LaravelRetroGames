<x-layout>
<div class="max-w-6xl mx-auto p-6">
  <h1 class="text-3xl font-bold mb-6">{{ $subcategory->name }}</h1>

  @if ($subcategory->image)
    <img src="{{ asset('storage/' . $subcategory->image) }}" alt="{{ $subcategory->name }}" class="w-32 mb-8 rounded-lg shadow-md">
  @endif

  @if ($products->isEmpty())
    <p class="text-gray-500">No products available in this subcategory yet.</p>
  @else
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      @foreach ($products as $product)
      <x-product-card :$product />
      @endforeach
    </div>
  @endif
</div>
</x-layout>
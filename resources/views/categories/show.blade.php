<x-layout>
  <h1 class="text-3xl font-bold mb-6">{{ $category->name }}</h1>
  <div class="flex justify-center items-center">




<div class="grid grid-cols-2 space-between  mobile:grid-cols-2  sm:grid-cols-2  md:grid-cols-3 lg:grid-cols-4   border-4 border-gray-500 w-300 items-center justify-center" >
  @foreach ($subcategories as $sub)
  <x-panel class="w-50">
    <a href="{{ route('subcategory.show', $sub->slug) }}" class="text-center w-20">
      @if ($sub->image)
        <img src="{{ asset('storage/'.$sub->image) }}" alt="{{ $sub->name }}" class="rounded-xl mx-auto mb-2 w-20 h-auto object-contain">
      @endif
      <p class="text-lg font-semibold">{{ $sub->name }}</p>
    </a>
  </x-panel>
  @endforeach
</div>
</div>
</x-layout>
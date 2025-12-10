<<x-layout>
    <h1 class="text-3xl font-bold mb-6">Add Product</h1>

    <x-forms.form method="POST" action="/products" enctype="multipart/form-data">
        <x-forms.input label="Name" name="name" placeholder="Product name" />
        <x-forms.input label="Description" name="description" placeholder="Describe the product" />
        <x-forms.input label="Price" name="price" placeholder="Price" />
        <x-forms.input label="Quantity available" name="availableQuantity" placeholder="Quantity" />

        <x-forms.select label="Subcategory" name="subcategory_id">
            <option value="">Select subcategory</option>
            @foreach($subcategories as $subcategory)
                <option class="bg-white/50" value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
            @endforeach
        </x-forms.select>

        <x-forms.input label="Product Image" name="image" type="file" />

        <x-forms.button>Publish</x-forms.button>
    </x-forms.form>
</x-layout>

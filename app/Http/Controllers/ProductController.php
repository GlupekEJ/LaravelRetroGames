<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get(); 
        return view('welcome', compact('products'));
    }
    public function create()
    {
        $subcategories = Subcategory::all(); // autofill dropdown
        return view('products.create', compact('subcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'availableQuantity' => 'required|numeric|min:1',
            'subcategory_id' => 'required|exists:subcategories,id',
            'image' => 'nullable|image|max:2048', // up to 2MB
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            
            $validated['image'] = $path;
        }

        Product::create($validated);

        return redirect('/')->with('success', 'Product added successfully!');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}

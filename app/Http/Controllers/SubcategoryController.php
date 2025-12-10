<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcategory;

class SubcategoryController extends Controller
{
    public function show($slug)
    {
        $subcategory = Subcategory::where('slug', $slug)->firstOrFail();
        $products = $subcategory->products;
        return view('subcategories.show', compact('subcategory', 'products'));
    }
}

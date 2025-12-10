<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $subcategories = $category->subcategories;
        return view('categories.show', compact('category', 'subcategories'));
    }
}

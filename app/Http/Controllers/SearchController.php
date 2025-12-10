<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke()
    {
       $products = Product::where('name', 'like', '%' . request('search') . '%')->get();
       return view('results', compact('products'));
    }
}

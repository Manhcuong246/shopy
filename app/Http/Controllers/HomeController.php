<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->orderBy('sort_order')->get();
        $featuredProducts = Product::active()->featured()->orderBy('sort_order')->take(8)->get();
        $latestProducts = Product::active()->with('category')->latest()->take(8)->get();

        return view('home', compact('categories', 'featuredProducts', 'latestProducts'));
    }
}

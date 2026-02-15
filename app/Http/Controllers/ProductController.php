<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::active()->with('category')->latest()->paginate(12);
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();
        $products = $category->products()->active()->latest()->paginate(12);
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('products.index', compact('products', 'categories', 'category'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->active()->with(['category', 'images', 'comments.user'])->firstOrFail();
        $related = Product::active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();

        return view('products.show', compact('product', 'related'));
    }
}

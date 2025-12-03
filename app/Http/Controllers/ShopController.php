<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display the shop homepage.
     */
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with(['category', 'images'])
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();
        
        // Return shop.index instead of dashboard
        return view('shop.index', compact('categories', 'featuredProducts'));
    }

    /**
     * Display products by category.
     */
    public function category(Category $category)
    {
        $categories = Category::withCount('products')->get();
        $products = Product::with(['category', 'images'])
            ->where('category_id', $category->id)
            ->where('stock', '>', 0)
            ->paginate(12);
        
        return view('shop.category', compact('category', 'categories', 'products'));
    }

    /**
     * Display product details.
     */
    public function product(Product $product)
    {
        $product->load(['category', 'images']);
        $relatedProducts = Product::with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();
        
        return view('shop.product', compact('product', 'relatedProducts'));
    }

    /**
     * Search products.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $categories = Category::withCount('products')->get();
        
        $products = Product::with(['category', 'images'])
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->where('stock', '>', 0)
            ->paginate(12);
        
        return view('shop.search', compact('products', 'categories', 'query'));
    }
}
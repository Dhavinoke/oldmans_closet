<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display shop index page.
     */
    public function index(Request $request)
    {
        $query = Product::with('images', 'category')->inStock();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->byCategory($category->id);
            }
        }

        // Condition filter
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Sorting
        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(12);
        $categories = Category::withCount('products')->get();
        
        // Get featured products (newest arrivals)
        $featuredProducts = Product::with('images', 'category')
            ->inStock()
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('shop.index', compact('products', 'categories', 'featuredProducts'));
    }

    /**
     * Display category page.
     */
    public function category(Request $request, Category $category)
    {
        $query = $category->products()->with('images')->inStock();

        // Condition filter
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Sorting
        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(12);

        return view('shop.category', compact('category', 'products'));
    }

    /**
     * Display product detail page.
     */
    public function show(Product $product)
    {
        $product->load('images', 'category');
        return view('shop.product', compact('product'));
    }
}
@extends('layouts.shop')

@section('content')
<!-- Hero Section -->
<div class="hero min-h-[60vh] bg-gradient-to-r from-amber-50 to-orange-50">
    <div class="hero-content text-center">
        <div class="max-w-md">
            <h1 class="text-5xl font-bold mb-5">Welcome to Oldman's Closet</h1>
            <p class="text-lg mb-5">Discover unique vintage and thrift clothing at amazing prices</p>
            <a href="#products" class="btn btn-primary btn-lg">Shop Now</a>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="container mx-auto px-4 py-16">
    <h2 class="text-4xl font-bold text-center mb-12">Shop by Category</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($categories as $category)
        <a href="{{ route('shop.category', $category->slug) }}" class="card bg-base-200 hover:shadow-xl transition-all hover:scale-105">
            <div class="card-body items-center text-center">
                <div class="w-16 h-16 rounded-full bg-primary bg-opacity-10 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <h3 class="card-title text-lg">{{ $category->name }}</h3>
                <p class="text-sm text-base-content/70">{{ $category->products_count }} items</p>
            </div>
        </a>
        @empty
        <div class="col-span-full text-center py-8">
            <p class="text-xl text-base-content/50">No categories available yet</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Featured Products Section -->
<div id="products" class="bg-base-200 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Featured Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
            <div class="card bg-base-100 shadow-xl hover:shadow-2xl transition-all hover:scale-105">
                <figure class="h-64 overflow-hidden">
                    @if($product->images->isNotEmpty())
                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-300" />
                    @else
                    <div class="w-full h-full bg-base-300 flex items-center justify-center">
                        <svg class="w-20 h-20 text-base-content/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    @endif
                </figure>
                <div class="card-body p-4">
                    <div class="flex gap-2 mb-2">
                        <div class="badge badge-secondary badge-sm">{{ $product->category->name }}</div>
                        <div class="badge badge-outline badge-sm">{{ ucfirst(str_replace('_', ' ', $product->condition)) }}</div>
                    </div>
                    <h3 class="card-title text-base line-clamp-2">{{ $product->name }}</h3>
                    <p class="text-sm text-base-content/70 line-clamp-2 mb-2">{{ $product->description }}</p>
                    <div class="flex items-center justify-between mt-auto">
                        <div>
                            <span class="text-2xl font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-base-300">
                        <div class="badge badge-ghost badge-sm">Stock: {{ $product->stock }}</div>
                        <a href="{{ route('shop.product', $product->id) }}" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-24 h-24 mx-auto text-base-content/20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <p class="text-2xl text-base-content/50">No products available yet</p>
                <p class="text-base-content/40 mt-2">Check back soon for new arrivals!</p>
            </div>
            @endforelse
        </div>
        
        @if($featuredProducts->isNotEmpty())
        <div class="text-center mt-12">
            <a href="{{ route('shop.category', $categories->first()->slug ?? '#') }}" class="btn btn-primary btn-lg">
                View All Products
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Call to Action -->
<div class="bg-primary text-primary-content py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Find Your Perfect Vintage Piece</h2>
        <p class="text-lg mb-8 opacity-90">Browse through our unique collection of thrift clothing</p>
        <div class="flex gap-4 justify-center flex-wrap">
            @auth
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">My Account</a>
            @else
            <a href="{{ route('register') }}" class="btn btn-secondary btn-lg">Create Account</a>
            <a href="{{ route('login') }}" class="btn btn-outline btn-secondary btn-lg">Login</a>
            @endauth
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-base-200">
    <!-- Hero Section - Matching Navbar Style -->
    <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-yellow-500 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex items-center justify-between">
                <div>
                    <!-- Breadcrumb -->
                    <nav class="flex items-center gap-2 text-white/80 text-sm mb-4">
                        <a href="{{ route('shop.index') }}" class="hover:text-white transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Shop
                        </a>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-white font-medium">{{ $category->name }}</span>
                    </nav>
                    
                    <!-- Title -->
                    <h1 class="text-4xl lg:text-5xl font-bold mb-3">{{ $category->name }}</h1>
                    
                    <!-- Stats -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2 bg-white/20 px-4 py-2 rounded-full">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span class="font-semibold">{{ $category->products->count() }} {{ Str::plural('product', $category->products->count()) }}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white/20 px-4 py-2 rounded-full">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="font-semibold">{{ $category->in_stock_products }} in stock</span>
                        </div>
                    </div>
                </div>
                
                <!-- Category Icon -->
                <div class="hidden lg:flex items-center justify-center">
                    <div class="relative">
                        <div class="bg-white/10 p-8 rounded-full backdrop-blur-sm">
                            <div class="bg-white/20 p-6 rounded-full">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                        </div>
                        <!-- Decorative circles -->
                        <div class="absolute -top-2 -right-2 w-6 h-6 bg-white/30 rounded-full"></div>
                        <div class="absolute -bottom-3 -left-3 w-4 h-4 bg-white/20 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Wave Decoration -->
        <div class="h-6 bg-base-200" style="clip-path: ellipse(70% 100% at 50% 100%);"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Filter & Sort Bar -->
        <div class="card bg-base-100 shadow-lg mb-8">
            <div class="card-body py-4">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <!-- Results Count -->
                    <div class="flex items-center gap-2 text-base-content/70">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <span>Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> products</span>
                    </div>

                    <!-- Sort & Filter Options -->
                    <div class="flex items-center gap-3">
                        <!-- Condition Filter -->
                        <div class="dropdown dropdown-end">
                            <label tabindex="0" class="btn btn-outline btn-sm gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                                Condition
                            </label>
                            <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow-lg bg-base-100 rounded-box w-52">
                                <li><a href="{{ route('shop.category', ['category' => $category->slug]) }}" class="{{ !request('condition') ? 'active' : '' }}">All Conditions</a></li>
                                <li><a href="{{ route('shop.category', ['category' => $category->slug, 'condition' => 'new']) }}" class="{{ request('condition') == 'new' ? 'active' : '' }}">New</a></li>
                                <li><a href="{{ route('shop.category', ['category' => $category->slug, 'condition' => 'like_new']) }}" class="{{ request('condition') == 'like_new' ? 'active' : '' }}">Like New</a></li>
                                <li><a href="{{ route('shop.category', ['category' => $category->slug, 'condition' => 'good']) }}" class="{{ request('condition') == 'good' ? 'active' : '' }}">Good</a></li>
                                <li><a href="{{ route('shop.category', ['category' => $category->slug, 'condition' => 'fair']) }}" class="{{ request('condition') == 'fair' ? 'active' : '' }}">Fair</a></li>
                            </ul>
                        </div>

                        <!-- Sort Dropdown -->
                        <div class="dropdown dropdown-end">
                            <label tabindex="0" class="btn btn-outline btn-sm gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path>
                                </svg>
                                Sort
                            </label>
                            <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow-lg bg-base-100 rounded-box w-52">
                                <li><a href="{{ route('shop.category', array_merge(request()->query(), ['category' => $category->slug, 'sort' => 'newest'])) }}" class="{{ request('sort') == 'newest' ? 'active' : '' }}">Newest First</a></li>
                                <li><a href="{{ route('shop.category', array_merge(request()->query(), ['category' => $category->slug, 'sort' => 'price_low'])) }}" class="{{ request('sort') == 'price_low' ? 'active' : '' }}">Price: Low to High</a></li>
                                <li><a href="{{ route('shop.category', array_merge(request()->query(), ['category' => $category->slug, 'sort' => 'price_high'])) }}" class="{{ request('sort') == 'price_high' ? 'active' : '' }}">Price: High to Low</a></li>
                                <li><a href="{{ route('shop.category', array_merge(request()->query(), ['category' => $category->slug, 'sort' => 'name'])) }}" class="{{ request('sort') == 'name' ? 'active' : '' }}">Name: A-Z</a></li>
                            </ul>
                        </div>

                        <!-- View Toggle -->
                        <div class="join">
                            <button class="btn btn-sm join-item btn-active" onclick="setView('grid')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                            </button>
                            <button class="btn btn-sm join-item" onclick="setView('list')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Filters -->
        @if(request('condition') || request('sort'))
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <span class="text-sm text-base-content/60">Active filters:</span>
            @if(request('condition'))
            <a href="{{ route('shop.category', array_merge(request()->except('condition'), ['category' => $category->slug])) }}" class="badge badge-primary gap-1">
                {{ ucfirst(str_replace('_', ' ', request('condition'))) }}
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </a>
            @endif
            @if(request('sort'))
            <a href="{{ route('shop.category', array_merge(request()->except('sort'), ['category' => $category->slug])) }}" class="badge badge-secondary gap-1">
                @switch(request('sort'))
                    @case('newest') Newest First @break
                    @case('price_low') Price: Low to High @break
                    @case('price_high') Price: High to Low @break
                    @case('name') Name: A-Z @break
                @endswitch
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </a>
            @endif
            <a href="{{ route('shop.category', $category->slug) }}" class="btn btn-ghost btn-xs">Clear all</a>
        </div>
        @endif

        <!-- Products Grid -->
        @if($products->count() > 0)
        <div id="productsGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <a href="{{ route('shop.show', $product) }}" class="card bg-base-100 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
                <figure class="relative overflow-hidden">
                    <img 
                        src="{{ $product->first_image_url }}" 
                        alt="{{ $product->name }}"
                        class="h-56 w-full object-cover group-hover:scale-110 transition-transform duration-300"
                    >
                    <!-- Condition Badge -->
                    <div class="absolute top-3 left-3">
                        <div class="badge badge-{{ $product->condition_color }} shadow-lg">
                            {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                        </div>
                    </div>
                    <!-- Stock Badge -->
                    <div class="absolute top-3 right-3">
                        @if($product->isInStock())
                            <div class="badge badge-success shadow-lg">In Stock</div>
                        @else
                            <div class="badge badge-error shadow-lg">Sold Out</div>
                        @endif
                    </div>
                    <!-- Quick View Overlay -->
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <span class="btn btn-primary btn-sm">View Details</span>
                    </div>
                </figure>
                <div class="card-body p-4">
                    <h3 class="font-semibold text-sm line-clamp-2 group-hover:text-primary transition-colors min-h-[2.5rem]">
                        {{ $product->name }}
                    </h3>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-lg font-bold text-primary">{{ $product->formatted_price }}</span>
                        <span class="text-xs text-base-content/60">{{ $product->stock }} left</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-12">
            {{ $products->withQueryString()->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="card bg-base-100 shadow-xl">
            <div class="card-body items-center text-center py-16">
                <div class="bg-base-200 p-6 rounded-full mb-6">
                    <svg class="w-20 h-20 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-2">No Products Found</h3>
                <p class="text-base-content/60 max-w-md mb-6">
                    There are no products in this category yet. Check back later or explore other categories!
                </p>
                <div class="flex gap-3">
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Shop
                    </a>
                    @if(request('condition'))
                    <a href="{{ route('shop.category', $category->slug) }}" class="btn btn-outline">
                        Clear Filters
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Other Categories Section -->
        @php
            $otherCategories = \App\Models\Category::where('id', '!=', $category->id)
                ->withCount('products')
                ->having('products_count', '>', 0)
                ->take(4)
                ->get();
        @endphp

        @if($otherCategories->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Explore Other Categories
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($otherCategories as $otherCategory)
                <a href="{{ route('shop.category', $otherCategory->slug) }}" class="card bg-base-100 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <div class="card-body items-center text-center py-6">
                        <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-4 rounded-full mb-3 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold group-hover:text-primary transition-colors">{{ $otherCategory->name }}</h3>
                        <span class="text-sm text-base-content/60">{{ $otherCategory->products_count }} products</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Contact Section -->
        @php
            $whatsappNumber = \App\Models\Setting::getWhatsappNumber();
            $storeName = \App\Models\Setting::get('store_name', "Oldman's Closet");
            $formattedPhone = '+' . substr($whatsappNumber, 0, 2) . ' ' . substr($whatsappNumber, 2, 3) . '-' . substr($whatsappNumber, 5, 4) . '-' . substr($whatsappNumber, 9);
        @endphp
        <div class="card bg-gradient-to-r from-green-500 via-green-600 to-green-700 text-white shadow-2xl mt-12">
            <div class="card-body">
                <div class="flex flex-col lg:flex-row items-center gap-6">
                    <div class="flex-shrink-0">
                        <div class="bg-white/20 p-6 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 text-center lg:text-left">
                        <h3 class="text-3xl font-bold mb-2">{{ $storeName }}</h3>
                        <p class="text-white/90 text-lg mb-2">Need help finding something? We're here to assist!</p>
                        <p class="text-white/80 flex items-center justify-center lg:justify-start gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="font-semibold">{{ $formattedPhone }}</span>
                        </p>
                    </div>
                    <div class="flex flex-col gap-3">
                        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="btn btn-lg bg-white text-green-600 hover:bg-white/90 border-none gap-2 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                            Chat Now
                        </a>
                        <a href="{{ route('shop.index') }}" class="btn btn-lg btn-ghost text-white hover:bg-white/20 gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            All Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
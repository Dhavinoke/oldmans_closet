@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-base-200">
    <!-- Breadcrumb -->
    <div class="bg-base-100 border-b border-base-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="text-sm breadcrumbs">
                <ul>
                    <li><a href="{{ route('shop.index') }}" class="text-primary">Shop</a></li>
                    <li><a href="{{ route('shop.category', $product->category->slug) }}" class="text-primary">{{ $product->category->name }}</a></li>
                    <li class="text-base-content/60">{{ $product->name }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Product Detail Card -->
        <div class="card bg-base-100 shadow-xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                
                <!-- Product Images Section -->
                <div class="p-6 bg-base-200">
                    @if($product->images->count() > 0)
                        <!-- Main Image -->
                        <div class="relative mb-4">
                            <img 
                                id="mainImage"
                                src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                alt="{{ $product->name }}"
                                class="w-full h-96 object-cover rounded-2xl shadow-lg"
                            >
                            <!-- Condition Badge -->
                            <div class="absolute top-4 left-4">
                                <div class="badge badge-{{ $product->condition_color }} badge-lg gap-2 shadow-lg">
                                    @switch($product->condition)
                                        @case('new')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            New
                                            @break
                                        @case('like_new')
                                            Like New
                                            @break
                                        @case('good')
                                            Good
                                            @break
                                        @case('fair')
                                            Fair
                                            @break
                                    @endswitch
                                </div>
                            </div>
                            <!-- Stock Badge -->
                            <div class="absolute top-4 right-4">
                                @if($product->isInStock())
                                    <div class="badge badge-success badge-lg shadow-lg">In Stock ({{ $product->stock }})</div>
                                @else
                                    <div class="badge badge-error badge-lg shadow-lg">Out of Stock</div>
                                @endif
                            </div>
                        </div>

                        <!-- Thumbnail Gallery -->
                        @if($product->images->count() > 1)
                        <div class="flex gap-3 overflow-x-auto pb-2">
                            @foreach($product->images as $index => $image)
                            <button 
                                onclick="changeImage('{{ asset('storage/' . $image->image_path) }}')"
                                class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 border-transparent hover:border-primary transition-all duration-300 focus:border-primary focus:outline-none"
                            >
                                <img 
                                    src="{{ asset('storage/' . $image->image_path) }}" 
                                    alt="{{ $product->name }} - Image {{ $index + 1 }}"
                                    class="w-full h-full object-cover"
                                >
                            </button>
                            @endforeach
                        </div>
                        @endif
                    @else
                        <!-- Placeholder Image -->
                        <div class="w-full h-96 bg-base-300 rounded-2xl flex items-center justify-center">
                            <svg class="w-24 h-24 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Product Info Section -->
                <div class="p-8">
                    <!-- Category -->
                    <a href="{{ route('shop.category', $product->category->slug) }}" class="badge badge-outline badge-primary mb-4 hover:badge-primary hover:text-primary-content transition-all">
                        {{ $product->category->name }}
                    </a>

                    <!-- Product Name -->
                    <h1 class="text-3xl lg:text-4xl font-bold text-base-content mb-4">{{ $product->name }}</h1>

                    <!-- Price -->
                    <div class="flex items-center gap-4 mb-6">
                        <span class="text-4xl font-bold text-primary">{{ $product->formatted_price }}</span>
                    </div>

                    <!-- Description -->
                    @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-base-content/60 uppercase tracking-wider mb-2">Description</h3>
                        <p class="text-base-content/80 leading-relaxed">{{ $product->description }}</p>
                    </div>
                    @endif

                    <!-- Product Details -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-base-200 rounded-xl p-4">
                            <p class="text-xs text-base-content/60 uppercase tracking-wider mb-1">Condition</p>
                            <p class="font-semibold capitalize">{{ str_replace('_', ' ', $product->condition) }}</p>
                        </div>
                        <div class="bg-base-200 rounded-xl p-4">
                            <p class="text-xs text-base-content/60 uppercase tracking-wider mb-1">Stock</p>
                            <p class="font-semibold">{{ $product->stock }} items</p>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="divider"></div>

                    <!-- WhatsApp Order Button -->
                    @php
                        $whatsappNumber = \App\Models\Setting::getWhatsappNumber();
                        $storeName = \App\Models\Setting::get('store_name', "Oldman's Closet");
                        $whatsappMessage = urlencode("Hi! I'm interested in purchasing:\n\n*{$product->name}*\nPrice: {$product->formatted_price}\n\nIs this still available?");
                        $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$whatsappMessage}";
                    @endphp
                    <a href="{{ $whatsappLink }}" target="_blank" class="btn btn-success btn-lg w-full gap-2 shadow-lg hover:shadow-xl transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        Order via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @php
            $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->with('images', 'category')
                ->inStock()
                ->take(4)
                ->get();
        @endphp

        @if($relatedProducts->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                Related Products
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <a href="{{ route('shop.show', $relatedProduct) }}" class="card bg-base-100 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
                    <figure class="relative overflow-hidden">
                        <img 
                            src="{{ $relatedProduct->first_image_url }}" 
                            alt="{{ $relatedProduct->name }}"
                            class="h-48 w-full object-cover group-hover:scale-110 transition-transform duration-300"
                        >
                        <div class="absolute top-2 right-2">
                            <div class="badge badge-{{ $relatedProduct->condition_color }} badge-sm">{{ ucfirst(str_replace('_', ' ', $relatedProduct->condition)) }}</div>
                        </div>
                    </figure>
                    <div class="card-body p-4">
                        <h3 class="font-semibold text-sm line-clamp-2 group-hover:text-primary transition-colors">{{ $relatedProduct->name }}</h3>
                        <p class="text-primary font-bold">{{ $relatedProduct->formatted_price }}</p>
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
                        <p class="text-white/90 text-lg mb-2">Have questions? Contact us directly on WhatsApp!</p>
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
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }

    function decreaseQty() {
        const input = document.getElementById('quantity');
        if (input.value > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }

    function increaseQty(max) {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }
</script>
@endsection
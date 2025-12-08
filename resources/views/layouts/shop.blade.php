<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Oldman\'s Closet') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-base-100">
        @include('layouts.shop-navigation')

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="footer p-10 bg-base-200 text-base-content mt-16">
            <div>
                <span class="footer-title">Shop</span> 
                <a href="{{ route('shop.index') }}" class="link link-hover">All Products</a>
                @php
                    $footerCategories = \App\Models\Category::withCount('products')->take(3)->get();
                @endphp
                @foreach($footerCategories as $category)
                <a href="{{ route('shop.category', $category->slug) }}" class="link link-hover">{{ $category->name }}</a>
                @endforeach
            </div> 
            <div>
                <span class="footer-title">Company</span> 
                <a class="link link-hover">About us</a>
                <a class="link link-hover">Contact</a>
            </div> 
            <div>
                <span class="footer-title">Legal</span> 
                <a class="link link-hover">Terms of Service</a>
                <a class="link link-hover">Privacy Policy</a>
            </div>
        </footer>
        <footer class="footer px-10 py-4 border-t bg-base-200 text-base-content border-base-300">
            <div class="items-center grid-flow-col">
                <p>© {{ date('Y') }} Oldman's Closet. All rights reserved.</p>
            </div> 
            <div class="md:place-self-center md:justify-self-end">
                <div class="grid grid-flow-col gap-4">
                    <span class="text-sm">Made with ❤️</span>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
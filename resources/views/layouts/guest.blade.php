<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Vintage Thrift Store</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo & Branding -->
            <div class="text-center mb-8">
                <a href="{{ route('shop.index') }}" class="inline-flex flex-col items-center gap-4 group">
                    <!-- Logo Icon -->
                    <div class="relative">
                        <div class="w-20 h-20 bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-2xl transform group-hover:scale-105 transition-transform duration-300">
                            <span class="text-5xl">🛍️</span>
                        </div>
                        <!-- Decorative dots -->
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-amber-400 rounded-full"></div>
                        <div class="absolute -bottom-1 -left-1 w-3 h-3 bg-orange-400 rounded-full"></div>
                    </div>
                    
                    <!-- Brand Name -->
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-1 group-hover:text-amber-600 transition-colors">
                            Oldman's Closet
                        </h1>
                        <p class="text-sm text-gray-600 font-medium">Vintage Thrift Store</p>
                    </div>
                </a>
            </div>

            <!-- Form Card -->
            <div class="card bg-white shadow-2xl border border-gray-100">
                <div class="card-body p-8">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer Links -->
            <div class="mt-6 text-center space-y-3">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-amber-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Store
                </a>
                
                <!-- Trust Badges -->
                <div class="flex items-center justify-center gap-4 pt-3 text-xs text-gray-500">
                    <div class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <span>Secure</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <span>Privacy Protected</span>
                    </div>
                </div>
            </div>

            <!-- Decorative Elements -->
            <div class="absolute top-10 left-10 w-20 h-20 bg-amber-200 rounded-full blur-3xl opacity-20 -z-10"></div>
            <div class="absolute bottom-10 right-10 w-32 h-32 bg-orange-200 rounded-full blur-3xl opacity-20 -z-10"></div>
        </div>
    </body>
</html>
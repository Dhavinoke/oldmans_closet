<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Thrift Store</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-100">
    <!-- Navbar -->
    <div class="navbar bg-base-200 shadow-lg sticky top-0 z-50">
        <div class="navbar-start">
            <div class="dropdown">
                <label tabindex="0" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </label>
                <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                    <li><a href="{{ route('shop.index') }}">Home</a></li>
                    @foreach($categories ?? [] as $cat)
                    <li><a href="{{ route('shop.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-ghost text-xl">🛍️ Oldman's Closet</a>
        </div>
        
        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="{{ route('shop.index') }}">Home</a></li>
                @foreach($categories ?? [] as $cat)
                <li><a href="{{ route('shop.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                @endforeach
            </ul>
        </div>
        
        <div class="navbar-end gap-2">
            <!-- Search -->
            <form action="{{ route('shop.search') }}" method="GET" class="form-control hidden md:block">
                <input type="text" name="q" placeholder="Search..." class="input input-bordered w-full md:w-auto" />
            </form>
            
            @auth
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">My Account</a>
            @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-ghost">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Sign Up</a>
            @endauth
        </div>
    </div>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-10 bg-base-200 text-base-content rounded mt-10">
        <nav class="grid grid-flow-col gap-4">
            <a href="{{ route('shop.index') }}" class="link link-hover">Home</a>
            <a class="link link-hover">About us</a>
            <a class="link link-hover">Contact</a>
        </nav>
        <aside>
            <p>Copyright © {{ date('Y') }} - All right reserved by {{ config('app.name') }}</p>
        </aside>
    </footer>
</body>
</html>
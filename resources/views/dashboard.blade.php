<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white drop-shadow-lg">
                    Welcome, {{ Auth::user()->name }}! 🎉
                </h2>
                <p class="text-sm text-primary-content/80 mt-1">Manage your shopping experience</p>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-ghost text-white gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Shop
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Hero Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Orders Card -->
                <div class="card bg-gradient-to-br from-blue-500 to-blue-700 text-white shadow-2xl hover:scale-105 transition-transform duration-300">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium">Total Orders</p>
                                <h3 class="text-5xl font-bold mt-2">0</h3>
                                <p class="text-blue-100 text-xs mt-2">All time purchases</p>
                            </div>
                            <div class="bg-white/20 p-4 rounded-full">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('shop.index') }}" class="btn btn-sm btn-ghost text-white hover:bg-white/20">
                                Start Shopping →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Cart Items Card -->
                <div class="card bg-gradient-to-br from-orange-500 to-orange-700 text-white shadow-2xl hover:scale-105 transition-transform duration-300">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm font-medium">Cart Items</p>
                                @php
                                    $cartCount = \App\Models\CartItem::where('user_id', Auth::id())->count();
                                @endphp
                                <h3 class="text-5xl font-bold mt-2">{{ $cartCount }}</h3>
                                <p class="text-orange-100 text-xs mt-2">Ready to checkout</p>
                            </div>
                            <div class="bg-white/20 p-4 rounded-full">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('cart.index') }}" class="btn btn-sm btn-ghost text-white hover:bg-white/20">
                                View Cart →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Member Status Card -->
                <div class="card bg-gradient-to-br from-purple-500 to-purple-700 text-white shadow-2xl hover:scale-105 transition-transform duration-300">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm font-medium">Member Since</p>
                                <h3 class="text-3xl font-bold mt-2">{{ Auth::user()->created_at->format('M Y') }}</h3>
                                <p class="text-purple-100 text-xs mt-2">{{ Auth::user()->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="avatar placeholder">
                                <div class="bg-white/20 text-white rounded-full w-16">
                                    <span class="text-3xl font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="badge badge-ghost text-white">Premium Member</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card bg-base-100 shadow-xl mb-8">
                <div class="card-body">
                    <h2 class="card-title text-2xl mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Quick Actions
                    </h2>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <!-- Browse Products -->
                        <a href="{{ route('shop.index') }}" class="btn btn-lg btn-outline btn-primary h-auto py-6 flex-col gap-2 hover:scale-105 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <span class="text-sm font-semibold">Browse</span>
                        </a>

                        <!-- View Cart -->
                        <a href="{{ route('cart.index') }}" class="btn btn-lg btn-outline btn-secondary h-auto py-6 flex-col gap-2 hover:scale-105 transition-transform">
                            <div class="indicator">
                                @if($cartCount > 0)
                                <span class="indicator-item badge badge-error badge-sm">{{ $cartCount }}</span>
                                @endif
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-semibold">Cart</span>
                        </a>

                        <!-- Edit Profile -->
                        <a href="{{ route('profile.edit') }}" class="btn btn-lg btn-outline btn-accent h-auto py-6 flex-col gap-2 hover:scale-105 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-sm font-semibold">Profile</span>
                        </a>

                        <!-- Admin Panel -->
                        @php
                            $hasAdminAccess = \App\Models\Admin::where('email', Auth::user()->email)->exists();
                        @endphp
                        @if($hasAdminAccess)
                        <a href="{{ route('admin.access') }}" class="btn btn-lg btn-outline btn-warning h-auto py-6 flex-col gap-2 hover:scale-105 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-sm font-semibold">Admin</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Account Details & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Account Information -->
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body">
                        <h2 class="card-title text-2xl mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Account Information
                        </h2>
                        
                        <div class="space-y-4">
                            <!-- Name -->
                            <div class="flex items-center gap-4 p-4 bg-base-200 rounded-lg">
                                <div class="avatar placeholder">
                                    <div class="bg-primary text-primary-content rounded-full w-12">
                                        <span class="text-xl">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-base-content/60">Full Name</p>
                                    <p class="text-lg font-bold">{{ Auth::user()->name }}</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-center gap-4 p-4 bg-base-200 rounded-lg">
                                <div class="bg-secondary text-secondary-content rounded-full p-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-base-content/60">Email Address</p>
                                    <p class="text-sm font-semibold">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="badge badge-success badge-sm">Verified</div>
                            </div>

                            <!-- Phone -->
                            @if(Auth::user()->phone_number)
                            <div class="flex items-center gap-4 p-4 bg-base-200 rounded-lg">
                                <div class="bg-accent text-accent-content rounded-full p-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-base-content/60">Phone Number</p>
                                    <p class="text-sm font-semibold">{{ Auth::user()->phone_number }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Member Since -->
                            <div class="flex items-center gap-4 p-4 bg-base-200 rounded-lg">
                                <div class="bg-info text-info-content rounded-full p-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-base-content/60">Member Since</p>
                                    <p class="text-sm font-semibold">{{ Auth::user()->created_at->format('F d, Y') }}</p>
                                </div>
                                <div class="badge badge-info badge-sm">{{ Auth::user()->created_at->diffForHumans() }}</div>
                            </div>
                        </div>

                        <div class="card-actions justify-end mt-6">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card bg-base-100 shadow-xl">
                    <div class="card-body">
                        <h2 class="card-title text-2xl mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Recent Activity
                        </h2>

                        <div class="space-y-4">
                            <!-- Empty State -->
                            <div class="text-center py-12">
                                <div class="inline-block p-4 bg-base-200 rounded-full mb-4">
                                    <svg class="w-16 h-16 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold mb-2">No Recent Orders</h3>
                                <p class="text-base-content/60 mb-6">Start shopping to see your order history here!</p>
                                <a href="{{ route('shop.index') }}" class="btn btn-primary btn-wide">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    Start Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shopping Tips -->
            <div class="card bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white shadow-xl mt-6">
                <div class="card-body">
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold mb-2">💡 Shopping Tip</h3>
                            <p class="text-white/90">Add items to your cart and checkout via WhatsApp for a seamless shopping experience. Our team will assist you with your order!</p>
                        </div>
                        <a href="{{ route('shop.index') }}" class="btn btn-white btn-lg">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
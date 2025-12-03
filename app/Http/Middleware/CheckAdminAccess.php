<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        // If authenticated as regular user, check if they're also an admin
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $admin = \App\Models\Admin::where('email', $user->email)->first();
            
            if ($admin) {
                Auth::guard('admin')->login($admin);
            }
        }
        
        return $next($request);
    }
}
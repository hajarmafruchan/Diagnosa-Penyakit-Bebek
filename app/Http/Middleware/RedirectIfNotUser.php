<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        
        // Check if user has admin role
        try {
            if ($user && $user->hasRole('Admin')) {
                return redirect('/panel/dashboard')->with('error', 'Akses ditolak. Anda adalah admin.');
            }
        } catch (\Exception $e) {
            // Log error but don't block access
            \Log::error('User middleware error: ' . $e->getMessage());
        }

        return $next($request);
    }
} 
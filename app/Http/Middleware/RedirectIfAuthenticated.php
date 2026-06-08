<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                try {
                    $user = Auth::guard($guard)->user();
                    
                    // Check if user has any roles
                    if (!$user->hasAnyRole(['Admin', 'Pengguna'])) {
                        // Assign default role if user has no roles
                        $user->assignRole('Pengguna');
                    }
                    
                    if ($user->hasRole('Admin')) {
                        return redirect(RouteServiceProvider::HOME);
                    } else {
                        return redirect(RouteServiceProvider::USER_DASHBOARD);
                    }
                } catch (\Exception $e) {
                    \Log::error('RedirectIfAuthenticated error: ' . $e->getMessage());
                    // Default redirect to user dashboard on error
                    return redirect(RouteServiceProvider::USER_DASHBOARD);
                }
            }
        }

        return $next($request);
    }
}

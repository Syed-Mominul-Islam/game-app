<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // If the user is logged in
        if (Auth::check()) {
            $user = Auth::user();

                if ($user->hasRole('Super Admin')) {
                    return route('home');
                }

                if ($user->hasRole('Admin')) {
                    return route('home');
                }

                if ($user->hasRole('Manager')) {
                    return route('home');
                }

                if ($user->hasRole('HR Manager')) {
                    return route('home');
                }

                if ($user->hasRole('sales staff')) {
                    return route('home');
                }

                if ($user->hasRole('accounts')) {
                    return route('home');
                }


            // If the user does not have the required role, redirect to unauthorized page
            return redirect()->route('login');
        }

        // If the user is not logged in, continue the request (handle unauthorized users)
        return $next($request);
    }


}

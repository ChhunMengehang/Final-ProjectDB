<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // If logged in and role is admin, let them proceed
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Kick non-admins back to the home dashboard with an error banner
        return redirect()->route('home')->with('status', 'Access Denied: You do not have Admin privileges.');
    }
}

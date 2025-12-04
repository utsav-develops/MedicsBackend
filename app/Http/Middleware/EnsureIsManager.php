<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureIsManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Check if the user is authenticated and a manager
        if (!Auth::check() || !Auth::user()->isManager()) {
            // Redirect non-managers to the login page with an error message
            return redirect('/login')->with('error', 'You must be a manager to access this section.');
        }

        return $next($request);
    }
}

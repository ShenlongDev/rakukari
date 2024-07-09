<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if the user is authenticated and is an admin
        if ($request->user() && $request->user()->role == "admin") {
            return $next($request);
        }

        // If not an admin, redirect or abort as needed
        return redirect('/'); // Redirect to homepage or login page
    }
}

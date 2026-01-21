<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if admin is logged in (you can adjust session key)
        if (!$request->session()->has('is_admin')) {
            return redirect()->route('admin.login'); // make sure admin.login route exists
        }

        return $next($request);
    }
}

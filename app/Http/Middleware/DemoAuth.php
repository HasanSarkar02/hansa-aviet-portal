<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (! session('demo_logged_in')) {
            return redirect('/')->with('error', 'Please log in to view the demo.');
        }

        return $next($request);
    }
}

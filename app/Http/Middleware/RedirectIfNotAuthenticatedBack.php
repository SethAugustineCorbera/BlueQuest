<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotAuthenticatedBack
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            // Return back with a message asking user to login. If previous URL not available, go to home.
            $previous = url()->previous() ?: '/';
            return redirect($previous)->with('error', 'Please log in to access that page.');
        }

        return $next($request);
    }
}

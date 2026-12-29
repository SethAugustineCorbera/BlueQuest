<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Decide admin by explicit env var list, or fallback to user id 1
        $adminEmails = array_filter(array_map('trim', explode(',', env('ADMIN_EMAILS', ''))));

        $isAdmin = false;
        if ($user) {
            if (in_array($user->email, $adminEmails)) $isAdmin = true;
            if ($user->id === 1) $isAdmin = true;
        }

        if (!$isAdmin) {
            // If the user is not admin, send them back to previous page (if any)
            return redirect()->back()->with('error', 'You are not authorized to access the admin area.');
        }

        return $next($request);
    }
}

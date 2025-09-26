<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticatedCustom
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        // Kung naka-login ang admin o staff, redirect sa dashboard
        if ($guard === 'web' && Auth::guard($guard)->check()) {
            return redirect('/dashboard'); // admin + staff
        }

        // Kung naka-login ang applicant, redirect sa applicant dashboard
        if ($guard === 'applicant' && Auth::guard($guard)->check()) {
            return redirect('/applicant/dashboard');
        }

        // Kung wala pang login, payagan ang pag-access sa landing page
        return $next($request);
    }
}

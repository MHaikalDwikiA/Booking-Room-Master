<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirect user yang sudah login ke dashboard yang sesuai rolenya.
 * Digunakan pada route /login agar tidak diakses ulang setelah login.
 */
class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        foreach ($guards as $guard) {
            if (auth()->guard($guard)->check()) {
                $user = auth()->user();
                return redirect($user->isAdmin()
                    ? route('admin.dashboard')
                    : route('dashboard'));
            }
        }

        return $next($request);
    }
}

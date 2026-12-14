<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            return $next($request);
        }

        if (!$user->must_change_password) {
            return $next($request);
        }

        // Route yang tetap boleh diakses
        if ($request->routeIs(
            'password.change',
            'password.change.update',
            'logout'
        )) {
            return $next($request);
        }

        return redirect()->route('password.change');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()?->hasRole('super_admin')) {
            abort(403, 'Brak dostępu.');
        }

        return $next($request);
    }
}

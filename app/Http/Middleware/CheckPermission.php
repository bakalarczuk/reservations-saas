<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        // Super admin i owner mają pełny dostęp
        if ($user->hasRole(['super_admin', 'restaurant_owner'])) {
            return $next($request);
        }

        if (!$user->hasEffectivePermission($permission)) {
            abort(403, 'Brak uprawnień.');
        }

        return $next($request);
    }
}

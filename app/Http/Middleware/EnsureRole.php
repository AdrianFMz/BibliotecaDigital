<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, $rolesString = '')
    {
        // roles separados por |  (admin|librarian)
        $roles = array_filter(explode('|', (string) $rolesString));

        if (! auth()->check()) {
            abort(403);
        }

        $user = auth()->user();

        // Si no se pasaron roles, solo exige estar autenticado
        if (empty($roles)) {
            return $next($request);
        }

        // Requiere que el modelo User tenga HasRoles (Spatie)
        if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole($roles)) {
            return $next($request);
        }

        abort(403);
    }
}

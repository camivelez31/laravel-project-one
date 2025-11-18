<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    /**
     * Maneja una petición entrante.
     *
     * $permission viene de la ruta (ej: 'mascotas.index')
     */
    public function handle(Request $request, Closure $next, $permission)
    {
        $user = auth()->user(); // usuario logueado

        // Si no hay usuario o no tiene el permiso -> 403 Prohibido
        if (!$user || !$user->hasPermission($permission)) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Si todo bien, lo dejamos pasar
        return $next($request);
    }
}

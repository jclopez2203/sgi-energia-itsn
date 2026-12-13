<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  Rol requerido (ej: 'admin')
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Verificamos si el usuario tiene el rol requerido
        if (!$request->user() || $request->user()->role !== $role) {
            // Si no es admin, abortamos con error 403
            abort(403, 'ACCESO DENEGADO: No tienes permisos de administrador para ver esta sección.');
        }

        return $next($request);
    }
}
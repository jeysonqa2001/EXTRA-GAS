<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $solicitud, Closure $siguiente, string ...$roles): Response
    {
        $usuario = $solicitud->user();

        if (! $usuario || ! $usuario->roles()->whereIn('nombre', $roles)->exists()) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $siguiente($solicitud);
    }
}
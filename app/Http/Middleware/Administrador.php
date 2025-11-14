<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Administrador
{
    public function handle(Request $request, Closure $next)
    {
        // Verifica si el usuario está autenticado y su rol
        if (Auth::check() && in_array(Auth::user()->rol_id, ['3', '4', '5'])) {
            return $next($request); // Permite el acceso
        }

        // Redirige a otra página si no tiene permiso (por ejemplo, a la página de inicio)
        return redirect('/')->with('error', 'No tienes permiso para acceder a esta página.');
    }
}

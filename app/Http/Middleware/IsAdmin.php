<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;


class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Debe estar autenticado y su rol debe ser admin 
        if ($request->user()->rol !== 'admin') {
            abort(403, 'No tienes permisos para acceder a esta seccion.');
        }
        return $next($request);
    }
}

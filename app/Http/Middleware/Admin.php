<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesion para acceder.');
        }

        if (Auth::user()->rol !== 'admin') {
            abort(403, 'Acceso denegado. Solo administradores pueden acceder a esta seccion.');
        }

        return $next($request);
    }
}
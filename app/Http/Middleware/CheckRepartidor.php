<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRepartidor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || (!$user->isRepartidor() && !$user->isAdmin())) {
            return response()->json(['error' => 'No autorizado. Se requiere rol de repartidor o administrador.'], 403);
        }

        return $next($request);
    }
}
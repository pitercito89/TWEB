<?php
// app/Http/Middleware/CheckNutricionista.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckNutricionista
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || (!$user->isNutricionista() && !$user->isAdmin())) {
            return response()->json(['error' => 'No autorizado. Se requiere rol de nutricionista o administrador.'], 403);
        }

        return $next($request);
    }
}
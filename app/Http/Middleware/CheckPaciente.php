<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPaciente
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || (!$user->isPaciente() && !$user->isAdmin())) {
            return response()->json(['error' => 'No autorizado. Se requiere rol de paciente o administrador.'], 403);
        }

        return $next($request);
    }
}
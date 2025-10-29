<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if (!$user || !$user->isAdmin()) {
            // Si es API, devolver error JSON
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autorizado. Se requiere rol de administrador.'
                ], 403);
            }
            
            // Si es web, redirigir
            return redirect('/dashboard')->with('error', 'No autorizado.');
        }

        return $next($request);
    }
}
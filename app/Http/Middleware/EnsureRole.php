<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Verificamos que el usuario esté autenticado
        if (!auth()->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No autenticado'
            ], 401);
        }

        // 2. Obtenemos la clínica actual en la que está trabajando
        $clinicId = session('current_clinic_id');
        if (!$clinicId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Contexto de clínica no establecido.'
            ], 403);
        }

        $user = auth()->user();
        $hasAccess = false;

        // 3. Comprobamos si el usuario tiene alguno de los roles permitidos 
        foreach ($roles as $role) {
            if ($user->hasRoleInClinic($clinicId, $role)) {
                $hasAccess = true;
                break;
            }
        }

        // 4. Si no tiene el rol, bloqueamos la petición
        if (!$hasAccess) {
            return response()->json([
                'status' => 'error',
                'message' => 'Acceso denegado. Permisos insuficientes para esta acción.'
            ], 403);
        }

        return $next($request);
    }
}

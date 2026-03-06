<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClinicScope
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Obtenemos el ID de la clínica desde la cabecera de la petición (X-Clinic-ID)
        $clinicId = $request->header('X-Clinic-ID');

        if (!$clinicId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Falta el identificador de la clínica (X-Clinic-ID).',
                'errors' => []
            ], 400); // 
        }

        // 2. Verificamos si el usuario pertenece a esa clínica [cite: 35-37]
        $user = auth()->user();
        $belongsToClinic = $user->clinics()->where('clinics.id', $clinicId)->where('is_active', true)->exists();

        if (!$belongsToClinic) {
            return response()->json([
                'status' => 'error',
                'message' => 'No tienes permiso para acceder a esta clínica.',
                'errors' => []
            ], 403); // 
        }

        // 3. Guardamos el ID de la clínica en la sesión para que los modelos lo usen luego
        session(['current_clinic_id' => $clinicId]);

        return $next($request);
    }
}

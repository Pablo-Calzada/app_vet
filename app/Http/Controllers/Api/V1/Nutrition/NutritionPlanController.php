<?php

namespace App\Http\Controllers\Api\V1\Nutrition;

use App\Http\Controllers\Controller;
use App\Models\NutritionPlan;
use App\Models\Pet; // ¡NUEVO! Necesitamos al paciente para saber su clínica
use App\Actions\Nutrition\EvaluateNutritionPlanAction;
use Illuminate\Http\Request;

class NutritionPlanController extends Controller
{
    public function index()
    {
        $plans = NutritionPlan::with('pet')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $plans,
            'message' => null
        ], 200); 
    }

    public function store(Request $request)
    {
        try {
            // 1. Buscamos a la mascota para heredar su clínica (evita Error de Foreign Key)
            $pet = Pet::findOrFail($request->input('pet_id'));

            $plan = NutritionPlan::create([
                'clinic_id' => $pet->clinic_id, // ¡Heredamos la clínica de Thor!
                'pet_id' => $pet->id,
                'user_id' => auth()->id() ?? 1, // Usuario 1 por defecto si no hay token API
                'name' => $request->input('name'),
                'notes' => $request->input('notes'),
                'items' => $request->input('items'), 
            ]);

            return response()->json([
                'status' => 'success',
                'data' => $plan,
                'message' => 'Plan nutricional creado correctamente'
            ], 201);

        } catch (\Exception $e) {
            // 2. Devolvemos código 400 en vez de 500 para que Flutter (Dio) no ponga la pantalla roja genérica
            return response()->json([
                'status' => 'error',
                'message' => 'Error BD: ' . $e->getMessage()
            ], 400);
        }
    }

    public function show($id, EvaluateNutritionPlanAction $evaluator)
    {
        $plan = NutritionPlan::with('pet')->findOrFail($id);
        
        $this->authorize('view', $plan);

        $evaluation = $evaluator->execute($plan);

        return response()->json([
            'status' => 'success',
            'data' => [
                'plan' => $plan,
                'evaluation' => $evaluation
            ],
            'message' => null
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $plan = NutritionPlan::findOrFail($id);
        
        $this->authorize('update', $plan);

        $plan->update($request->only(['name', 'notes', 'items']));
        
        return response()->json([
            'status' => 'success',
            'data' => $plan,
            'message' => 'Plan actualizado correctamente'
        ], 200);
    }

    public function destroy($id)
    {
        $plan = NutritionPlan::findOrFail($id);

        $this->authorize('delete', $plan);

        $plan->delete();
        
        return response()->json([
            'status' => 'success',
            'data' => null, 
            'message' => 'Plan nutricional eliminado'
        ], 200);
    }
}
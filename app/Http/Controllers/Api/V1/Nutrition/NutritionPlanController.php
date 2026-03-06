<?php

namespace App\Http\Controllers\Api\V1\Nutrition;

use App\Http\Controllers\Controller;
use App\Models\NutritionPlan;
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
        $this->authorize('create', NutritionPlan::class);

        $plan = NutritionPlan::create([
            'clinic_id' => app('current_clinic_id'), 
            'pet_id' => $request->input('pet_id'),
            'user_id' => auth()->id(),
            'name' => $request->input('name'),
            'notes' => $request->input('notes'),
            'items' => $request->input('items'),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $plan,
            'message' => 'Plan nutricional creado correctamente'
        ], 201);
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
            'data' => null, // Añadido para cumplir la estructura [cite: 174]
            'message' => 'Plan nutricional eliminado'
        ], 200);
    }
}

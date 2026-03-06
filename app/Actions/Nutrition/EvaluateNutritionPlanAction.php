<?php

namespace App\Actions\Nutrition;

use App\Models\NutritionPlan;

class EvaluateNutritionPlanAction 
{
    public function execute(NutritionPlan $plan): array 
    {
        // 1. Obtenemos el análisis base
        $analysis = $plan->getNutritionalAnalysis();
        $pet = $plan->pet;

        // 2. Requerimientos base del paciente
        $requirements = [
            'protein_min' => round($pet->weight * 2.62, 2),
            'fat_min' => round($pet->weight * 1.30, 2),
            'kcal_target' => $pet->getDailyKcalRequirement(),
        ];

        // 3. Análisis de Ratio
        $ca = $analysis['minerals']['calcium'] ?? 0.0;
        $p = $analysis['minerals']['phosphorus'] ?? 0.0;
        $ratio = $p > 0 ? round($ca / $p, 2) : 0.0;

        // 4. Formulación
        $suggestions = [];

        if ($ratio < 1.1) {
            $needed_ca = (1.2 * $p) - $ca;
            $grams_shell = ceil(($needed_ca / 380) * 10) / 10;

            $suggestions[] = [
                'type' => 'MINERAL_BALANCE',
                'priority' => 'HIGH',
                'message' => "Ratio Ca:P crítico ($ratio). Para equilibrar, añade $grams_shell g de Cáscara de Huevo.",
                'ingredient_id' => 68
            ];
        }

        $coverage = $requirements['kcal_target'] > 0 ? ($analysis['macros']['kcal'] / $requirements['kcal_target']) * 100 : 0.0;

        if ($coverage < 90) {
            $missing_kcal = $requirements['kcal_target'] - $analysis['macros']['kcal'];
            $fat_needed = ceil($missing_kcal / 9);

            $suggestions[] = [
                'type' => 'ENERGY_DEFICIT',
                'priority' => 'MEDIUM',
                'message' => "Faltan " . round($missing_kcal) . " kcal. Añade $fat_needed g de Manteca de Cerdo o Aceite de Coco.",
                'ingredient_id' => 72
            ];
        }

        return [
            'analysis' => $analysis,
            'requirements' => $requirements,
            'status_check' => [
                'protein' => $analysis['macros']['protein'] >= $requirements['protein_min'] ? 'OPTIMO' : 'INSUFICIENTE',
                'fat' => $analysis['macros']['fat'] >= $requirements['fat_min'] ? 'OPTIMO' : 'INSUFICIENTE',
                'energy_coverage' => round($coverage, 1) . '%',
                'ca_p_ratio' => [
                    'value' => $ratio,
                    'status' => ($ratio >= 1.1 && $ratio <= 1.5) ? 'EQUILIBRADO' : 'ALERTA: DESEQUILIBRADO'
                ],
                'suggestions' => $suggestions
            ]
        ];
    }
}
?>
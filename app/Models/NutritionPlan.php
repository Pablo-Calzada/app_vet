<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class NutritionPlan extends Model
{
    // AÑADIDO: Declaración de SoftDeletes exigida por la arquitectura
    use HasFactory, SoftDeletes; 

    protected $fillable = [
        'clinic_id',
        'pet_id',
        'user_id',
        'name',
        'notes',
        'items',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    // AÑADIDO: El Global Scope OBLIGATORIO para la arquitectura Stateless multi-clínica
    protected static function booted() {
        static::addGlobalScope('clinic', function (Builder $builder) {
            if (app()->bound('current_clinic_id')) {
                $builder->where('clinic_id', app('current_clinic_id'));
            }
        });
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    // MANTENIDO: Tu lógica de cálculo que respeta la regla del 0.0 y el orden estricto
    public function getNutritionalAnalysis(): array
    {
        $analysis = [
            'macros' => ['kcal' => 0.0, 'protein' => 0.0, 'fat' => 0.0, 'moisture' => 0.0, 'ash' => 0.0, 'fiber' => 0.0],
            'amino_acids' => ['lysine' => 0.0, 'leucine' => 0.0, 'arginine' => 0.0, 'valine' => 0.0, 'threonine' => 0.0, 'isoleucine' => 0.0, 'phenylalanine' => 0.0, 'methionine' => 0.0, 'histidine' => 0.0, 'tryptophan' => 0.0, 'taurine' => 0.0],
            'minerals' => ['calcium' => 0.0, 'phosphorus' => 0.0, 'iron' => 0.0, 'zinc' => 0.0, 'potassium' => 0.0, 'sodium' => 0.0, 'magnesium' => 0.0, 'copper' => 0.0],
            'vitamins' => ['vitA' => 0.0, 'd3' => 0.0, 'vitE' => 0.0, 'b3' => 0.0, 'b12' => 0.0, 'b6' => 0.0, 'b1' => 0.0, 'b2' => 0.0, 'b5' => 0.0, 'b9' => 0.0, 'choline' => 0.0],
            'fatty_acids' => ['omega6' => 0.0, 'omega3' => 0.0, 'poly' => 0.0, 'mono' => 0.0, 'sat' => 0.0]
        ];

        if (empty($this->items) || !is_array($this->items)) {
            return $analysis;
        }

        foreach ($this->items as $item) {
            $ingredient = Ingredient::find($item['ingredient_id']);

            if (!$ingredient) {
                continue;
            }

            $factor = ($item['quantity'] ?? 0) /100;
            $categories = ['macros', 'amino_acids', 'minerals', 'vitamins', 'fatty_acids'];

            foreach ($categories as $category) {
                $ingData = is_string($ingredient->$category)
                    ? json_decode($ingredient->$category, true)
                    : $ingredient->$category;
            
                if (is_array($ingData)) {
                    foreach ($analysis[$category] as $key => $value) {
                        $analysis[$category][$key] += ($ingData[$key] ?? 0) * $factor;
                    }
                }
            }
        }

        foreach ($analysis as $category => $values) {
            foreach ($values as $key => $value) {
                $analysis[$category][$key] = round($value, 2);
            }
        }

        return $analysis;
    }
}
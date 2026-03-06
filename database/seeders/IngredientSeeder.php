<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            [
                'name' => 'Pechuga de Pollo',
                'family' => 'Carnes',
                'macros' => ['kcal' => 110, 'protein' => 23.0, 'fat' => 1.2, 'moisture' => 74.5, 'ash' => 1.1, 'fiber' => 0.0],
                'amino_acids' => ['lysine' => 2000, 'leucine' => 1800, 'arginine' => 1500, 'valine' => 1100, 'threonine' => 1000, 'isoleucine' => 1100, 'phenylalanine' => 900, 'methionine' => 650, 'histidine' => 650, 'tryptophan' => 280, 'taurine' => 0.0],
                'minerals' => ['calcium' => 5, 'phosphorus' => 210, 'iron' => 0.4, 'zinc' => 0.8, 'potassium' => 330, 'sodium' => 45, 'magnesium' => 28, 'copper' => 0.04],
                'vitamins' => ['vitA' => 0.0, 'd3' => 0.0, 'vitE' => 0.3, 'b3' => 11.5, 'b12' => 0.3, 'b6' => 0.6, 'b1' => 0.07, 'b2' => 0.12, 'b5' => 0.9, 'b9' => 4.0, 'choline' => 65.0],
                'fatty_acids' => ['omega6' => 0.3, 'omega3' => 0.03, 'poly' => 0.3, 'mono' => 0.4, 'sat' => 0.3],
            ],
            [
                'name' => 'Salmón (Crudo)',
                'family' => 'Pescados',
                'macros' => ['kcal' => 208, 'protein' => 20.4, 'fat' => 13.4, 'moisture' => 64.0, 'ash' => 1.2, 'fiber' => 0.0],
                'amino_acids' => ['lysine' => 1850, 'leucine' => 1650, 'arginine' => 1200, 'valine' => 1050, 'threonine' => 900, 'isoleucine' => 950, 'phenylalanine' => 800, 'methionine' => 600, 'histidine' => 600, 'tryptophan' => 220, 'taurine' => 120.0],
                'minerals' => ['calcium' => 12, 'phosphorus' => 200, 'iron' => 0.3, 'zinc' => 0.4, 'potassium' => 360, 'sodium' => 59, 'magnesium' => 27, 'copper' => 0.05],
                'vitamins' => ['vitA' => 12.0, 'd3' => 11.0, 'vitE' => 1.1, 'b3' => 8.7, 'b12' => 5.0, 'b6' => 0.6, 'b1' => 0.2, 'b2' => 0.1, 'b5' => 1.1, 'b9' => 25.0, 'choline' => 95.0],
                'fatty_acids' => ['omega6' => 0.7, 'omega3' => 2.5, 'poly' => 3.2, 'mono' => 3.8, 'sat' => 3.1],
            ],
        ];

        foreach ($ingredients as $data) {
            Ingredient::create($data);
        }
    }
}
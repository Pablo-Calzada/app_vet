<?php

namespace App\Http\Controllers\Api\V1\Nutrition;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index() {
        return response()->json([
            'status' => 'success',
            'data' => Ingredient::all()
        ]);
    }

    public function search (Request $request) {
        $query = Ingredient::query();

        if ($request->has('iron_min')) {
            $query->where('minerals->iron', '>=', $request->input('iron_min'));
        }

        if ($request->has('high_protein')) {
            $query->where('macros->protein', '>', 20);
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get()
        ]);
    }
}

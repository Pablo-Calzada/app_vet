<?php

namespace App\Http\Controllers\Api\V1\Nutrition;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IngredientController extends Controller
{
    public function index() {
        try {
            // Seleccionamos todo de la tabla maestra 'alimentos'
            // id_alimento se envía como 'id' para facilitar el trabajo a Flutter
            $ingredients = DB::table('alimentos')
                ->select('*', 'id_alimento as id')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $ingredients,
                "message" => "Matriz NUTRICIONE cargada: " . $ingredients->count() . " alimentos"
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error en la base de datos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request) {
        $search = $request->input('search');
        $query = DB::table('alimentos')->select('*', 'id_alimento as id');

        if ($search) {
            $query->where('nombre', 'ILIKE', "%{$search}%");
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get()
        ]);
    }
}
<?php

namespace App\Http\Controllers\Api\V1\Nutrition;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IngredientController extends Controller
{
    public function index() {
        try {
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

    // --- NUEVA FUNCIÓN PARA GUARDAR ---
    public function store(Request $request) {
    try {
        $data = $request->all();

        // 1. ELIMINAR EL ID SI VIENE (Por si acaso Flutter manda un 'id' nulo o vacío)
        unset($data['id']);

        // 2. ESPECIFICAR EL NOMBRE DE LA CLAVE PRIMARIA
        // Le decimos a Laravel que la secuencia de ID se llama 'id_alimento'
        $id = DB::table('alimentos')->insertGetId($data, 'id_alimento');

        return response()->json([
            'status' => 'success',
            'message' => 'Ingrediente creado con éxito',
            'id' => $id
        ], 201);

    } catch (\Exception $e) {
        // 🚨 ESTO ES VITAL: Si falla, queremos saber exactamente por qué en la respuesta
        return response()->json([
            'status' => 'error',
            'message' => 'Error al guardar: ' . $e->getMessage()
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
<?php

namespace App\Http\Controllers;

use App\Models\Medicacion;
use Illuminate\Http\Request;

class MedicacionController extends Controller
{
    // Obtener todas las medicaciones (GET /api/medicacion)
    public function index()
    {
        return response()->json(Medicacion::all(), 200);
    }

    // Guardar una nueva medicación (POST /api/medicacion)
    public function store(Request $request)
    {
        $request->validate([
            'id_animal' => 'required|integer',
            'medicacion' => 'required|string|max:150',
            'dosis' => 'required|string',
            'notas' => 'nullable|string|max:120',
        ]);

        $medicacion = Medicacion::create($request->all());

        return response()->json($medicacion, 201);
    }
    
    // Aquí irían también los métodos show(), update() y destroy()
}


<?php

namespace App\Http\Controllers\Api\V1\Pets;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('client')->get();

        return response()->json([
            "status" => "success",
            "data" => $pets,
            "message" => null
        ], 200);
    }

    public function store(Request $request)
    {
        // $this->authorize('create', Pet::class);

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'breed' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'sex' => 'nullable|string|max:50',
            'weight' => 'nullable|numeric',
            'sterilized' => 'boolean',
            'notes' => 'nullable|string'
        ]);

        // SOLUCIÓN AL ERROR 500: Las APIs no usan sesiones, así que le damos la clínica 1 por defecto
        $validated['clinic_id'] = session('current_clinic_id') ?? 1;

        try {
            $pet = Pet::create($validated);

            return response()->json([
                "status" => "success",
                "data" => $pet,
                "message" => "Paciente registrado correctamente"
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                "status" => "error",
                "message" => "Error de BD: " . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $pet = Pet::with('client')->findOrFail($id);

        $this->authorize('view', $pet);

        return response()->json([
            "status" => "success",
            "data" => $pet,
            "message" => null
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $pet = Pet::findOrFail($id);

        $this->authorize('update', $pet);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'species' => 'sometimes|required|string|max:255',
            'weight' => 'nullable|numeric',
            'sterilized' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $pet->update($validated);

        return response()->json([
            "status" => "success",
            "data" => $pet,
            "message" => "Paciente actualizado correctamente"
        ], 200);
    }

    public function destroy(string $id) {
        $pet = Pet::findOrFail($id);

        $this->authorize('delete', $pet);

        $pet->delete();

        return response()->json([
            "status" => "success",
            "data" => null,
            "message" => "Paciente eliminado del sistema"
        ], 200);
    }
}
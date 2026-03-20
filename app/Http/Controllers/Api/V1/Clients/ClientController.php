<?php

namespace App\Http\Controllers\Api\V1\Clients;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Esto obliga a Laravel a buscar las mascotas de cada cliente
        $clients = Client::with('mascotas')->get(); 

        return response()->json([
            "status" => "success",
            "data" => $clients,
            "message" => null
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validamos los datos que nos envía el formulario de Flutter
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string'
        ]);

        // 🔥 AQUÍ ESTABA EL ERROR 500 🔥
        // Asignamos una clínica por defecto (la 1) en lugar de buscar una sesión web que no existe.
        $validated['clinic_id'] = 1; 

        // Creamos el cliente en la base de datos
        $client = Client::create($validated);

        // Devolvemos la respuesta de éxito a Flutter
        return response()->json([
            "status" => "success",
            "data" => $client,
            "message" => "Cliente creado correctamente"
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Hacemos lo mismo aquí por si consultas la ficha de un cliente suelto
        $client = Client::with('pets')->findOrFail($id);

        $this->authorize('view', $client);

        return response()->json([
            "status" => "success",
            "data" => $client,
            "message" => null
        ], 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $client = Client::findOrFail($id);

        $this->authorize('update', $client);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'surname' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string'
        ]);

        $client->update($validated);

        return response()->json([
            "status" => "success",
            "data" => $client,
            "message" => "Cliente actualizado correctamente"
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $client = \App\Models\Client::find($id);

            if (!$client) {
                return response()->json (['message' => 'Cliente no encontrado'], 404);
            }

            $client->delete();

            return response()->json(['message' => 'Cliente eliminado con éxito'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error en el servidor al borrar',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

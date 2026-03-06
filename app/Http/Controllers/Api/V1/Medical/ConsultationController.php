<?php

namespace App\Http\Controllers\Api\V1\Medical;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate(['pet_id' => 'required|exists:pets_id']);

        $consultations = Consultation::where('pet_id', $request->query('pet_id'))
                            ->orderBy('date', 'desc')
                            ->get();
        
        return response()->json([
            "status" => "success",
            "data" => $consultations,
            "message" => null
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', \App\Models\Consultation::class);
        
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'date' => 'required|date',
            'weight' => 'nullable|numeric',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $validated['clinic_id'] = session('current_clinic_id');
        $validated['user_id'] = auth()->id();

        $consultation = Consultation::create($validated);

        return response()->json([
            "status" => "success",
            "data" => $consultation,
            "message" => "Consulta registrada correctamente"
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $consultation = Consultaion::with('user')->findOrFail($id);

        return response()->json([
            "status" => "success",
            "data" => $consultation,
            "message" => null
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

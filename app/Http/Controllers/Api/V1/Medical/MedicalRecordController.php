<?php

namespace App\Http\Controllers\Api\V1\Medical;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function show($petId) {
        $record = MedicalRecord::where('pet_id', $petId)->first();

        return response()-json([
            "status" => "success",
            "data" => $record,
            "message" => $record ? null : "Historial base no encontrado para este paciente"
        ], 200);
    }

    public function store(Request $request)
    {
        $this-authorize('create', \App\Models\MedicalRecord::class);

        $validated = $request->validate([
            'pet_id' => 'required|exists:pets_id',
            'summary' => 'nullable|string',
            'allergies' => 'nullable|string',
            'chronic_conditions' => 'nullable|string'
        ]);

        $clinicId = session('current_clinic_id');

        $record = MedicalRecord::updateOrCreate(
            ['pet_id' => $validated['pet_id'], 'clinic_id' => $clinicId],
            [
                'summary' => $validated['summary'] ?? null,
                'allergies' => $validated['allergies'] ?? null,
                'chronic_conditions' => $validated['chronic_conditions'] ?? null,
            ]
        );

        return response()->json([
            "status" => "success",
            "data" => $record,
            "message" => "Historial médico actualizado correctamente"
        ], 200);
    }
}

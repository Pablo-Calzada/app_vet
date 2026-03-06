<?php

namespace App\Http\Controllers\Api\V1\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Models\User;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Un usuario solo puede ver las clínicas a las que perteneceç
        $clinics = $request ->user()->clinics()->wherePivot('is_active', true)->get();

        return response()->json([
            'status' => 'success',
            'data' => $clinics,
            'message' => null
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cif' => 'required|string|unique:clinics_cif',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        $clinic = Clinic::create($validated);

        $request->user()->clinics()->attach($clinic->id, [
            'role' => 'admin_clinic',
            'is_active' => true
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $clinic,
            'message' => 'Clínica creada correctamente'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $clinic = Clinic::findOrFail($id);

        $this->authorize('view', $clinic);

        return response()->json([
            'status' => 'success',
            'data' => $clinic,
            'message' => null
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $clinic = Clinic::findOrFail($id);
        $this->authorize('update', $clinic);

        $clinic->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $clinic,
            'message' => 'Clínica actualizada'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $clinic = Clinic::findOrFail($id);
        $this->authorize('delete', $clinic);

        $clinic->delete();

        return response()->json([
            'status' => 'success',
            'data' => null,
            'message' => 'Clínica eliminada'
        ], 200);
    }

    public function addMember(Request $request, string $id)
    {
        $clinic = Clinic::findOrFail($id);
        $this->authorize('addMember', $clinic);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:admin_clinic,vet,nutritionist,assistant,reception'
        ]);

        if (!$clinic->users()->where('user_id', $validated['user_id'])->exists()) {
            $clinic->users()->attach($validated['user_id'], [
                'role' => $validated['role'],
                'is_active' => true
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => null,
            'message' => 'Miembro añadido correctamente a la clínica'
        ], 200);
    }
}

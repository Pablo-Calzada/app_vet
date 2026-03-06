<?php
 
namespace App\Http\Controllers\Api\V1\Scheduling;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['pet', 'client', 'assignedUser'])->get();

        return response()->json([
            "status" => "success",
            "data" => $appointments,
            "message" => null
        ], 200);
    }

    public function next(Request $request)
    {
        $request->validate(['pet-id' => 'required|exists:pets,id']);

        $appointment = Appointment::with(['assignedUser'])
            ->where('pet_id', $request->query('pet_id'))
            ->where('date', '>=', now()->toDateString())
            ->where('status', 'scheduled')
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->first();
        
        if ($appointment) {
            $this->authorize('view', $appointment);
        }

        return response()->json([
            "status" => "success",
            "data" => $appointment,
            "message" => $appointment ? null : "No hay citas próximas programadas para este paciente"
        ], 200);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Appointment::class);

        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'client_id' => 'required|exists:clients,id',
            'assigned_user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'status' => 'required|in:scheduled,completed,cancelled,no_show', // Enum estricto [cite: 115-119]
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $validated['clinic_id'] = app('current_clinic_id');

        $appointment = Appointment::create($validated);

        return response()->json([
            "status" => "success",
            "data" => $appointment,
            "message" => "Cita agendada correctamente"
        ], 201);
    }

    public function show(string $id) {
        $appointment = Appointment::with(['pet', 'client', 'assignedUser'])->findOrFail($id);

        $this->authorize('view', $appointment);

        return response()->json()([
            "status" => "success",
            "data" => $appointment,
            "message" => null
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $appointment = Appointment::findOrFail($id);

        $this->authorize('update', $appointment);

        $validated = $request->validate([
            'date' => 'sometimes|required|date',
            'time' => 'sometimes|required|date_format:H:i:s,H:i',
            'status' => 'sometimes|required|in:scheduled,completed,cancelled,no_show',
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $appointment->update($validated);

        return response()->json([
            "status" => "success",
            "data" => $appointment,
            "message" => "Ciata actualizada correctamente"
        ], 200);
    }

    public function destroy(string $id)
    {
        $appointment = Appointment::findOrFail($id);

        $this->authorize('delete', $appointment);
        
        $appointment->delete();

        return response()->json([
            "status" => "success",
            "data" => null,
            "message" => "Cita cancelada y eliminada del calendario"
        ], 200);
    }
}
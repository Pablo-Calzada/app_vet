<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Pet;
use App\Models\User;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicIsolationTest extends TestCase
{
    use RefreshDatabase; // Resetea la BD de pruebas en cada ejecución

    public function test_user_cannot_access_data_from_another_clinic(): void
    {
        // 1. Preparamos el escenario: Dos clínicas distintas
        $clinicA = Clinic::create(['name' => 'Clínica A', 'cif' => 'A111']);
        $clinicB = Clinic::create(['name' => 'Clínica B', 'cif' => 'B222']);

        // 2. Creamos un usuario que SOLO pertenece a la Clínica A
        $vetA = User::factory()->create();
        $vetA->clinics()->attach($clinicA->id, ['role' => 'vet', 'is_active' => true]);

        // 3. Creamos un paciente en la Clínica B (que el vetA no debería poder ver)
        $clientB = Client::create(['clinic_id' => $clinicB->id, 'name' => 'Cliente B', 'surname' => 'Test']);
        Pet::create([
            'clinic_id' => $clinicB->id,
            'client_id' => $clientB->id,
            'name' => 'Perro B',
            'species' => 'Canine'
        ]);

        // 4. Act: El vetA intenta pedir las mascotas de la Clínica B enviando su ID en la cabecera
        $response = $this->actingAs($vetA)->getJson('/api/v1/pets', [
            'X-Clinic-ID' => $clinicB->id
        ]);

        // 5. Assert: El sistema debe escupir un error 403 (Prohibido) por el Middleware
        $response->assertStatus(403);
        $response->assertJsonPath('status', 'error');
        $response->assertJsonPath('message', 'No tienes permiso para acceder a esta clínica.');
    }

    public function test_global_scope_filters_correctly_for_authorized_clinic(): void
    {
        // 1. Escenario: Dos clínicas, el usuario pertenece a la A
        $clinicA = Clinic::create(['name' => 'Clínica A', 'cif' => 'A111']);
        $clinicB = Clinic::create(['name' => 'Clínica B', 'cif' => 'B222']);
        
        $vetA = User::factory()->create();
        $vetA->clinics()->attach($clinicA->id, ['role' => 'vet', 'is_active' => true]);

        // 2. Creamos un paciente en cada clínica
        $clientA = Client::create(['clinic_id' => $clinicA->id, 'name' => 'Cliente A', 'surname' => 'Test']);
        Pet::create(['clinic_id' => $clinicA->id, 'client_id' => $clientA->id, 'name' => 'Perro A', 'species' => 'Canine']);
        
        $clientB = Client::create(['clinic_id' => $clinicB->id, 'name' => 'Cliente B', 'surname' => 'Test']);
        Pet::create(['clinic_id' => $clinicB->id, 'client_id' => $clientB->id, 'name' => 'Perro B', 'species' => 'Canine']);

        // 3. Act: El vetA entra legítimamente a su propia clínica (A)
        $response = $this->actingAs($vetA)->getJson('/api/v1/pets', [
            'X-Clinic-ID' => $clinicA->id
        ]);

        // 4. Assert: Debe devolver éxito y mostrar SOLO 1 mascota (el Perro A), ignorando al Perro B
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', 'Perro A');
    }
}

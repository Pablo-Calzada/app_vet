<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\User;
use App\Models\Client;
use App\Models\Pet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear la primera clínica
        $clinic = Clinic::create([
            'name' => 'Clínica Veterinaria BIOSCAN',
            'cif' => 'B12345678',
            'address' => 'Calle False 123, Madrid',
            'phone' => '600100200',
            'email' => 'info@bioscan.vet',
        ]);

        // 2. Crear un usuario Administrador 
        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@bioscan.vet',
            'password' => Hash::make('password123'),
        ]);

        // 3. Crear un usuario Nutricionista (Roberto)
        $nutri = User::create([
            'name' => 'Roberto Nutricionista',
            'email' => 'roberto@bioscan.vet',
            'password' => Hash::make('password123'),
        ]);

        // 4. Vincular los usuarios a la clínica
        $admin->clinics()->attach($clinic->id, ['role' => 'admin_clinic', 'is_active' => true]);
        $nutri->clinics()->attach($clinic->id, ['role' => 'nutritionist', 'is_active' => true]);

        // 5. Crear un Cliente de prueba con nombre y apellido por separado
        $client = Client::create([
            'clinic_id' => $clinic->id,
            'name' => 'Carlos',
            'surname' => 'Dueño', // ¡Añadido para que PostgreSQL no proteste!
            'email' => 'carlos@ejemplo.com',
            'phone' => '666777888',
        ]);

        // 6. Registrar a Thor automáticamente
        Pet::create([
            'clinic_id' => $clinic->id,
            'client_id' => $client->id,
            'name' => 'Thor',
            'species' => 'canine',
            'breed' => 'Border Collie',
            'weight' => 20.5,
            'birth_date' => '2022-01-01',
        ]);

        // 7. LLAMADA AL SEEDER DE INGREDIENTES
        $this->call([
            IngredientSeeder::class,
        ]);
    }
}

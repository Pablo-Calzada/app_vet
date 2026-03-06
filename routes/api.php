<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Clinic\ClinicController;
use App\Http\Controllers\Api\V1\Clients\ClientController;
use App\Http\Controllers\Api\V1\Pets\PetController;
use App\Http\Controllers\Api\V1\Scheduling\AppointmentController;
use App\Http\Controllers\Api\V1\Medical\MedicalRecordController;
use App\Http\Controllers\Api\V1\Medical\ConsultationController;
use App\Http\Controllers\Api\V1\Nutrition\NutritionPlanController;
use App\Http\Controllers\Api\V1\Nutrition\IngredientController;
use App\Http\Controllers\Api\V1\Files\FileController;

Route::prefix('v1')->group(function () {

    // --- Rutas Públicas ---
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);

    // --- Rutas Protegidas ---
    Route::middleware(['auth:sanctum', 'clinic.scope'])->group(function () {
        
        // Fase 1: Auth y Clínicas
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::apiResource('clinics', ClinicController::class);
        Route::post('clinics/{id}/members', [ClinicController::class, 'addMember']);

        // Fase 2: Clientes y Mascotas
        Route::apiResource('clients', ClientController::class);
        Route::apiResource('pets', PetController::class);

        // Fase 3: Agenda
        Route::get('appointments/next', [AppointmentController::class, 'next']);
        Route::apiResource('appointments', AppointmentController::class);

        // Fase 4: Historial Médico y Consultas
        Route::get('medical-records/{petId}', [MedicalRecordController::class, 'show']);
        Route::post('medical-records', [MedicalRecordController::class, 'store']);
        Route::apiResource('consultations', ConsultationController::class);

        // Fase 5: Nutrición 
        Route::apiResource('nutrition-plans', NutritionPlanController::class);
        Route::get('ingredients', [IngredientController::class, 'index']);
        Route::get('ingredients/search', [IngredientController::class, 'search']);

        // Fase 6: Files (Archivos)
        Route::post('files', [FileController::class, 'store']);
    });
});
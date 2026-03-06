<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validamos que nos envíen email y contraseña
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Buscamos al usuario en la base de datos
        $user = User::where('email', $request->email)->first();

        // 3. Comprobamos si existe y si la contraseña coincide
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                "status" => "error",
                "message" => "Las credenciales son incorrectas.",
                "errors" => null
            ], 401);
        }

        // 4. Generamos el Token de seguridad real con Sanctum
        $token = $user->createToken('bioscan_app_token')->plainTextToken;

        // 5. Cargamos las clínicas del usuario para que la App sepa a cuáles tiene acceso
        $user->load('clinics');

        return response()->json([
            "status" => "success",
            "data" => [
                "user" => $user,
                "token" => $token
            ],
            "message" => "Login correcto"
        ], 200);
    }

    public function register(Request $request){
        // 1. Validamos que Flutter nos envíe los datos correctos
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // 2. Creamos al usuario en la base de datos
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 3. Vinculamos al usuario a la clínica principal para que tenga acceso
        $clinic = \App\Models\Clinic::first();
        if ($clinic) {
            $user->clinics()->attach($clinic->id, ['role' => 'nutritionist', 'is_active' => true]);
        }

        // 4. Devolvemos la respuesta de éxito
        return response()->json([
            "status" => "success",
            "data" => [
                "user" => $user
            ],
            "message" => "Usuario registrado con éxito"
        ], 201);
    }

    public function me(Request $request)
    {
        // Devuelve el perfil del usuario actual junto con sus clínicas
        $user = $request->user();
        $user->load('clinics');

        return response()->json([
            "status" => "success",
            "data" => $user,
            "message" => null
        ], 200);
    }

    public function logout(Request $request)
    {
        // Revoca el token actual para cerrar la sesión de forma segura
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "status" => "success",
            "data" => null,
            "message" => "Sesión cerrada correctamente"
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Files;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facedes\Storage;

class FileController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validamos que se envíe un archivo seguro (imágenes p PDFs hasta 5MB)
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'folder' => 'nullable|string|in:analytics,xrays,general'
        ]);

        $clinicId = app('current_clinic_id');
        $folder = $request->input('folder', 'general');

        // 2. Guardamos el archivo en una ruta segura y separada por clínica
        $path = $request->file('file')->store("clinics/{$clinicId}/{$folder}", 'public');

        // 3. Devolvemos la estructura estándar exigida en tu documento
        return response()->json([
            "status" => "success",
            "data" => [
                "path" => $path,
                "url" => Storage::url($path)
            ],
            "message" => "Archivo subido correctamente"
        ], 201);
    }
}
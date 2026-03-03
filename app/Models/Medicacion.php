<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicacion extends Model
{
    // 1. Apuntamos a la tabla exacta
    protected $table = 'medicacion';

    // 2. Indicamos cuál es tu clave primaria personalizada
    protected $primaryKey = 'id_medicacion';

    // 3. Desactivamos los timestamps automáticos porque solo usas 'created_at'
    public $timestamps = false;

    // 4. Campos permitidos para inserción masiva
    protected $fillable = [
        'id_animal',
        'medicacion',
        'dosis',
        'notas',
        'created_at',
        'activa'
    ];

    // 5. Forzamos el tipado correcto
    protected $casts = [
        'activa' => 'boolean',
    ];
}

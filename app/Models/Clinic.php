<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clinic extends Model
{
    // Usamos SoftDeletes para no borrar registros por accidente (buena práctica médica)
    use HasFactory, SoftDeletes;

    // Campos que permitimos rellenar masivamente
    protected $fillable = [
        'name',
        'cif',
        'address',
        'phone',
        'email',
    ];

    /**
     * Relación: Una clínica tiene muchos usuarios (Miembros).
     * Apuntamos a la tabla pivot 'clinic_members' y pedimos que nos traiga
     * también los datos extra de esa tabla (role y is_active).
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'clinic_members')
                    ->withPivot('role', 'is_active') // Traemos el rol y el estado 
                    ->withTimestamps();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'surname',
        'phone',
        'email',
        'notes',
        'clinic_id'
    ];

    // 👇 LA MAGIA QUE FALTA: LA RELACIÓN 👇
    public function mascotas() 
    {
        return $this->hasMany(Pet::class); 
    }
}

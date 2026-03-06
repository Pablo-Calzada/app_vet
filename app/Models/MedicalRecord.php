<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'clinic_id',
        'pet_id',
        'summary',
        'allergies',
        'chronic_conditions',
    ];

    protected static function booted() {
        static::addGlobalScope('clinic', function (\Illuminate\Database\Eloquent\Builder $builder) {
            // Arquitectura Stateless: leemos del contenedor inyectado por el Middleware
            if (app()->bound('current_clinic_id')) {
                $builder->where('clinic_id', app('current_clinic_id'));
            }
        });
    }
    
    public function pet() {
        return $this->belongsTo(Pet::class);
    }
}

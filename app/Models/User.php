<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens; // <-- 1. Añade esta importación arriba
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // 2. Añade "HasApiTokens, " justo al principio de este "use"
    use HasApiTokens, HasFactory, Notifiable; 

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- AQUÍ DEBAJO MANTIENES LAS FUNCIONES QUE YA TENÍAS ---
    
    public function clinics()
    {
        return $this->belongsToMany(Clinic::class, 'clinic_members')
                    ->withPivot('role', 'is_active')
                    ->withTimestamps();
    }

    public function hasRoleInClinic($clinicId, $role)
    {
        return $this->clinics()
                    ->where('clinic_id', $clinicId)
                    ->wherePivot('role', $role)
                    ->wherePivot('is_active', true)
                    ->exists();
    }
}

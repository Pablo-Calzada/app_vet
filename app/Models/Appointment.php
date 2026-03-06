<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'clinic_id',
        'pet_id',
        'client_id',
        'assigned_user_id',
        'date',
        'time',
        'status',
        'reason',
        'notes',
    ];

    protected static function booted() {
        static::addGlobalScope('clinic', function (Builder $builder) {
            if (auth()->check() && session()->has('current_clinic_id')) {
                $builder->where('clinic_id', session('current_clinic_id'));
            }
        });
    }

    public function pet() {
        return $this->belongsTo(Pet::class);
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function assignedUser() {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}

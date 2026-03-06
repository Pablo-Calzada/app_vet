<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'clinic_id',
        'client_id',
        'name',
        'species',
        'breed',
        'birth_date',
        'sex',
        'weight',
        'sterilized',
        'notes',
    ];

    protected static function booted() {
        static::addGlobalScope('clinic', function (Builder $builder) {
            if (auth()->check() && session()->has('current_clinic_id')) {
                $builder->where('clinic_id', session('current_clinic_id'));
            }
        });
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function getDailyKcalRequirement(): float {
        $rer = 70 * pow($this->weight, 0.75);
        
        $factor = 1.6;

        return round($rer * $factor, 2);
    }
}

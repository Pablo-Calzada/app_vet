<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'macros' => 'array',
        'amino_acids' => 'array',
        'minerals' => 'array',
        'vitamins' => 'array',
        'fatty_acids' => 'array',
    ];
}

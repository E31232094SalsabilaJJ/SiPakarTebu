<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    protected $fillable = [
        'user_id',
        'plant_name',
        'symptoms',
        'disease_name',
        'treatment',
        'confidence',
    ];

    protected $casts = [
        'symptoms' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
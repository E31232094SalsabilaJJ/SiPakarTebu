<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Symptom extends Model
{
    protected $fillable = ['code','name','photo'];

    public function diseases()
    {
        return $this->belongsToMany(Disease::class, 'disease_symptoms')
                    ->withPivot('cf_value');
    }
}
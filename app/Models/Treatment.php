<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    protected $fillable = ['code','disease_id','description','order'];

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}
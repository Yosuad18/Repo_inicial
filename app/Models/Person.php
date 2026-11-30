<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends Model
{
    use HasFactory;

    protected $table = 'people'; // Fuerza a Laravel a usar el plural correcto en inglés
    protected $primaryKey = 'people_id';

    protected $fillable =[
        'pet_id',
        'nombre',
        'apellido',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'pet_id');
    }
}

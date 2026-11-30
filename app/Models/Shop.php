<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shop extends Model
{
    use HasFactory;

    protected $fillable =[
        'shop_id',
        'lugar',
        'direccion',
    ];

    public function pets()
    {
        // (ModeloRelacionado, llave_foranea_en_pets, llave_primaria_en_shops)
        return $this->hasMany(Pet::class, 'shop_id', 'shop_id');
    }
}

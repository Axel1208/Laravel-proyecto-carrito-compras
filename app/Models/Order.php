<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Importante: Importar el modelo Product para que Order lo reconozca
use App\Models\Product; 

class Order extends Model
{
    // Esto es lo que permite que $orden->products()->attach() funcione
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
                    ->withPivot('price', 'cantidad')
                    ->withTimestamps();
    }
}
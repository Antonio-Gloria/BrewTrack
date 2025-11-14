<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    public function getProductoNombreAttribute()
    {
        $producto = \App\Models\Producto::find($this->producto_id);
        return $producto ? $producto->nombre : '';
    }
}

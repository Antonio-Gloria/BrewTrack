<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    // Accesor para mostrar el nombre del tipo_proveedor
    public function getTipoProveedorNombreAttribute()
    {
        $tipoproveedor = \App\Models\Tipo_proveedor::find($this->tipo_proveedor_id);
        return $tipoproveedor ? $tipoproveedor->nombre : '';
    }

    public function getSuministroNombreAttribute()
    {
        $suministro = \App\Models\Suministro::find($this->suministro_id);
        return $suministro ? $suministro->nombre : '';
    }


}

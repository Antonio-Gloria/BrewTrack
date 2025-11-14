<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'precio', 'imagen', 'categoria_id', 'estado'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function getCodigoQrNombreAttribute()
    {
        $codigoqr = \App\Models\CodigoQr::find($this->codigo_qr_id);
        return $codigoqr ? $codigoqr->nombre : '';
    }

    public function getCategoriaNombreAttribute()
    {
        $categoria = \App\Models\Categoria::find($this->categoria_id);
        return $categoria ? $categoria->nombre : '';
    }

}

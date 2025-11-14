<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Suministro extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function proveedores()
    {
        return $this->hasMany(Proveedor::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios'; // Especificar la tabla correcta
    protected $fillable = ['nombre', 'correo', 'contraseña'];

    public function getRolNombreAttribute()
    {
        $rol = \App\Models\Rol::find($this->rol_id); // 
        return $rol ? $rol->nombre : '';
    }

    protected $hidden = [
        'contraseña', 'remember_token',
    ];

    public function getAuthIdentifierName()
    {
        return 'correo';
    }

    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    public function getEmailForPasswordReset()
    {
        return $this->correo;
    }

}



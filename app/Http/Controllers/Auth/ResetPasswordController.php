<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;

class ResetPasswordController extends Controller
{

    public function showResetForm($token)
    {
        $registro = DB::table('password_resets')->where('token', $token)->first();
    
        if (!$registro) {
            return redirect()->route('password.request')->withErrors(['token' => 'El token es inválido o ha expirado.']);
        }
    
        return view('auth.reset-password', ['token' => $token, 'correo' => $registro->correo]);
    }
    
    public function reset(Request $request)
{
    $request->validate([
        'correo' => 'required|email',
        'password' => 'required|confirmed|min:8',
    ]);

    // Buscar al usuario usando el campo 'correo' en la tabla 'usuarios'
    $user = \App\Models\Usuario::where('correo', $request->correo)->first();

    if (!$user) {
        return back()->withErrors(['correo' => 'No se encontró el usuario.']);
    }

    // Actualizar la contraseña manualmente
    $user->contraseña = Hash::make($request->password);
    $user->save();

    // Eliminar el registro de la tabla password_resets para este correo
    DB::table('password_resets')->where('correo', $request->correo)->delete();

    return redirect()->route('login')->with('status', '¡Contraseña cambiada exitosamente!');
}

    

}

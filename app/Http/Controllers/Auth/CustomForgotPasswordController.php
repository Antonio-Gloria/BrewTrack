<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\PasswordReset; // Usa nuestro modelo personalizado
use App\Mail\PasswordResetMail;
use Carbon\Carbon;

class CustomForgotPasswordController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        // Validar que el correo exista en la tabla de usuarios
        $request->validate([
            'correo' => 'required|email|exists:usuarios,correo',
        ]);

        // Generar un token único
        $token = Str::random(60);

        // Eliminar registros anteriores para evitar duplicados
        PasswordReset::where('correo', $request->correo)->delete();

        // Insertar el nuevo token en nuestra tabla personalizada
        PasswordReset::create([
            'correo' => $request->correo,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);

        // Enviar el correo con el enlace de recuperación
        Mail::to($request->correo)->send(new PasswordResetMail($token));

        return back()->with('status', 'Se ha enviado el enlace de recuperación a tu correo.');
    }
}

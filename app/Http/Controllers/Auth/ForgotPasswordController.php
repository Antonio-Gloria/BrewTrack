<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Str;
use App\Models\PasswordReset;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        // Validación
        $request->validate(['correo' => 'required|email']);

        $usuario = \DB::table('usuarios')->where('correo', $request->correo)->first();

        if (!$usuario) {
            return back()->with('error', 'El correo proporcionado no está registrado en nuestro sistema.');
        }

        // Generar token
        $token = Str::random(60);

        // Guardar en la tabla password_resets
        PasswordReset::updateOrCreate(
            ['correo' => $request->correo],
            ['token' => $token, 'created_at' => now()]
        );

        // Enviar correo con el enlace de restablecimiento
        Mail::to($request->correo)->send(new PasswordResetMail($usuario, $token));

        return back()->with('status', 'Te hemos enviado un enlace para restablecer tu contraseña.');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class LoginController extends Controller
{
    
    protected $redirectTo = '/';

    public function showLoginForm()
    {
        if (!session()->has('url.previous')) {
            session(['url.previous' => url()->previous()]);
        }
        return view('auth.login');
    }

    protected function authenticated(Request $request, $user)
    {
        $redirectTo = session()->pull('url.previous', $this->redirectTo);
        return redirect($redirectTo);
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function username()
    {
        return 'correo';
    }

    // iniciar sesión**
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required|string',
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario) {
            return back()->withErrors(['correo' => 'El usuario no existe']);
        }

        // Verificar manualmente la contraseña
        if (!Hash::check($request->contraseña, $usuario->contraseña)) {
            return back()->withErrors(['contraseña' => 'La contraseña es incorrecta']);
        }

        // Autenticar manualmente
        Auth::login($usuario);

        switch($usuario->rol_id){
            case '1':
                return redirect('/');
            case '2':
                return redirect('/');
            case '3':
                return redirect('/productos');
            case '4':
                return redirect('/productos');
            case '5':
                return redirect('/productos');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidar la sesión y regenerar el token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

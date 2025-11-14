<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\Usuario;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion
use Illuminate\Support\Facades\File;        //manejo de archivos
use Illuminate\Support\Str;


class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.   
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Usuario.create');  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'string', 'email', 'max:200', 'unique:usuarios,correo'],
            'contraseña' => ['required', 'string', 'min:8', 'max:15', 'confirmed'],
            'telefono' => ['required', 'string', 'max:15', 'min:10'],
            'rol' => 'required'
        ]);

        $usuario = new Usuario();
        $usuario->nombre = $request->input('nombre');
        $usuario->apellido_paterno = $request->input('apellido_paterno');
        $usuario->apellido_materno = $request->input('apellido_materno');
        $usuario->correo = $request->input('correo');
        $usuario->contraseña = Hash::make($request->input('contraseña'));
        $usuario->telefono = $request->input('telefono');
        $usuario->remember_token = Str::random(60);
        $usuario->rol = 'Usuario';
        $usuario->save();
        Auth::login($usuario);
        return redirect()->route('home')->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //Abre el formulario que permite editar
        $usuario = Usuario::findOrFail($id);
        return view('usuario.edit', array(
            'usuario'=>$usuario
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Guarda la informacion del formulario de edicion
        $this->validate($request, [
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'string', 'max:15', 'min:12'],
            'contraseña_actual' => ['nullable', 'string'],
            'contraseña' => ['nullable', 'string', 'min:8'],
            'confirmar_contraseña' => ['nullable', 'same:contraseña'], // Nueva validación
            ], 
            [
            'confirmar_contraseña.same' => 'La confirmación de la contraseña no coincide.',
            ]);
        $usuario = Usuario::findOrFail($id);
        $usuario->nombre = $request->input('nombre');
        $usuario->apellido_paterno = $request->input('apellido_paterno');
        $usuario->apellido_materno = $request->input('apellido_materno');
        $usuario->telefono = $request->input('telefono');

       // Solo actualizar la contraseña si el usuario ingresó una nueva
    if ($request->filled('contraseña')) {
        if (!$request->filled('contraseña_actual')) {
            return redirect()->back()->withErrors([
                'contraseña_actual' => 'Debes ingresar tu contraseña actual para cambiarla.',
            ]);
        }

        if (!Hash::check($request->contraseña_actual, $usuario->contraseña)) {
            return redirect()->back()->withErrors([
                'contraseña_actual' => 'La contraseña actual no es correcta.',
            ]);
        }
        

        // Si la contraseña actual es correcta, actualizar la nueva contraseña
        $usuario->contraseña = Hash::make($request->contraseña);
    }
        
        $usuario->save();
        return redirect()->back()->with('success', 'Perfil actualizado correctamente.');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

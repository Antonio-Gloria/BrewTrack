<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\UsuarioAdmin;          //hacer referencia a los modelos
use App\Models\Usuario;  
use Illuminate\Support\Str;

use App\Models\Rol;       
$roles = Rol::all();  

class UsuarioAdminController extends Controller
{  
    public function deleteUsuarioAdmin($id)
    {
        $usuarioadmin = Usuario::find($id);
        if($usuarioadmin){
            $usuarioadmin->estado = 0;
            $usuarioadmin->update();
            return redirect()->route('usuarioadmins.index')->with('message', 'El usuario se ha eliminado correctamente.');
        }else{
            return redirect()->route('usuarioadmins.index')->with('message', 'El usuario que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $usuarioadmins = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('usuarioadmins.edit', $value['id']);
        $acciones = '
        <div class="btn-acciones">
            <div class="btn-circle">
                <a href="' . $actualizar . '" role="button" class="btn btn-success" title="Actualizar">
                    <i class="far fa-edit"></i>
                </a>
                <a href="" id="borrar" class="btn btn-danger btn-borrar" title="Borrar" onclick="modal(' . htmlspecialchars(json_encode($value['id'])) . ')">
              <i class="far fa-trash-alt"></i>
                </a>
            </div>
        </div>';

        $usuarioadmins[$key] = array(
            $acciones,
            $value['id'],
            $value['nombre'],
            $value['apellido_paterno'],
            $value['apellido_materno'],
            $value['correo'],
            $value['telefono'],
            $value->rol_nombre,
            $value['contraseña'],
         );
    }
    return $usuarioadmins;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $usuarioadmins = Usuario::where('estado', 1)->get();
        return view('usuarioadmin.index', ['UsuarioAdmin' =>
            $this->cargarDT($usuarioadmins)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        $roles = Rol::where('estado', 1)->get();
        return view('UsuarioAdmin.create', compact('roles'));
        return view('UsuarioAdmin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:200', 'unique:usuarios,correo'],
            'telefono' => ['required', 'string', 'max:15', 'min:10'],
            'rol_id' => 'required',
            'contraseña' => ['required', 'string', 'min:8', 'max:15'],
        ]);

        //guardar los datos
        $usuarioadmin = new Usuario();
        $usuarioadmin->nombre = $request->input('nombre');
        $usuarioadmin->apellido_paterno = $request->input('apellido_paterno');
        $usuarioadmin->apellido_materno = $request->input('apellido_materno');
        $usuarioadmin->correo = $request->input('correo');
        $usuarioadmin->telefono = $request->input('telefono');
        $usuarioadmin->rol_id = $request->input('rol_id');
        $usuarioadmin->contraseña = Hash::make($request->input('contraseña'));
        $usuarioadmin->estado = 1;
        $usuarioadmin->remember_token = ''; 
        $usuarioadmin->save();
        return redirect()->route('usuarioadmins.index')->with(array(
            'message' => 'El usuario se ha guardado correctamente.'
        ));

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)        //mostrar un registro independiente
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)        //abrir el formulario de edicion de un registro
    {
        //abre el formulario que permite edittar
        $roles = Rol::where('estado', 1)->get();
        $usuarioadmin = Usuario::findOrFail($id);
        return view('UsuarioAdmin.edit', compact('usuarioadmin', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        //guardar la informacion de edicion de un registro
    {
        //Guarda la informacion del formulario
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['required', 'string', 'max:100'],
            'correo' => ['nullable', 'string', 'email', 'max:200', 'unique:usuarios,correo'],
            'telefono' => ['required', 'string', 'max:12', 'min:12'],
            'rol_id' => 'required',
            'contraseña' => ['nullable', 'string', 'min:8'],
        ]);
    
    $usuarioadmin = Usuario::findOrFail($id);

        $usuarioadmin->nombre = $request->input('nombre');
        $usuarioadmin->apellido_paterno = $request->input('apellido_paterno');
        $usuarioadmin->apellido_materno = $request->input('apellido_materno');
        $usuarioadmin->telefono = $request->input('telefono');
        $usuarioadmin->rol_id = $request->input('rol_id');
        $usuarioadmin->estado = 1;
        $usuarioadmin->remember_token = '';

        if ($request->filled('contraseña')) {

             $usuarioadmin->contraseña = Hash::make($request->contraseña);

        }

        if ($request->filled('correo')) {

             $usuarioadmin->correo = $request->correo;

        }

        $usuarioadmin->save();
        return redirect()->route('usuarioadmins.index')->with(array(
            'message' => 'El usuario se ha actualizado correctamente.'
        ));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)         //hacer una eliminación
    {
        //
    }
    
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\Proveedor;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion

use App\Models\Suministro;       
$suministros = Suministro::all();     

use App\Models\Tipo_proveedor;
$tipo_proveedores = Tipo_proveedor::all();

class ProveedorController extends Controller
{  
    
    public function deleteProveedor($id)
    {
        $proveedor = Proveedor::find($id);
        if($proveedor){
            $proveedor->estado = 0;
            $proveedor->update();
            return redirect()->route('proveedores.index')->with('message', 'El proveedor se ha eliminado correctamente.');
        }else{
            return redirect()->route('proveedores.index')->with('message', 'El proveedor que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $proveedores = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('proveedores.edit', $value['id']);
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

        $proveedores[$key] = array(
            $acciones,
            $value['id'],
            $value['nombre'],
            $value['marca'],
            $value['telefono'],
            $value['correo'],
            $value['direccion'],
            $value->tipo_proveedor_nombre, 
            $value->suministro_nombre,
            $value['notas'],       
        );
    }
    return $proveedores;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $proveedores = Proveedor::where('estado', 1)->get();
        return view('proveedor.index', ['Proveedores' =>
            $this->cargarDT($proveedores)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        $tipo_proveedores = Tipo_proveedor::where('estado', 1)->get();       
        $suministros = Suministro::where('estado', 1)->get();
        return view('Proveedor.create', compact('tipo_proveedores', 'suministros'));     
        return view('Proveedor.create');     
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:150'],
            'marca' => ['required', 'string', 'max:150'],
            'telefono' => ['required', 'string', 'min:10', 'max:15'],
            'correo' => ['required', 'string', 'email', 'max:200'],
            'direccion' => ['required', 'string', 'max:255'],
            'tipo_proveedor_id' => 'required',
            'suministro_id' => 'required',
            'notas' => ['required', 'string', 'max:500'],
        ]);
        
        $proveedor = new Proveedor();
        $proveedor->nombre = $request->input('nombre');
        $proveedor->marca = $request->input('marca');
        $proveedor->telefono = $request->input('telefono');
        $proveedor->correo = $request->input('correo');
        $proveedor->direccion = $request->input('direccion');
        $proveedor->notas = $request->input('notas');
        $proveedor->tipo_proveedor_id = $request->input('tipo_proveedor_id');
        $proveedor->suministro_id = $request->input('suministro_id');
        $proveedor->estado = 1;
        $proveedor->save();
        return redirect()->route('proveedores.index')->with(array(
            'message' => 'El proveedor se ha guardado correctamente.'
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
    public function edit(string $id)        
    {
        
        $tipo_proveedores = Tipo_proveedor::where('estado', 1)->get();         
        $suministros = Suministro::where('estado', 1)->get();
        $proveedor = Proveedor::findOrFail($id);
        return view('Proveedor.edit', compact('tipo_proveedores', 'suministros', 'proveedor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        
    {
        
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:150'],
            'marca' => ['required', 'string', 'max:150'],
            'telefono' => ['required', 'string', 'min:10', 'max:15'],
            'correo' => ['required', 'string', 'email', 'max:200'],
            'direccion' => ['required', 'string', 'max:255'],
            'tipo_proveedor_id' => 'required',
            'suministro_id' => 'required',
            'notas' => ['required', 'string', 'max:500'],
        ]);
    
    $proveedor = Proveedor::findOrFail($id);

        $proveedor->nombre = $request->input('nombre');
        $proveedor->marca = $request->input('marca');
        $proveedor->telefono = $request->input('telefono');
        $proveedor->correo = $request->input('correo');
        $proveedor->direccion = $request->input('direccion');
        $proveedor->notas = $request->input('notas');
        $proveedor->tipo_proveedor_id = $request->input('tipo_proveedor_id');
        $proveedor->suministro_id = $request->input('suministro_id');
        $proveedor->estado = 1;
        $proveedor->save();
        return redirect()->route('proveedores.index')->with(array(
            'message' => 'El proveedor se ha actualizado correctamente.'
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

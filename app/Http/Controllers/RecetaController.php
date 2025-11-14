<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\Receta;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion

use App\Models\Producto;       
$productos = Producto::all();     

class RecetaController extends Controller
{  
    
    public function deleteReceta($id)
    {
        $receta = Receta::find($id);
        if($receta){
            $receta->estado = 0;
            $receta->update();
            return redirect()->route('recetas.index')->with('message', 'La receta se ha eliminado correctamente.');
        }else{
            return redirect()->route('recetas.index')->with('message', 'La receta que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $recetas = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('recetas.edit', $value['id']);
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

        $recetas[$key] = array(
            $acciones,
            $value['id'],
            $value->producto_nombre, 
            $value['descripcion'],
            $value['minutos_preparacion'],
            $value['instrucciones']    
        );
    }
    return $recetas;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $recetas = Receta::where('estado', 1)->get();
        return view('receta.index', ['Recetas' =>
            $this->cargarDT($recetas)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {      
        $productos = Producto::where('estado', 1)->get();
        return view('Receta.create', compact('productos'));     
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'producto_id' => 'required',
            'descripcion' => ['required', 'string', 'max:250'],
            'minutos_preparacion' => ['required', 'string'],
            'instrucciones' => ['required', 'string', 'max:250'],
        ]);
        
        $receta = new Receta();
        $receta->producto_id = $request->input('producto_id');
        $receta->descripcion = $request->input('descripcion');
        $receta->minutos_preparacion = $request->input('minutos_preparacion');
        $receta->instrucciones = $request->input('instrucciones');
        $receta->estado = 1;
        $receta->save();
        return redirect()->route('recetas.index')->with(array(
            'message' => 'La receta se ha guardado correctamente.'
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
              
        $productos = Producto::where('estado', 1)->get();
        $receta = Receta::findOrFail($id);
        return view('Receta.edit', compact('productos', 'receta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        
    {
        
        $this->validate($request, [
            'producto_id' => 'required',
            'descripcion' => ['required', 'string', 'max:250'],
            'minutos_preparacion' => ['required', 'string'],
            'instrucciones' => ['required', 'string', 'max:250'],
        ]);
    
    $receta = Receta::findOrFail($id);

        $receta->producto_id = $request->input('producto_id');
        $receta->descripcion = $request->input('descripcion');
        $receta->minutos_preparacion = $request->input('minutos_preparacion');
        $receta->instrucciones = $request->input('instrucciones');
        $receta->estado = 1;
        $receta->save();
        return redirect()->route('recetas.index')->with(array(
            'message' => 'La receta se ha actualizado correctamente.'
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

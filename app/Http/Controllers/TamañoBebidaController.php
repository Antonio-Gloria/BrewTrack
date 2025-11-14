<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\TamañoBebida;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion

class TamañoBebidaController extends Controller
{  
    
    public function deleteTamañoBebida($id)
    {
        $tamañobebida = TamañoBebida::find($id);
        if($tamañobebida){
            $tamañobebida->estado = 0;
            $tamañobebida->update();
            return redirect()->route('tamañobebidas.index')->with('message', 'El tamaño se ha eliminado correctamente.');
        }else{
            return redirect()->route('tamañobebidas.index')->with('message', 'El tamaño que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $tamañobebidas = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('tamañobebidas.edit', $value['id']);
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

        $tamañobebidas[$key] = array(
            $acciones,
            $value['id'],
            $value['nombre'],
            $value['onzas'],   
        );
    }
    return $tamañobebidas;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $tamañobebidas = TamañoBebida::where('estado', 1)->get();
        return view('tamañobebida.index', ['TamañoBebidas' =>
            $this->cargarDT($tamañobebidas)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        return view('TamañoBebida.create');      
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'nombre' => ['required', 'string', 'max:50'],
            'onzas' => ['required'],
        ]);
        
        $tamañobebida = new TamañoBebida();
        $tamañobebida->nombre = $request->input('nombre');
        $tamañobebida->onzas = $request->input('onzas');
        $tamañobebida->estado = 1;
        $tamañobebida->save();
        return redirect()->route('tamañobebidas.index')->with(array(
            'message' => 'El tamaño de bebida se ha guardado correctamente.'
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
        $tamañobebida = TamañoBebida::findOrFail($id);
        return view('TamañoBebida.edit', compact('tamañobebida'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        
    {
        
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:50'],
            'onzas' => ['required'],
        ]);
    
    $tamañobebida = TamañoBebida::findOrFail($id);

        $tamañobebida->nombre = $request->input('nombre');
        $tamañobebida->onzas = $request->input('onzas');
        $tamañobebida->estado = 1;
        $tamañobebida->save();
        return redirect()->route('tamañobebidas.index')->with(array(
            'message' => 'El tamaño de bebida se ha actualizado correctamente.'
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

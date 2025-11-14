<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\Categoria;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion
use Illuminate\Support\Facades\File;        //manejo de archivos
use Illuminate\Support\Facades\Storage;

class CategoriaController extends Controller
{  
    public function deleteCategoria($id)
    {
        $categoria = Categoria::find($id);
        if($categoria){
            $categoria->estado = 0;
            $categoria->update();
            return redirect()->route('categorias.index')->with('message', 'La categoria se ha eliminado correctamente.');
        }else{
            return redirect()->route('categorias.index')->with('message', 'La categoria que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $categorias = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('categorias.edit', $value['id']);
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

        $categorias[$key] = array(
            $acciones,
            $value['id'],
            $value['nombre']
        );
    }
    return $categorias;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $categorias = Categoria::where('estado', 1)->get();
        return view('categoria.index', ['Categorias' =>
            $this->cargarDT($categorias)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        return view('Categoria.create');     //retornar la vista de la carpeta y el archivo create
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:150'],
        ]);
        

        //guardar los datos
        $categoria = new Categoria();
        $categoria->nombre = $request->input('nombre');
        $categoria->estado = 1;
        $categoria->save();

        return redirect()->route('categorias.index')->with([
            'message' => 'La categoria se ha guardado correctamente.'
        ]);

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
        $categoria = Categoria::findOrFail($id);
        return view('Categoria.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        //guardar la informacion de edicion de un registro
    {
        //Guarda la informacion del formulario
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:150']
        ]);
    
    $categoria = Categoria::findOrFail($id);

        $categoria->nombre = $request->input('nombre');
        $categoria->estado = 1;
        $categoria->save();
        
        return redirect()->route('categorias.index')->with(array(
            'message' => 'La categoria se ha actualizado correctamente.'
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

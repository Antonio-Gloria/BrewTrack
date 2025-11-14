<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\TipoLeche;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion
use Illuminate\Support\Facades\File;        //manejo de archivos
use Illuminate\Support\Facades\Storage;

class TipoLecheController extends Controller
{  
    public function deleteTipoLeche($id)
    {
        $tipoleche = TipoLeche::find($id);
        if($tipoleche){
            $tipoleche->estado = 0;
            $tipoleche->update();
            return redirect()->route('tipoleches.index')->with('message', 'El tipo de leche se ha eliminado correctamente.');
        }else{
            return redirect()->route('tipoleches.index')->with('message', 'El tipo de leche que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $tipoleches = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('tipoleches.edit', $value['id']);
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

        $tipoleches[$key] = array(
            $acciones,
            $value['id'],
            $value['nombre'],
            $value['descripcion'],
         );
    }
    return $tipoleches;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $tipoleches = TipoLeche::where('estado', 1)->get();
        return view('tipoleche.index', ['TipoLeches' =>
            $this->cargarDT($tipoleches)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        return view('TipoLeche.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:50'],
            'descripcion' => ['required', 'string', 'max:250'],
        ]);

        //guardar los datos
        $tipoleche = new TipoLeche();
        $tipoleche->nombre = $request->input('nombre');
        $tipoleche->descripcion = $request->input('descripcion');
        $tipoleche->estado = 1;
        $tipoleche->save();
        return redirect()->route('tipoleches.index')->with(array(
            'message' => 'El tipo de leche se ha guardado correctamente.'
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
        $tipoleche = TipoLeche::findOrFail($id);
        return view('TipoLeche.edit', compact('tipoleche'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        //guardar la informacion de edicion de un registro
    {
        //Guarda la informacion del formulario
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:50'],
            'descripcion' => ['required', 'string', 'max:250'],
        ]);
    
    $tipoleche = TipoLeche::findOrFail($id);

        $tipoleche->nombre = $request->input('nombre');
        $tipoleche->descripcion = $request->input('descripcion');
        $tipoleche->estado = 1;
        $tipoleche->save();
        return redirect()->route('tipoleches.index')->with(array(
            'message' => 'El tipo de leche se ha actualizado correctamente.'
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

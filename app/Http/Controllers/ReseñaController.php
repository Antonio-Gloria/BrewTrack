<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reseña;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion
use Illuminate\Support\Fecades\File;        //manejo de archivos

class ReseñaController extends Controller
{

    public function deleteReseña($id)
    {
        $reseña = Reseña::find($id);
        if($reseña){
            $reseña->estado = 0;
            $reseña->update();
            return redirect()->route('reseñas.index')->with('message', 'La reseña se ha eliminado correctamente.');
        }else{
            return redirect()->route('reseñas.index')->with('message', 'La reseña que desea borrar no existe.');
        }
    }

    private function cargarDT($consulta)
    {
        if ($consulta->isEmpty()) {
            return [];
        }

    $reseñas = [];
    foreach ($consulta as $key => $value) {
        $acciones = '
        <div class="btn-acciones">
                <a href="" id="borrar" class="btn btn-danger btn-borrar" title="Borrar" onclick="modal(' . htmlspecialchars(json_encode($value['id'])) . ')">
              <i class="far fa-trash-alt"></i>
                </a>
            </div>
        </div>';

        $reseñas[$key] = array(
            $acciones,
            $value['id'],
            $value['usuario_id'],
            $value['comentario'],
            $value['valoracion'],
            $value['fecha'],
        );
    }
    return $reseñas;
}

    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $reseñas = Reseña::where('estado', 1)->get();
        return view('reseña.index', ['Reseñas' =>
            $this->cargarDT($reseñas)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Reseña.create');  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'comentario' => 'required',
            'valoracion' => 'required',
            'fecha' => 'required'
        ]);

        $reseña = new Reseña();
        $reseña->comentario = $request->input('comentario');
        $reseña->valoracion = $request->input('valoracion');
        $reseña->fecha = $request->input('fecha');
        $reseña->usuario_id = auth()->user()->id;
        $reseña->estado = 1;

        $reseña->save();
        return response()->json(['message' => 'Se ha enviado su reseña con éxito.']);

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

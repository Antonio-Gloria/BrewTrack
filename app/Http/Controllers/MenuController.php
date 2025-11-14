<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Obtener todas las categorías con productos activos
        $categorias = Categoria::with(['productos' => function ($query) {
            $query->where('estado', 1);
        }])->get();

        return view('menu.index', compact('categorias'));
    }

    public function filtrarProductos(Request $request){

        //validamos que se haya enviado una categoria
        $request->validate([
            'categoria' => 'nullable|exists:categorias,id',
        ]);

        //filtrar productos segun la categoria seleccionada
        $productos = [];

        if($request->categoria){
            //si se selecciona una categoria, filtramos los productos de esa categoria
            $productos = Categoria::with(['productos' => function($query) use ($request){
                $query->where('estado', 1)
                      ->where('categoria_id', $request->categoria);
            }])->find($request->categoria)->productos;
        }else{
            //si no se selecciona categoria, se muestran todos los productos
            $productos = \App\Models\Producto::where('estado', 1)->get();
        }

        //retornar en JSON
        return response()->json($productos);

    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class CarritoController extends Controller
{
    public function agregar(Request $request)
    {
        $producto = Producto::findorFail($request->producto_id);

        //verificar si hay carrito en la sesion
        $carrito =  session()->get('carrito', []);

        //si el producto ya esta en el carrito, aumenta la cantidad
        if(isset($carrito[$producto->id])){
            $carrito[$producto->id]['cantidad'] += $request->cantidad;
        }else{
            //agregar producto
            $carrito[$producto->id] = [
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'imagen' => $producto->imagen,
                'cantidad' => $request->cantidad
            ];
        }

        //guardar el carrito en la seccion
        session()->put('carrito', $carrito);

        return redirect()->route('menu.index')->with('success', 'Producto agregado al carrito');
    }
    
    public function ver()
    {
        $carrito = session()->get('carrito', []);
        return view('carrito.index', compact('carrito'));
    }

    public function eliminar($id)
    {
        $carrito = session()->get('carrito', []);

        if(isset($carrito[$id])){
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return redirect()->route('carrito.ver')->with('success', 'Producto eliminado');
    }

    public function actualizar(Request $request, $id)
    {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            if ($request->accion == 'sumar') {
                $carrito[$id]['cantidad'] += 1;
            } elseif ($request->accion == 'restar') {
                if ($carrito[$id]['cantidad'] > 1) {
                    $carrito[$id]['cantidad'] -= 1;
                }
            } elseif ($request->accion == 'escribir') {
                $cantidad = max(1, (int) $request->cantidad); // Evita valores negativos
                $carrito[$id]['cantidad'] = $cantidad;
            }

            session()->put('carrito', $carrito);

            // Calcular el total actualizado
            $totalCarrito = array_reduce($carrito, fn($total, $producto) => $total + ($producto['precio'] * $producto['cantidad']), 0);

            return response()->json([
                'success' => true,
                'cantidad' => $carrito[$id]['cantidad'] ?? 0,
                'total' => isset($carrito[$id]) ? $carrito[$id]['precio'] * $carrito[$id]['cantidad'] : 0,
                'totalCarrito' => $totalCarrito
            ]);
        }

        return response()->json(['success' => false]);
    }
}
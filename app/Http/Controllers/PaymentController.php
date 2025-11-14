<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller {

    public function create()
    {
        // 1. Obtener el carrito de la sesión
        $carrito = session()->get('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('carrito.ver')->with('error', 'Tu carrito está vacío.');
        }

        // 2. Calcular el total
        $total = array_reduce($carrito, fn($total, $producto) => $total + ($producto['precio'] * $producto['cantidad']), 0);

        // 3. Configurar Stripe
        Stripe::setApiKey(config('services.stripe.secret'));

        // 4. Crear el Payment Intent
        // Stripe maneja los montos en la unidad más pequeña (centavos)
        $paymentIntent = PaymentIntent::create([
            'amount' => $total * 100, // ¡Importante! Convertir a centavos
            'currency' => 'mxn', // o 'usd', 'eur', etc.
            'metadata' => [
                // Aquí puedes añadir IDs de usuario, etc.
                'user_id' => auth()->id() ?? 'guest',
            ]
        ]);

        // 5. Pasar el "client_secret" a la vista
        $clientSecret = $paymentIntent->client_secret;

        return view('carrito.pago', compact('clientSecret', 'total'));
    }

    public function success(Request $request)
{
    // Aquí es donde deberías:
    // 1. Guardar el pedido en tu base de datos (Pedidos, PedidoProductos, etc.)
    //    Puedes usar $request->payment_intent para obtener el ID de Stripe y verificarlo.

    // 2. Vaciar el carrito de la sesión
    session()->forget('carrito');

    // 3. Mostrar una vista de "Gracias por su compra"
    return view('carrito.success');
}
}

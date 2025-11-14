<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reseña;
use App\Models\Producto;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WelcomeController extends Controller
{
    public function index()
    {
         // Obtener reseñas con una valoración mayor o igual a 4
    $reseñas = Reseña::where('valoracion', '>=', 4)
                     ->inRandomOrder()  // Obtener aleatoriamente
                     ->take(5)  // Limitar a 5 reseñas
                     ->get();
                 
    // Solicitar publicaciones a la API de Instagram
    $response = Http::get("https://graph.instagram.com/me/media", [
        'fields' => 'id,caption,media_type,media_url,permalink', // Campos necesarios
        'access_token' => env('INSTAGRAM_TOKEN'),
    ]);
                 
    // Verifica si la respuesta es exitosa y contiene datos

     if ($response->successful()) {
            $json = $response->json();
            $posts = isset($json['data']) ? $json['data'] : [];  // Obtiene las publicaciones

            $filteredPosts = collect($posts)->filter(function ($post) {
                return isset($post['media_url']) && in_array($post['media_type'], ['IMAGE', 'VIDEO', 'CAROUSEL_ALBUM']);
            });

            $randomPosts = $filteredPosts->shuffle()->take(3);  // Selecciona 3 publicaciones aleatorias
        } else {
            Log::error('Error al obtener publicaciones de Instagram', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            $randomPosts = collect();
        }

        $idsDestacados = [1, 5, 10];

        $productosDestacados = Producto::whereIn('id', $idsDestacados)
                             ->get()
                             ->keyBy('id'); 

        // Pasa las reseñas y las publicaciones a la vista 'welcome'
        return view('welcome', compact('reseñas', 'randomPosts', 'productosDestacados'));

    }
}

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Reseña;
use App\Models\Categoria;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\CodigoQrController;

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::get('/filtrar-productos', [MenuController::class, 'filtrarProductos']);

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito', [CarritoController::class, 'ver'])->name('carrito.ver');
Route::patch('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::delete('/carrito/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::get('/checkout', [PaymentController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [PaymentController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success', [PaymentController::class, 'success'])->name('checkout.success');

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

Auth::routes();

Route::get('/productos/{id}/{slug}', [CodigoQrController::class, 'show'])->name('codigoqrs.show');

Route::resource('productos', App\Http\Controllers\ProductoController::class)->middleware('Administrador');  //usamos una ruta para guardar la informacion y generar registros, pero se hace la condicion con middleware de autenticacion
Route::resource('proveedores', App\Http\Controllers\ProveedorController::class)->middleware('Administrador');  
Route::resource('reseñas', App\Http\Controllers\ReseñaController::class)->middleware('auth');
Route::resource('tamañobebidas', App\Http\Controllers\TamañoBebidaController::class)->middleware('Administrador');  
Route::resource('tipoleches', App\Http\Controllers\TipoLecheController::class)->middleware('Administrador');
Route::resource('usuarioadmins', App\Http\Controllers\UsuarioAdminController::class)->middleware('Administrador');
Route::resource('codigoqrs', App\Http\Controllers\CodigoQrController::class)->middleware('Administrador');
Route::resource('categorias', App\Http\Controllers\CategoriaController::class)->middleware('Administrador');
Route::resource('recetas', App\Http\Controllers\RecetaController::class)->middleware('Administrador');
Route::resource('usuarios', App\Http\Controllers\UsuarioController::class);

Route::get('/imprimir', [App\Http\Controllers\GeneradorPDFController::class, 'imprimir'])->name('imprimir');
Route::get('/imprimirBD',[App\Http\Controllers\GeneradorPDFController::class, 'imprimirBD'])->name('imprimirBD');

Route::get('/historia', function () {
    return view('historia');
});

Route::get('/perfil', function () {
    return view('usuario.index');
})->middleware('auth');


Route::get('/delete-producto/{producto_id}', [
    'as' => 'deleteProducto',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\ProductoController@deleteProducto'
]);

Route::get('/delete-reseña/{reseña_id}', [
    'as' => 'deleteReseña',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\ReseñaController@deleteReseña'
]);

Route::get('/delete-proveedor/{proveedor_id}', [
    'as' => 'deleteProveedor',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\ProveedorController@deleteProveedor'
]);

Route::get('/delete-tamañobebida/{tamañobebida_id}', [
    'as' => 'deleteTamañoBebida',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\TamañoBebidaController@deleteTamañoBebida'
]);

Route::get('/delete-tipoleche/{tipoleche_id}', [
    'as' => 'deleteTipoLeche',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\TipoLecheController@deleteTipoLeche'
]);

Route::get('/delete-codigoqr/{codigoqr_id}', [
    'as' => 'deleteCodigoQr',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\CodigoQrController@deleteCodigoQr'
]);

Route::get('/delete-categoria/{categoria_id}', [
    'as' => 'deleteCategoria',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\CategoriaController@deleteCategoria'
]);

Route::get('/delete-receta/{receta_id}', [
    'as' => 'deleteReceta',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\RecetaController@deleteReceta'
]);

Route::get('/delete-usuarioadmin/{usuario_id}', [
    'as' => 'deleteUsuarioAdmin',
    'middleware' => 'auth',
    'uses' => 'App\Http\Controllers\UsuarioAdminController@deleteUsuarioAdmin'
]);

Route::get('/check-auth', function (Request $request) {
    return response()->json(['authenticated' => Auth::check()]);
});

Route::get('download-All', [App\Http\Controllers\CodigoQrController::class, 'downloadAllQrs'])
    ->name('codigoqrs.downloadAll');
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\Producto;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion
use Illuminate\Support\Facades\File;        //manejo de archivos
use Illuminate\Support\Facades\Storage;

use App\Models\Categoria;       // Importas el modelo asociado a la tabla 'categorias'
$categorias = Categoria::all();     // Obtiene todas las filas de la tabla 'categorias'

use App\Models\CodigoQr;
$codigoqrs = CodigoQr::all();

class ProductoController extends Controller
{  
    public function deleteProducto($id)
    {
        $producto = Producto::find($id);
        if($producto){
            $producto->estado = 0;
            $producto->update();
            return redirect()->route('productos.index')->with('message', 'El producto se ha eliminado correctamente.');
        }else{
            return redirect()->route('productos.index')->with('message', 'El producto que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $productos = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('productos.edit', $value['id']);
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

        $productos[$key] = array(
            $acciones,
            $value['id'],
            $value->categoria_nombre,
            $value->codigo_qr_nombre,
            $value['nombre'],
            $value['descripcion'],
            $value['precio'],
            $value['unidades'],
            $value['unidad_medida'],
            $value['opcion_bebida'] ? 'Sí' : 'No',
            '<img src="' . asset($value['imagen']) . '" alt="Imagen del producto" width="130">',
        );
    }
    return $productos;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $productos = Producto::where('estado', 1)->get();
        return view('producto.index', ['Productos' =>
            $this->cargarDT($productos)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        $categorias = Categoria::where('estado', 1)->get();         // Obtiene todas las categorías
        $codigoqrs = CodigoQr::where('estado', 1)->get();
        return view('Producto.create', compact('categorias', 'codigoqrs'));      // Pasa las categorías y codigos a la vista
        return view('Producto.create');     //retornar la vista de la carpeta producto y el archivo create
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //para guardar la información que la gente captura en el formulario
    {
        //validacion de campos requeridos
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:250'],
            'precio' => ['required', 'string'],
            'unidades' => ['required', 'string'],
            'unidad_medida' => 'required',
            'opcion_bebida' => 'nullable|boolean',
            'imagen' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'codigo_qr_id' => 'required',
            'categoria_id' => 'required'
        ]);
        

        //guardar los datos
        $producto = new Producto();
        $producto->nombre = $request->input('nombre');
        $producto->descripcion = $request->input('descripcion');
        $producto->precio = $request->input('precio');
        $producto->unidades = $request->input('unidades');
        $producto->unidad_medida = $request->input('unidad_medida');
        $producto->opcion_bebida = $request->input('opcion_bebida', 0);
        $producto->imagen = "";
        $producto->codigo_qr_id = $request->input('codigo_qr_id');
        $producto->categoria_id = $request->input('categoria_id');
        $producto->estado = 1;
        $producto->save();

        $file = $request->file('imagen');

        // Leer contenido del png
        $Data = file_get_contents($file->getRealPath());

        // Crear nombre y ruta
        $FileName = '/Productos/producto_' . $producto->id . '.png';

        //Guardar el archivo
        Storage::disk('public')->put($FileName, $Data);

        // Guardar ruta en la base de datos
        $producto->imagen = '/storage/Imagenes' . $FileName;
        $producto->save();

        return redirect()->route('productos.index')->with([
            'message' => 'El producto se ha guardado correctamente.'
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
        //abre el formulario que permite edittar
        $categorias = Categoria::where('estado', 1)->get();         // Obtiene todas las categorías
        $codigoqrs = CodigoQr::where('estado', 1)->get();
        $producto = Producto::findOrFail($id);
        return view('Producto.edit', compact('categorias', 'codigoqrs', 'producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)        //guardar la informacion de edicion de un registro
    {
        //Guarda la informacion del formulario
        $this->validate($request, [
            'nombre'=> ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:250'],
            'precio' => ['required', 'string'],
            'unidades' => ['required', 'string'],
            'unidad_medida' => 'required',
            'opcion_bebida' => 'nullable|boolean',
            'imagen' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'codigo_qr_id' => 'required',
            'categoria_id' => 'required'
        ]);
    
    $producto = Producto::findOrFail($id);

 // Si el usuario sube una nueva imagen
    if ($request->hasFile('imagen')) {
        // Eliminar imagen anterior si existe
        if (!empty($producto->imagen)) {
            $rutaAnterior = str_replace('/storage/Imagenes', '', $producto->imagen); // ej: Productos/producto_1.png
            if (Storage::disk('public')->exists($rutaAnterior)) {
                Storage::disk('public')->delete($rutaAnterior);
            }
        }

        // Guardar nueva imagen
        $file = $request->file('imagen');
        $data = file_get_contents($file->getRealPath());
        $fileName = '/Productos/producto_' . $producto->id . '.png';
        Storage::disk('public')->put($fileName, $data);

        // Actualizar ruta en la base de datos
        $producto->imagen = '/storage/Imagenes' . $fileName;
    }

        $producto->nombre = $request->input('nombre');
        $producto->descripcion = $request->input('descripcion');
        $producto->precio = $request->input('precio');
        $producto->unidades = $request->input('unidades');
        $producto->unidad_medida = $request->input('unidad_medida');
        $producto->opcion_bebida = $request->input('opcion_bebida');
        $producto->codigo_qr_id = $request->input('codigo_qr_id');
        $producto->categoria_id = $request->input('categoria_id');
        $producto->estado = 1;
        $producto->save();
        
        return redirect()->route('productos.index')->with(array(
            'message' => 'El producto se ha actualizado correctamente.'
        ));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)         //hacer una eliminación
    {
        //
    }

    public function ProductosDestacados()
    {

        $idsDestacados = [1, 5, 7];

        $productos = Producto::whereIn('id', $idsDestacados)
                             ->get()
                             ->keyBy('id'); 

        return view('welcome', [
            'productosDestacados' => $productos
        ]);
    }
    
}

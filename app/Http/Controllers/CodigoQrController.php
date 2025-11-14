<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;       //request para solicitudes al servidor
use App\Models\CodigoQr;          //hacer referencia a los modelos
use Illuminate\Support\Facades\Auth;        //autenticacion
use Illuminate\Support\Facades\File;        //manejo de archivos
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd; // o usar PngImageBackEnd si GD/Imagick está disponible
use ZipArchive;

class CodigoQrController extends Controller
{  
    public function deleteCodigoQr($id)
    {
        $codigoqr = CodigoQr::find($id);
        if($codigoqr){
            $codigoqr->estado = 0;
            $codigoqr->update();
            return redirect()->route('codigoqrs.index')->with('message', 'El QR se ha eliminado correctamente.');
        }else{
            return redirect()->route('codigoqrs.index')->with('message', 'El QR que desea borrar no existe.');
        }
    }

private function cargarDT($consulta)
{
    if ($consulta->isEmpty()) {
        return [];
    }

    $productos = [];
    foreach ($consulta as $key => $value) {
        $actualizar = route('codigoqrs.edit', $value['id']);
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

        $codigoqrs[$key] = array(
            $acciones,
            $value['id'],
            $value['url'],
            $value['nombre'],
            $value['descripcion'],
            $value['recomendacion'],
            '<img src="' . asset($value['imagen']) . '" alt="Imagen del producto" width="130">',
        );
    }
    return $codigoqrs;
}


    /**
     * Display a listing of the resource.
     */
    public function index()     //mostrar lo que queramos al mandar a la ruta
    {
        $codigoqrs = CodigoQr::where('estado', 1)->get();
        return view('codigoqr.index', ['CodigoQrs' =>
            $this->cargarDT($codigoqrs)]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()    //abrir dato de captura
    {
        return view('CodigoQr.create');     //retornar la vista de la carpeta producto y el archivo create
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
            'recomendacion' => ['required', 'string'],
            'imagen' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048'
        ]);
        
        $nombreArchivo = time() . '.' . $request->file('imagen')->getClientOriginalExtension();
        $ruta = $request->file('imagen')->storeAs('/CodigoQr/Fotos/', $nombreArchivo);
        $rutaDB = '/storage/Imagenes/CodigoQr/Fotos/' . $nombreArchivo;

        //guardar los datos
        $codigoqr = new CodigoQr();
        $codigoqr->nombre = $request->input('nombre');
        $codigoqr->descripcion = $request->input('descripcion');
        $codigoqr->recomendacion = $request->input('recomendacion');
        $codigoqr->imagen = "";
        $codigoqr->url = '';
        $codigoqr->imagenqr = '';
        $codigoqr->estado = 1;
        $codigoqr->save();

        $file = $request->file('imagen');

        // Leer contenido del png
        $Data = file_get_contents($file->getRealPath());

        // Crear nombre y ruta
        $FileName = '/CodigoQr/Fotos/foto_' . $codigoqr->id . '.png';

        //Guardar el archivo
        Storage::disk('public')->put($FileName, $Data);

        // Guardar ruta en la base de datos
        $codigoqr->imagen = '/storage/Imagenes' . $FileName;

        // 2. Generar Slug y URL con el ID
        $nombreSlug = Str::slug($request->input('nombre'));
        $urlCompleta = url('/') . '/productos/' . $codigoqr->id . '/' . $nombreSlug;

        // 3. Asignar la URL y realizar el SEGUNDO GUARDADO para persistir la URL
        $codigoqr->url = $urlCompleta;
        $codigoqr->save();

        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd() // si no quieres depender de GD
        );

        $writer = new Writer($renderer);
        $qrCodeData = $writer->writeString($urlCompleta);

        // Guardar el QR
        $qrFileName = '\CodigoQr\Codigos\qr_' . $codigoqr->id . '.svg'; // SVG en vez de PNG
        Storage::disk('public')->put($qrFileName, $qrCodeData);
        $codigoqr->imagenqr = '/storage/' . $qrFileName;
        $codigoqr->save();

        return redirect()->route('codigoqrs.index')->with([
            'message' => 'El QR se ha guardado correctamente.'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id, string $slug = null)
    {
        // Buscar el código QR por ID
        $codigoqr = CodigoQr::findOrFail($id);

        // Verificar que esté activo
        if ($codigoqr->estado == 0) {
            abort(404);
        }

        // Retornar la vista pública con los datos del QR
        return view('CodigoQr.show', compact('codigoqr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)        //abrir el formulario de edicion de un registro
    {
        $codigoqr = CodigoQr::findOrFail($id);
        return view('CodigoQr.edit', compact('codigoqr'));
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
            'recomendacion' => ['required', 'string'],
            'imagen' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        ]);
    
    $codigoqr = CodigoQr::findOrFail($id);

    // Si el usuario sube una nueva imagen
    if ($request->hasFile('imagen')) {
        // Eliminar imagen anterior si existe
        if (!empty($codigoqr->imagen)) {
            $rutaAnterior = str_replace('/storage/Imagenes', '', $codigoqr->imagen); // ej: Productos/producto_1.png
            if (Storage::disk('public')->exists($rutaAnterior)) {
                Storage::disk('public')->delete($rutaAnterior);
            }
        }

        // Guardar nueva imagen
        $file = $request->file('imagen');
        $data = file_get_contents($file->getRealPath());
        $fileName = '\CodigoQr\Fotos\fotos_' . $codigoqr->id . '.png';
        Storage::disk('public')->put($fileName, $data);

        // Actualizar ruta en la base de datos
        $codigoqr->imagen = '/storage/Imagenes' . $fileName;
    }

        $codigoqr->nombre = $request->input('nombre');
        $codigoqr->descripcion = $request->input('descripcion');
        $codigoqr->recomendacion = $request->input('recomendacion');
        $codigoqr->save();

        // 2. Generar Slug y URL con el ID
        $nombreSlug = Str::slug($request->input('nombre'));
        $urlCompleta = url('/') . '/productos/' . $codigoqr->id . '/' . $nombreSlug;

        // 3. Asignar la URL y realizar el SEGUNDO GUARDADO para persistir la URL
        $codigoqr->url = $urlCompleta;
        $codigoqr->save();

        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd() 
        );

        $writer = new Writer($renderer);
        $qrCodeData = $writer->writeString($urlCompleta);

        // Guardar el QR
        $qrFileName = '\CodigoQr\Codigos\qr_' . $codigoqr->id . '.svg'; // SVG en vez de PNG
        Storage::disk('public')->put($qrFileName, $qrCodeData);
        $codigoqr->imagenqr = '/storage/' . $qrFileName;
        $codigoqr->save();

        return redirect()->route('codigoqrs.index')->with(array(
            'message' => 'El QR se ha actualizado correctamente.'
        ));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)         //hacer una eliminación
    {
        //
    }

// En app/Http/Controllers/CodigoQrController.php

    /**
     * Comprime y descarga TODOS los archivos de la carpeta de QRs.
     */
    public function downloadAllQrs()
    {
        // 1. Esta es la ruta a tu carpeta REAL en el storage
        $sourceFolderPath = storage_path('\Imagenes\CodigoQr\Fotos');
        if (!File::isDirectory($sourceFolderPath)) {
            // Si la carpeta NO existe, regresa con un mensaje de error
            return redirect()->back()->with('error', 'Error: La carpeta de QRs no se encuentra en el servidor. Revisa la ruta.');
        }

        // 3. Obtener TODOS los archivos de esa carpeta
        $files = File::files($sourceFolderPath);

        // 4. Comprobar si hay archivos para descargar
        if (empty($files)) {
            // Si la carpeta está VACÍA, regresa con un mensaje de error
            return redirect()->back()->with('error', 'No hay imágenes QR en la carpeta para descargar.');
        }

        // 5. Definir el nombre y la ruta temporal del zip (se crea en storage/app)
        $zipFileName = 'todos_los_codigos_qr.zip';
        $zipPath = storage_path('app/' . $zipFileName);

        // 6. Crear el archivo Zip
        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            // Si no se puede CREAR el zip, regresa con un error
            return redirect()->back()->with('error', 'Error: No se pudo crear el archivo zip. Revisa los permisos.');
        }

        // 7. Añadir cada archivo de la carpeta al zip
        foreach ($files as $file) {
            $zip->addFile($file->getPathname(), $file->getFilename());
        }

        // 8. Cerrar el zip
        $zip->close();

        // 9. ¡ÉXITO! Enviar el zip al navegador y borrarlo del servidor después.
        // Esto es lo que hace que la descarga aparezca SIN cambiar de página.
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
   }
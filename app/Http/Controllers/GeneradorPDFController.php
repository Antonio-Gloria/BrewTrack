<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use App\Models\Reseña;

class GeneradorPDFController extends Controller
{
    public function imprimir(){
        $today=Carbon::now()->format('d/m/Y');
        $pdf = \PDF::loadView('PDF/ejemplo', compact('today'));
        return $pdf->download('ejemplo.pdf');
   }

   public function imprimirBD(){
    $reseñas = Reseña::all();
    $pdf=\PDF::loadview('PDF/ejemplobd', compact('reseñas'));
    return $pdf->download('ejemplobd.pdf');
}   


}

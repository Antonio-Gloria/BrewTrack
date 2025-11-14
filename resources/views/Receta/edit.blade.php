@extends('adminlte::page')
@section('title', 'BrewTrack') 
@section('content') 

<!-- Bootstrap CSS -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

<div class="bg-white py-4">
  <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:max-w-7xl lg:px-8">

<div class="row mb-4">
  <h2>Editar <span class="text-danger">{{ $receta->producto_nombre }}</span></h2>
</div>
<form action="{{ route('recetas.update', $receta->id) }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
  @csrf <!-- Protección contra ataques ya implementado en laravel  https://www.welivesecurity.com/la-es/2015/04/21/vulnerabilidad-cross-site-request-forgery-csrf/-->
  @method('PUT')
  @if($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach($errors->all() as $error)
                  <li>{{$error}}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <div class="col-md-6">
    <label for="producto" class="form-label">Producto</label>
    <select id="producto" class="form-select @error('producto') is-invalid @enderror" name="producto_id" required>
      <option disabled {{ is_null($receta->producto_id) ? 'selected' : '' }}>Selecciona un producto</option>
      @foreach($productos as $producto)
        <option value="{{ $producto->id }}" {{ $receta->producto_id == $producto->id ? 'selected' : '' }}>
          {{ $producto->nombre }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-7">
    <label for="descripcion">Descripción</label>
    <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion">{{$receta->descripcion}}</textarea>
  </div>

  <div class="col-md-2">
    <label for="minutos_preparacion" class="form-label">Tiempo preparación (minutos)</label>
    <input type="number" step=".01" max='999.99' min="0" class="form-control @error('minutos_preparacion') is-invalid @enderror" id="minutos_preparacion" name="minutos_preparacion" value="{{$receta->minutos_preparacion}}">
  </div>

  <div class="col-md-7">
    <label for="instrucciones">Instrucciones</label>
    <textarea class="form-control @error('instrucciones') is-invalid @enderror" id="instrucciones" name="instrucciones">{{$receta->instrucciones}}</textarea>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>

</form>

  </div>
</div>
 
@endsection
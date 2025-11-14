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
  <h2>Editar <span class="text-danger">{{ $producto->nombre }}</span></h2>
</div>
<form action="{{ route('productos.update', $producto->id) }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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

  <div class="col-md-7">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{$producto->nombre}}">
  </div>

  <div class="col-md-6">
    <label for="categoria" class="form-label">Categoría</label>
    <select id="categoria" class="form-select @error('categoria') is-invalid @enderror" name="categoria_id" required>
      <option disabled {{ is_null($producto->categoria_id) ? 'selected' : '' }}>Selecciona una categoria</option>
      @foreach($categorias as $categoria)
        <option value="{{ $categoria->id }}" {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
          {{ $categoria->nombre }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-6">
    <label for="codigo_qr" class="form-label">Codigo QR</label>
    <select id="codigo_qr" class="form-select @error('codigo_qr') is-invalid @enderror" name="codigo_qr_id" required>
      <option disabled {{ is_null($producto->codigo_qr_id) ? 'selected' : '' }}>Selecciona un QR</option>
      @foreach($codigoqrs as $codigo_qr)
        <option value="{{ $codigo_qr->id }}" {{ $producto->codigo_qr_id == $codigo_qr->id ? 'selected' : '' }}>
          {{ $codigo_qr->nombre }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-7">
    <label for="descripcion">Descripción</label>
    <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion">{{$producto->descripcion}}</textarea>
  </div>

<div class="col-md-6">
  <label for="unidad_medida" class="form-label">Medida de la unidad</label>
  <select class="form-select @error('unidad_medida') is-invalid @enderror" id="unidad_medida" name="unidad_medida">
    <option disabled {{ old('unidad_medida', $producto->unidad_medida) ? '' : 'selected' }}>Selecciona una medida</option>
    <option value="Litros" {{ old('unidad_medida', $producto->unidad_medida) == 'Litros' ? 'selected' : '' }}>Litros</option>
    <option value="Kilogramos" {{ old('unidad_medida', $producto->unidad_medida) == 'Kilogramos' ? 'selected' : '' }}>Kilogramos</option>
    <option value="Piezas" {{ old('unidad_medida', $producto->unidad_medida) == 'Piezas' ? 'selected' : '' }}>Piezas</option>
  </select>
</div>


  <div class="col-md-2">
      <label for="unidades" class="form-label">Unidades</label>
      <input type="number" step=".01" max='9999.99' min="0" class="form-control @error('unidades') is-invalid @enderror" id="unidades" name="unidades" value="{{$producto->unidades}}">
  </div>

  <div class="col-md-2">
    <label for="precio" class="form-label">Precio</label>
    <input type="number" step=".01" max='9999.99' min="0" class="form-control @error('precio') is-invalid @enderror" id="precio" name="precio" value="{{$producto->precio}}">
  </div>

  <div class="mb-3">
    <label for="imagen" class="form-label">Imagen</label>
    <div class="d-flex align-items-center gap-3">
      @if($producto->imagen)
        <img src="{{ asset($producto->imagen) }}" 
            alt="Imagen del producto" 
            width="150" 
            class="rounded border" 
            style="cursor:pointer"
            data-bs-toggle="modal" 
            data-bs-target="#imagenModal">
      @endif
      <input type="file" class="form-control w-auto" id="imagen" name="imagen" accept="image/*">
    </div>
  </div>

  <div class="modal fade" id="imagenModal" tabindex="-1" aria-labelledby="imagenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center">
          <img src="{{ asset($producto->imagen) }}" alt="Imagen ampliada" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="form-check">
      <input type="hidden" name="opcion_bebida" value="0">
      <input class="form-check-input" type="checkbox" id="opcion_bebida" name="opcion_bebida" value="1"
        {{ old('opcion_bebida', $producto->opcion_bebida ?? 0) == 1 ? 'checked' : '' }}>
      
      <label class="form-check-label" for="opcion_bebida">
        ¿El producto es una bebida?
      </label>
    </div>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>

</form>

  </div>
</div>
 
@endsection
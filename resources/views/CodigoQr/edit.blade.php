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
  <h2>Editar <span class="text-danger">{{ $codigoqr->nombre }}</span></h2>
</div>
<form action="{{ route('codigoqrs.update', $codigoqr->id) }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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
    <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{$codigoqr->nombre}}">
  </div>

  <div class="col-md-7">
    <label for="descripcion">Descripción</label>
    <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion">{{$codigoqr->descripcion}}</textarea>
  </div>

  <div class="col-md-7">
    <label for="descripcion">Recomendación</label>
    <textarea class="form-control @error('recomendacion') is-invalid @enderror" id="recomendacion" name="recomendacion">{{$codigoqr->recomendacion}}</textarea>
  </div>

  <div class="mb-3">
    <label for="imagen" class="form-label">Imagen</label>
    <div class="d-flex align-items-center gap-3">
      @if($codigoqr->imagen)
        <img src="{{ asset($codigoqr->imagen) }}" 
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
          <img src="{{ asset($codigoqr->imagen) }}" alt="Imagen ampliada" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>
</form>

  </div>
</div>
 
@endsection
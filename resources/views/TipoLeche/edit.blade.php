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
  <h2>Editar <span class="text-danger">{{ $tipoleche->nombre }}</span></h2>
</div>
<form action="{{ route('tipoleches.update', $tipoleche->id) }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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
    <input type="text" class="form-control @error('nombre') is-invalid @enderror"" id="nombre" name="nombre" value="{{$tipoleche->nombre}}">
  </div>

  <div class="col-md-7">
    <label for="descripcion">Descripción</label>
    <textarea class="form-control @error('nombre') is-invalid @enderror"" id="descripcion" name="descripcion">{{$tipoleche->descripcion}}</textarea>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>
</form>

  </div>
</div>
 
@endsection
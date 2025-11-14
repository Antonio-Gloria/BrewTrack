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
  <h2>Editar <span class="text-danger">{{ $usuarioadmin->nombre }}</span></h2>
</div>
<form action="{{ route('usuarioadmins.update', $usuarioadmin->id) }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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
    <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{$usuarioadmin->nombre}}">
  </div>

  <div class="col-md-7">
    <label for="apellido_paterno" class="form-label">Apellido paterno</label>
    <input type="text" class="form-control @error('apellido_paterno') is-invalid @enderror" id="apellido_paterno" name="apellido_paterno" value="{{$usuarioadmin->apellido_paterno}}">
  </div>

  <div class="col-md-7">
    <label for="apellido_materno" class="form-label">Apellido materno</label>
    <input type="text" class="form-control @error('apellido_materno') is-invalid @enderror" id="apellido_materno" name="apellido_materno" value="{{$usuarioadmin->apellido_materno}}">
  </div>

  <div class="col-md-6">
    <label for="correo" class="form-label">Correo</label>
    <input type="email" class="form-control @error('correo') is-invalid @enderror"" id="correo" name="correo" placeholder="Ingresa si deseas cambiar el correo">
  </div>

  <div class="col-md-5">
    <label for="telefono" class="form-label">Teléfono</label>
    <input type="tel" class="form-control @error('telefono') is-invalid @enderror"" maxlength="15" id="telefono" name="telefono" value="{{$usuarioadmin->telefono}}"
    oninput="this.value = this.value.replace(/\s+/g, '')">
  </div>

  <div class="col-md-5">
    <label for="contraseña" class="block text-gray-700 dark:text-gray-300 font-medium">Nueva contraseña</label>
    <input type="password" id="contraseña" name="contraseña" 
      class="form-control @error('contraseña') is-invalid @enderror" placeholder="Ingresa si deseas cambiar la contraseña">
  </div>

  <div class="col-md-6">
    <label for="rol" class="form-label">Tipo de rol</label>
    <select id="rol" class="form-select @error('rol_id') is-invalid @enderror"" name="rol_id" required>
        <option disabled {{ is_null($usuarioadmin->rol_id) ? 'selected' : '' }}>Selecciona un rol</option>
        @foreach($roles as $rol)
            <option value="{{ $rol->id }}" {{ $usuarioadmin->rol_id == $rol->id ? 'selected' : '' }}>
                {{ $rol->nombre }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Guardar</button>
  </div>
</form>

  </div>
</div>
 
@endsection
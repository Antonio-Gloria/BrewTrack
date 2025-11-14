@extends('adminlte::page')
@section('content') 

<!-- Bootstrap CSS -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<!-- Bootstrap JS -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

<div class="bg-white py-4">
  <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:max-w-7xl lg:px-8">

    <!-- Título -->
    <div class="row mb-4">
      <h2 class="mb-3">Guardar un nuevo usuario</h2>
    </div>

    <!-- Formulario -->
    <div class="row">
      <div class="col-12">
        <form action="{{ route('usuarioadmins.store') }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
          @csrf

          @if($errors->any())
              <div class="alert alert-danger w-100">
                  <ul>
                      @foreach($errors->all() as $error)
                          <li>{{$error}}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          <div class="col-md-7">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror"" id="nombre" name="nombre" value="{{old('nombre')}}">
          </div>

           <div class="col-md-7">
            <label for="apellido_paterno" class="form-label">Apellido paterno</label>
            <input type="text" class="form-control @error('apellido_paterno') is-invalid @enderror"" id="apellido_paterno" name="apellido_paterno" value="{{old('apellido_paterno')}}">
          </div>

           <div class="col-md-7">
            <label for="apellido_materno" class="form-label">Apellido materno</label>
            <input type="text" class="form-control @error('apellido_materno') is-invalid @enderror" id="apellido_materno" name="apellido_materno" value="{{old('apellido_materno')}}">
          </div>

          <div class="col-md-6">
            <label for="correo" class="form-label">Correo</label>
            <input type="email" class="form-control @error('correo') is-invalid @enderror" id="correo" name="correo" value="{{old('correo')}}">
          </div>

           <div class="col-md-5">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="tel" class="form-control @error('telefono') is-invalid @enderror" maxlength="15" id="telefono" name="telefono" value="{{old('telefono')}}"
            oninput="this.value = this.value.replace(/\s+/g, '')">
          </div>

           <div class="col-md-5">
            <label for="contraseña" class="form-label">Contraseña</label>
            <input type="tel" class="form-control @error('contraseña') is-invalid @enderror" id="contraseña" name="contraseña">
          </div>

           <div class="col-md-6">
            <label for="rol" class="form-label">Rol</label>
            <select id="rol" class="form-select @error('rol_id') is-invalid @enderror" name="rol_id" required>
              <option disabled selected>Selecciona un rol</option>
              @foreach($roles as $rol)
                  <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

@endsection

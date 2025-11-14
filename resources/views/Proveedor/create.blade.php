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
      <h2 class="mb-3">Guardar un nuevo proveedor</h2>
    </div>

    <!-- Formulario -->
    <div class="row">
      <div class="col-12">
        <form action="{{ route('proveedores.store') }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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

          <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{old('nombre')}}">
          </div>

          <div class="col-md-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" class="form-control @error('marca') is-invalid @enderror" id="marca" name="marca" value="{{old('marca')}}">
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

          <div class="col-md-7">
            <label for="direccion" class="form-label">Dirección</label>
            <input type="text" class="form-control @error('direccion') is-invalid @enderror" id="direccion" name="direccion" value="{{old('direccion')}}">
          </div>

          <div class="col-md-6">
            <label for="tipo_proveedor" class="form-label">Tipo de proveedor</label>
            <select id="tipo_proveedor" class="form-select @error('tipo_proveedor_id') is-invalid @enderror" name="tipo_proveedor_id" required>
              <option disabled selected>Selecciona un tipo</option>
              @foreach($tipo_proveedores as $tipo_proveedor)
                  <option value="{{ $tipo_proveedor->id }}">{{ $tipo_proveedor->nombre }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label for="suministro" class="form-label">Frecuencia de suministro</label>
            <select id="suministro" class="form-select @error('suministro_id') is-invalid @enderror" name="suministro_id" required>
              <option disabled selected>Selecciona un suministro</option>
              @foreach($suministros as $suministro)
                  <option value="{{ $suministro->id }}">{{ $suministro->nombre }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-8">
            <label for="notas" class="form-label">Notas</label>
            <textarea id="notas" name="notas" class="form-control @error('notas') is-invalid @enderror" rows="3" placeholder="Escribe tus notas aquí...">{{ old('notas') }}</textarea>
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

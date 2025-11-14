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
      <h2>Editar <span class="text-danger">{{ $proveedor->nombre }}</span></h2>
    </div>

    <form action="{{ route('proveedores.update', $proveedor->id) }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
      @csrf 
      @method('PUT')

      @if($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

      <div class="col-md-6">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ $proveedor->nombre }}">
      </div>

      <div class="col-md-3">
        <label for="marca" class="form-label">Marca</label>
        <input type="text" class="form-control @error('marca') is-invalid @enderror" id="marca" name="marca" value="{{ $proveedor->marca }}">
      </div>

      <div class="col-md-6">
        <label for="correo" class="form-label">Correo</label>
        <input type="email" class="form-control @error('correo') is-invalid @enderror" id="correo" name="correo" value="{{ $proveedor->correo }}">
      </div>

      <div class="col-md-5">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="tel" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ $proveedor->telefono }}" oninput="this.value = this.value.replace(/\s+/g, '')">
      </div>

      <div class="col-md-7">
        <label for="direccion" class="form-label">Dirección</label>
        <input type="text" class="form-control @error('direccion') is-invalid @enderror" id="direccion" name="direccion" value="{{ $proveedor->direccion }}">
      </div>

      <div class="col-md-6">
        <label for="tipo_proveedor" class="form-label">Tipo de proveedor</label>
        <select id="tipo_proveedor" class="form-select @error('tipo_proveedor') is-invalid @enderror" name="tipo_proveedor_id" required>
            <option disabled {{ is_null($proveedor->tipo_proveedor_id) ? 'selected' : '' }}>Selecciona un tipo</option>
            @foreach($tipo_proveedores as $tipo_proveedor)
                <option value="{{ $tipo_proveedor->id }}" {{ $proveedor->tipo_proveedor_id == $tipo_proveedor->id ? 'selected' : '' }}>
                    {{ $tipo_proveedor->nombre }}
                </option>
            @endforeach
        </select>
      </div>

      <div class="col-md-6">
        <label for="suministro" class="form-label">Frecuencia de suministro</label>
        <select id="suministro" class="form-select @error('suministro') is-invalid @enderror" name="suministro_id" required>
            <option disabled {{ is_null($proveedor->suministro_id) ? 'selected' : '' }}>Selecciona un suministro</option>
            @foreach($suministros as $suministro)
                <option value="{{ $suministro->id }}" {{ $proveedor->suministro_id == $suministro->id ? 'selected' : '' }}>
                    {{ $suministro->nombre }} 
                </option>
            @endforeach
        </select>
      </div>

      <div class="col-md-7">
        <label for="notas">Notas</label>
        <textarea class="form-control @error('notas') is-invalid @enderror" id="notas" name="notas">{{ $proveedor->notas }}</textarea>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </form>

  </div>
</div>
 
@endsection

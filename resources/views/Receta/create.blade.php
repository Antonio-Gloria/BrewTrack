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
      <h2 class="mb-3">Guardar una nueva receta</h2>
    </div>

    <!-- Formulario -->
    <div class="row">
      <div class="col-12">
        <form action="{{ route('recetas.store') }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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
            <label for="alimento" class="form-label">Producto</label>
            <select id="alimento" class="form-select @error('producto_id') is-invalid @enderror" name="producto_id" required>
              <option disabled selected>Selecciona un producto</option>
              @foreach($productos as $producto)
                  <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-7">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion">{{old('descripcion')}}</textarea>
          </div>

          <div class="col-md-2">
            <label for="minutos_preparacion" class="form-label">Tiempo preparación (minutos)</label>
            <input type="number" step=".01" max='999.99' min="1" class="form-control @error('minutos_preparacion') is-invalid @enderror" id="minutos_preparacion" name="minutos_preparacion" value="{{old('minutos_preparacion')}}">
          </div>

          <div class="col-md-7">
            <label for="instrucciones">Instrucciones</label>
            <textarea class="form-control @error('instrucciones') is-invalid @enderror" id="instrucciones" name="instrucciones">{{old('instrucciones')}}</textarea>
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

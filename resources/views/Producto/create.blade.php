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
      <h2 class="mb-3">Guardar un nuevo producto</h2>
    </div>

    <!-- Formulario -->
    <div class="row">
      <div class="col-12">
        <form action="{{ route('productos.store') }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{old('nombre')}}">
          </div>

          <div class="col-md-6">
            <label for="categoria" class="form-label">Categoría</label>
            <select id="categoria" class="form-select @error('categoria_id') is-invalid @enderror" name="categoria_id" required>
              <option disabled selected>Selecciona una categoria</option>
              @foreach($categorias as $categoria)
                  <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label for="codigo_qr" class="form-label">Código QR</label>
            <select id="codigo_qr" class="form-select @error('codigo_qr') is-invalid @enderror" name="codigo_qr_id" required>
              <option disabled selected>Selecciona un código QR</option>
              @foreach($codigoqrs as $codigo_qr)
                  <option value="{{ $codigo_qr->id }}">{{ $codigo_qr->nombre }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-7">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion">{{old('descripcion')}}</textarea>
          </div>

          <div class="col-md-6">
            <label for="unidad_medida" class="form-label">Medida de la unidad</label>
            <select class="form-select @error('unidad_medida') is-invalid @enderror" id="unidad_medida" name="unidad_medida">
              <option disabled selected>Selecciona una medida</option>
              <option>Litros</option>
              <option>Kilogramos</option>
              <option>Piezas</option>
            </select>
          </div>

          <div class="col-md-2">
            <label for="unidades" class="form-label">Unidades</label>
            <input type="number" step=".01" max='9999.99' min="0" class="form-control @error('unidades') is-invalid @enderror" id="unidades" name="unidades" value="{{old('unidades')}}">
          </div>

          <div class="col-md-2">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step=".01" max='9999.99' min="0" class="form-control @error('precio') is-invalid @enderror" id="precio" name="precio" value="{{old('precio')}}">
          </div>

          <div class="col-md-6">
            <label for="imagen" class="form-label">Imagen</label>
            <input type="file" class="form-control @error('imagen') is-invalid @enderror"" id="imagen" name="imagen" accept="image/*">
          </div>
          
          <div class="col-12">
            <div class="form-check">
              <input type="hidden" id="opcion_bebida" name="opcion_bebida" value="0">
              <input class="form-check-input" type="checkbox" id="opcion_bebida" name="opcion_bebida" value="1">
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

  </div>
</div>

@endsection

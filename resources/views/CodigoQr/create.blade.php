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
      <h2 class="mb-3">Guardar un nuevo QR</h2>
    </div>

    <!-- Formulario -->
    <div class="row">
      <div class="col-12">
        <form action="{{ route('codigoqrs.store') }}" method="post" enctype="multipart/form-data" class="row g-3 p-4 border rounded shadow-sm bg-light">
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

          <div class="col-md-7">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion">{{old('descripcion')}}</textarea>
          </div>

          <div class="col-md-7">
            <label for="descripcion">Recomendación</label>
            <textarea class="form-control @error('recomendacion') is-invalid @enderror" id="recomendacion" name="recomendacion">{{old('recomendacion')}}</textarea>
          </div>

          <div class="col-md-6">
            <label for="imagen" class="form-label">Imagen del producto</label>
            <input type="file" class="form-control @error('imagen') is-invalid @enderror"" id="imagen" name="imagen" accept="image/*">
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

<title>{{ config('app.name') }}</title>
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/favicon.ico') }}" type="image/x-icon">
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/favicon32x32.png') }}" sizes="32x32">
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/android192x192.png') }}" sizes="192x192">
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/android512x512.png') }}" sizes="512x512">


<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@vite('resources/css/app.css')

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuario</title>
    <!-- Incluir CSS de AdminLTE -->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('{{ asset('/storage/Imagenes/Genericas/17.jpg') }}') no-repeat center center fixed;
            background-size: cover;
        }
        .register-box {
            width: 400px;
        }
        .register-card-body {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            background-color: #1f2937;
            color: white;
        }
        .register-logo img {
            width: 150px; 
            height: auto; 
            display: block; 
            margin: 0 auto 30px; 
        }
        .form-label, .form-check-label, .login-box-msg {
            color: white;
        }
        .form-control {
            background-color: #374151;
            color: white;
            border: none;
        }
        .form-control:focus {
            background-color: #4b5563;
            color: white;
        }
        .btn-primary {
            background-color: #d97706;
            border: none;
        }
        .btn-primary:hover {
            background-color: #b45309;
        }
        .input-group-text {
            min-width: 42px; /* Asegura que todos tengan el mismo ancho */
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #374151;
            color: white;
            border: none;
        }
    </style>
</head>

<body>
    <div class="register-box">
        <div class="register-logo">
            <a href="{{ url('/') }}"><img src="/storage/Imagenes/Icono/Logo1sinfondo.png"></a>
        </div>
        <div class="card">
            <div class="card-body register-card-body">
                <p class="reset-box-msg">Regístrate como nuevo usuario</p>
    
                <form action="{{ route('usuarios.store') }}" method="post" enctype="multipart/form-data" class="row g-3">
                    @csrf <!-- Protección contra ataques ya implementado en laravel  https://www.welivesecurity.com/la-es/2015/04/21/vulnerabilidad-cross-site-request-forgery-csrf/-->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="input-group mb-3">
                        <input type="text" name="nombre" id='nombre' class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" placeholder="Nombre(s)" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                        @error('nombre')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
    
                    <div class="input-group mb-3">
                        <input type="text" name="apellido paterno" id='apellido paterno' class="form-control @error('apellido paterno') is-invalid @enderror" value="{{ old(' paterno') }}" placeholder="Apellido Paterno" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                        @error('apellido paterno')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                     <div class="input-group mb-3">
                        <input type="text" name="apellido materno" id='apellido materno' class="form-control @error('apellido materno') is-invalid @enderror" value="{{ old('apellido materno') }}" placeholder="Apellido Materno" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                        @error('apellido materno')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
    
                    <div class="input-group mb-3">
                        <input type="email" name="correo" id='correo' class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo') }}" placeholder="Correo Electrónico" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                        @error('correo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
    
                    <div class="input-group mb-3">
                        <input type="password" name="contraseña" id='contraseña' class="form-control @error('contraseña') is-invalid @enderror" placeholder="Contraseña" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                        @error('contraseña')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
    
                    <div class="input-group mb-3">
                        <input type="password" name="contraseña_confirmation" class="form-control" placeholder="Confirmar Contraseña" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
    
                    <div class="input-group mb-3">
                        <input type="text" name="telefono" id='telefono' placeholder="Teléfono" maxlength="15" class="form-control" value="{{ old('telefono') }}" required  oninput="this.value = this.value.replace(/\s+/g, '')">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-phone"></span>
                            </div>
                        </div>
                        @error('telefono')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <input type="hidden" name="rol" value="1">
    
                    <button type="submit" class="btn btn-primary btn-block">Registrar</button>
                </form>
                <p class="mt-3 text-center">
                    ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Incluir JS de AdminLTE -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>

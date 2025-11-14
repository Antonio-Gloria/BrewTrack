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
    <title>Iniciar sesión</title>
    <!-- Incluir CSS de AdminLTE -->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('{{ asset('/storage/Imagenes/Genericas/16.jpg') }}') no-repeat center center fixed;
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
            width: 180px; 
            height: auto; 
            display: block; 
            margin: 0 auto 30px; 
        }
        .form-label, .form-check-label, .login-box-msg{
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
                <p class="reset-box-msg">Inicia sesión con tu cuenta</p>
                <form method="POST" action="{{ route('login') }}">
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
                    @csrf
                    <input type="hidden" name="previous_url" value="{{ url()->previous() }}">
                    
                    <div class="input-group mb-3">
                        <input type="email" name="correo" id='correo' class="form-control" placeholder="Correo Electrónico" value="{{ $correo ?? old('correo') }}" required>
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
                        <input type="password" name="contraseña" id='contraseña' class="form-control" placeholder="Contraseña" required>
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

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Acceder</button>
                    <div class="mt-3 d-flex justify-content-between">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">¿Olvidaste tu contraseña?</a>
                        <a href="{{ route('register') }}" class="text-decoration-none">¿No tienes cuenta? Regístrate</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Incluir JS de AdminLTE -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>

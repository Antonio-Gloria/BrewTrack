<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BrewTrack Restablecimiento de Contraseña</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <style>
        h1 {
            font-family: 'Great Vibes', cursive; /* Fuente para títulos */
        }
        button, a {
            font-family: 'Montserrat', sans-serif; /* Fuente para enlaces, botones */
        }
        p{
            font-family: 'Lora', sans-serif; /* Fuente para párrafos */
        }
    </style>

</head>

<body>
    <h1>Restablecimiento de Contraseña en BrewTrack</h1>
    <p>Hola, <strong>{{ $nombre }} {{ $apellido }}</strong></p>

    <p>El equipo de BrewTrack a recibido una petición para el cambio de contraseña a la cuenta asociada a este correo: <strong>{{ $correo }}</strong>.</p>
    <p>Este vínculo te dirige al sitio web de Administración de cuentas, donde puedes introductir una nueva contraseña. Asegurate que el campo de correo tenga el dato correcto.</p>
    
    <p>Haz clic en el siguiente enlace para restablecer tu contraseña:</p>
    <div style="text-align: center;">
        <a href="{{ url('/password/reset/' . $token) }}" 
           style="display: inline-block; padding: 12px 24px; font-size: 16px; color: #fff; background-color: #28a745; text-decoration: none; border-radius: 5px; font-weight: bold;">
           Restablecer contraseña
        </a>
    </div>   
    
    <br>
    <p>Si tienes problemas para restablecer tu contraseña o si necesitas más ayuda, no dudes en ponerte en contacto con nosotros.</p>
    <br>
    <p>Gracias por ser parte de <strong>BrewTrack</strong>.</p>
    <p>Saludos.</p>
</body>
</html>

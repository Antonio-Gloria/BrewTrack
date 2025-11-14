@include('partials.header')

<section class="relative bg-coffee min-h-screen bg-amber-50 dark:bg-teal-900 py-20 mt-10">
    
    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8">
        <h2 class="text-3xl font-bold text-neutral-700 dark:text-teal-100 text-center mb-6">
            Editar perfil
        </h2>
        <p class="text-lg text-gray-700 dark:text-gray-300 text-center mb-6">
            Actualiza tu información personal
        </p>

        <form action="{{ route('usuarios.update', auth()->user()->id) }}" method="POST">
            @csrf <!-- Protección contra ataques ya implementado en laravel  https://www.welivesecurity.com/la-es/2015/04/21/vulnerabilidad-cross-site-request-forgery-csrf/-->
            @if(session('success'))
            <div class="alert-success">
                <ul>
                    <li>{{ session('success') }}</li>
                </ul>   
            </div>
            @endif
            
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

            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nombre" class="block text-gray-700 dark:text-gray-300 font-medium">Nombre(s)</label>
                    <input type="text" id="nombre" name="nombre" value="{{ auth()->user()->nombre }}" 
                        class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" required>
                </div>

                <div>
                    <label for="apellido" class="block text-gray-700 dark:text-gray-300 font-medium">Apellido Paterno</label>
                    <input type="text" id="apellido_paterno" name="apellido_paterno" value="{{ auth()->user()->apellido_paterno }}" 
                        class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" required>
                </div>

                <div>
                    <label for="apellido_materno" class="block text-gray-700 dark:text-gray-300 font-medium">Apellido Materno</label>
                    <input type="text" id="apellido_materno" name="apellido_materno" value="{{ auth()->user()->apellido_materno }}" 
                        class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" required>
                </div>

                <div>
                    <label for="telefono" class="block text-gray-700 dark:text-gray-300 font-medium">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="{{ auth()->user()->telefono }}" 
                        class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" maxlength="15"
                        oninput="this.value = this.value.replace(/\s+/g, '')">
                </div>


                <div>
                  <label for="contraseña_actual" class="block text-gray-700 dark:text-gray-300 font-medium">Contraseña Actual</label>
                  <input type="password" id="contraseña_actual" name="contraseña_actual" 
                      class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" placeholder="Deja en blanco para no cambiar">
                </div>
              

                <div>
                    <label for="contraseña" class="block text-gray-700 dark:text-gray-300 font-medium">Nueva contraseña</label>
                    <input type="password" id="contraseña" name="contraseña" 
                        class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" placeholder="Ingresa si deseas cambiar la contraseña">
                </div>

                <div>
                    <label for="confirmar_contraseña" class="block text-gray-700 dark:text-gray-300 font-medium">Confirmar nueva contraseña</label>
                    <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" 
                        class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" placeholder="Repite la nueva contraseña">
                </div>

                <div>
                  <input  type="hidden" id="correo" name="correo" value="{{ auth()->user()->correo }}" 
                      class="w-full p-3 border rounded-lg dark:bg-gray-700 dark:text-white" required>
              </div>

            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-teal-600 text-white px-6 py-3 rounded-lg hover:bg-teal-700 transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</section>

@include('partials.footer')

<style>
      input:focus {
      outline: none;
      border-color: #14b8a6;
      box-shadow: 0 0 8px rgba(20, 184, 166, 0.6);
      transition: all 0.3s ease-in-out;
  }
  .alert-danger {
    background-color: #ffb8b8; /* Rojo claro */
    border-left: 4px solid #dc2626; /* Rojo oscuro */
    color: #991b1b; /* Texto rojo más oscuro */
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.alert-success {
    background-color: #d1fae5; /* Verde claro */
    border-left: 4px solid #059669; /* Verde oscuro */
    color: #065f46; /* Texto verde oscuro */
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.bg-coffee {
  position: relative;
  background-image: url('/storage/Imagenes/Genericas/fondoeditarperfil.jpg'); /* Cambia por tu imagen */
  background-size: cover;
  background-position: center;
  background-attachment: fixed; /* Efecto Parallax */
  padding: 4rem 0;
}

/* Capa oscura semitransparente para mejorar la legibilidad */
.bg-coffee::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.4); /* Ajusta la opacidad */
  z-index: 0;
}

.bg-coffee > div {
  position: relative;
  z-index: 1;
}
</style>
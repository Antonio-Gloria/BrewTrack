@include('partials.header')

<section class="relative bg-coffee  py-20 mt-10 flex justify-center">
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8 flex items-center border-4 border-amber-500">
        
        <!-- Logo de la empresa -->
        <div class="flex-shrink-0 mr-20">
            <img src="/storage/Imagenes/Icono/Logo1sinfondo.png" alt="Logo de la empresa" class="h-40 w-auto">
        </div>

        <div class="flex-grow text-left">
            <!-- Información del usuario -->
            <h2 class="text-2xl font-bold text-neutral-700 dark:text-teal-100">Mi Perfil</h2>
            <p class="mt-2 text-lg text-gray-700 dark:text-gray-300">Esta es la informacion con la que te identificaremos. Mantenla actualizada.</p>

            <div class="mt-5 text-lg text-gray-700 dark:text-gray-300">
                <p><strong>Nombre:</strong> {{ auth()->user()->nombre }} {{ auth()->user()->apellido_paterno}} {{ auth()->user()->apellido_materno}}</p>
                <p><strong>Correo:</strong> {{ auth()->user()->correo }}</p>
                <p><strong>Teléfono:</strong> {{ auth()->user()->telefono }}</p>
            </div>

            <!-- Puntos acumulados -->
            <div class="mt-6 text-lg font-semibold text-teal-600 dark:text-teal-300">
                <p>Puntos acumulados: <span class="text-xl">{{ auth()->user()->puntos }}</span></p>
            </div>

            <!-- Botón de edición -->
            <div class="mt-6">
                <a href="{{ route('usuarios.edit', auth()->user()->id) }}" class="flex items-center bg-teal-600 text-white px-5 py-2 rounded-lg hover:bg-teal-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M17.414 2.586a2 2 0 00-2.828 0L2 15.172V18h2.828L17.414 5.414a2 2 0 000-2.828zM3 16v-1.172l9.586-9.586 1.172 1.172L4.172 16H3z" />
                    </svg>
                    Editar Perfil
                </a>
            </div>
        </div>
    </div>
    
    <!-- Sección de Últimas Compras -->
    <div class="mt-6 bg-white dark:bg-gray-800  shadow-lg rounded-lg p-6">
        <h3 class="font-semibold text-lg text-teal-600 dark:text-teal-300">Últimas Compras</h3>
        <ul class="list-disc pl-5">
            
        </ul>

        <div class="mt-6">
            <a href="{{ route('usuarios.edit', auth()->user()->id) }}" class="flex items-center bg-teal-600 text-white px-5 py-2 rounded-lg hover:bg-teal-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M17.414 2.586a2 2 0 00-2.828 0L2 15.172V18h2.828L17.414 5.414a2 2 0 000-2.828zM3 16v-1.172l9.586-9.586 1.172 1.172L4.172 16H3z" />
                </svg>
                Editar tarjetas
            </a>
        </div>
    </div>
    </div>


</section>

@include('partials.footer')

<style>
    .bg-coffee {
  position: relative;
  background-image: url('/storage/Imagenes/Genericas/fondoperfil.jpg'); /* Cambia por tu imagen */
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
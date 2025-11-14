@include('partials.header')

<section class="relative bg-coffee">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

    <div x-data="{ userLoggedIn: false, rating: 0 }" class="mt-10 max-w-lg mx-auto p-6 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-2xl rounded-lg">
      <h2 class="text-lg font-semibold text-white">¡Tú eres parte fundamental de nuestra historia!</h2>
      <h2 class="text-lg font-semibold text-white">Dejanos un comentario.</h2>
      <form id="formReseña" action="{{ route('reseñas.store') }}" method="post" enctype="multipart/form-data">
        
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

    <div id="mensaje" class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert" style="display: none;">
      <span class="block sm:inline"></span>
  </div>

    <input type="hidden" name="usuario_id" value="{{ Auth::id() }}">
    
    <label class="block mt-4">
      <span class="text-white">Fecha</span>
      <input type="date" id="fecha" name="fecha" readonly class="mt-1 block p-2 border rounded-md" required>
    </label>

    <label class="block mt-7 text-white">Valoración</label>
    <div class="col-md-8">
    <div class="rating">
    <input type="radio" id="star5" name="valoracion" value="5" required>
    <label for="star5" title="5 estrellas">★</label>

    <input type="radio" id="star4" name="valoracion" value="4">
    <label for="star4" title="4 estrellas">★</label>

    <input type="radio" id="star3" name="valoracion" value="3">
    <label for="star3" title="3 estrellas">★</label>

    <input type="radio" id="star2" name="valoracion" value="2">
    <label for="star2" title="2 estrellas">★</label>

    <input type="radio" id="star1" name="valoracion" value="1">
    <label for="star1" title="1 estrella">★</label>
    </div>
    </div>

    <label class="block mt-4">
        <span class="text-white">Comentario</span>
        <textarea id="comentario" name="comentario" value="{{old('comentario')}}" class="mt-1 block w-full p-2 border rounded-md" required></textarea>
    </label>

    <button type="submit" class="mt-6 w-full flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-amber-600 text-white px-6 py-3 text-center text-sm font-medium tracking-wide transition hover:bg-yellow-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-500 active:opacity-100 active:outline-offset-0">
        Enviar Reseña
    </button>
  </form>
</div>

</section>

@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  const fechaInput = document.getElementById('fecha');

  const hoy = new Date();
  const año = hoy.getFullYear();
  const mes = String(hoy.getMonth() + 1).padStart(2, '0'); // Los meses en JavaScript van de 0 a 11
  const dia = String(hoy.getDate()).padStart(2, '0');

  fechaInput.value = `${año}-${mes}-${dia}`;

  $(document).ready(function () {
    $("#formReseña").on("submit", function (e) {
        e.preventDefault(); // Evita que la página se recargue

        // Oculta el mensaje al enviar el formulario
        $("#mensaje").hide();

        $.ajax({
            url: "{{ route('reseñas.store') }}", // Ruta del controlador en Laravel
            type: "POST",
            data: $(this).serialize(), // Obtiene los datos del formulario
            success: function (response) {
                // Muestra el mensaje solo si la respuesta es exitosa
                $("#mensaje").show();

                if (response.success) {
                    $("#mensaje").removeClass('bg-red-100 border-red-400 text-red-700'); // Quita las clases de error
                    $("#mensaje").addClass('bg-green-100 border-green-400 text-green-700'); // Añade clases de éxito
                    $("#mensaje span").text(response.message); // Agrega el mensaje de éxito
                } else {
                    // Si hay un error, actualiza el div de mensaje
                    $("#mensaje").removeClass('bg-green-100 border-green-400 text-green-700'); // Quita las clases de éxito
                    $("#mensaje").addClass('bg-red-100 border-red-400 text-red-700'); // Añade clases de error
                    $("#mensaje span").text(response.message); // Agrega el mensaje de error
                }

                $("#formReseña")[0].reset(); // Limpia el formulario
            },
            error: function (xhr) {
                // Si hay un error en la solicitud, muestra el mensaje de error
                $("#mensaje").show();
                $("#mensaje").removeClass('bg-green-100 border-green-400 text-green-700');
                $("#mensaje").addClass('bg-red-100 border-red-400 text-red-700');
                $("#mensaje span").text('Error al enviar la reseña.'); // Mensaje de error general
            }
        });
    });
});


</script>


<style>
.rating {
    direction: rtl; /* Invertir el orden para facilitar selección visual */
    unicode-bidi: bidi-override;
    display: inline-flex;
}
.rating > input {
    display: none; /* Ocultar botones */
}
.rating > label {
    font-size: 2rem; /* Tamaño de las estrellas */
    color: #ddd; /* Color inicial */
    cursor: pointer;
}
.rating > input:checked ~ label {
    color: gold; /* Color cuando está seleccionada */
}
.rating > label:hover,
.rating > label:hover ~ label {
    color: gold; /* Color al pasar el ratón */
}

/* Fondo de granos de café */
.bg-coffee {
  position: relative;
  background-image: url('/storage/Imagenes/Genericas/fondoopinion.jpg'); /* Cambia por tu imagen */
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

/* Asegurar que el contenido esté por encima de la capa */
.bg-coffee > div {
  position: relative;
  z-index: 1;
}

/* Animaciones */
@keyframes slide-left {
  from {
      transform: translateX(100%);
      opacity: 0;
  }
  to {
      transform: translateX(0);
      opacity: 1;
  }
}

@keyframes slide-right {
  from {
      transform: translateX(-100%);
      opacity: 0;
  }
  to {
      transform: translateX(0);
      opacity: 1;
  }
}

.animate-slide-left {
  animation: slide-left 1s ease-in-out forwards;
}

.animate-slide-right {
  animation: slide-right 1s ease-in-out forwards;
}
</style>
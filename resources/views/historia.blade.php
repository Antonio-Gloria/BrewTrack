@include('partials.header')

<section class="relative w-full h-full overflow-hidden">
    <video  autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover">
        <source src="/storage/Imagenes/Genericas/videohistoria.mp4" type="video/mp4">
        Tu navegador no soporta video HTML5.
    </video>

    <!-- Capa oscura para legibilidad -->
    <div class="absolute top-0 left-0 w-full h-full bg-black/60"></div>

    <!-- Contenido encima del video -->
    <div class="relative z-10 flex flex-col items-center justify-center h-full text-white text-center px-4">
        <h1 class="text-5xl font-bold">Nosotros somos...</h1>
        <p class="mt-6 text-lg max-w-2xl">
            Pasión, aprendizaje, historias. Tu café por la mañana.
    </div>
</section>

<section class="relative bg-amber-50 dark:bg-teal-900  to-gray-200 dark:from-teal-950 dark:to-teal-900 py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative flex flex-col md:flex-row items-center justify-between">
      
      <!-- Texto del significado -->
      <div class="w-full md:w-1/2 text-gray-800 dark:text-gray-100">
          <h1 class="text-5xl">BrewTrack</h1>
          <p class="mt-6 text-lg leading-relaxed">
            Comunica la idea de una experiencia donde no solo se disfruta del café, sino que se comprende su proceso y origen, alineándose perfectamente con la misión de informar y educar a los clientes sobre sus bebidas y productos.
          </p>
      </div>

      <div class="relative w-full md:w-1/2 flex justify-center mt-10 md:mt-0">
        <div class="relative w-64 h-64 flex items-center justify-center">
        <!-- Círculo de fondo -->
   

        <div class="relative w-90 h-90 flex items-center justify-center">
            <!-- Imagen sobresaliendo del círculo -->
            <img loading="eager" src="/storage/Imagenes/Icono/Logo1sinfondo.webp" class="relative w-82 h-82 object-contain">
        </div>
      </div>
    </div>

  </div>
</section>

<section class="relative bg-coffee">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

    <!-- Visión -->
    <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-2xl">
      <img data-aos="fade-right" data-aos-duration="20" src="/storage/Imagenes/Genericas/13.webp" alt="Visión" class="w-full h-96 object-cover rounded-lg shadow-lg">
      <div>
        <h3 class="text-3xl font-bold text-teal-600 dark:text-teal-300">Visión</h3>
        <p class="mt-4 text-gray-700 dark:text-gray-300 leading-relaxed">
          Ser la cafetería referenciada en nuestra comunidad, destacada por nuestra transparencia en la selección, preparación y origen de nuestros productos. Nos proponemos inspirar a nuestros clientes a explorar, comprender y apreciar profundamente cada aspecto de la cultura del café, convirtiendo cada visita en una dulce oportunidad para descubrir algo nuevo sobre esta bebida única.
        </p>
      </div>
    </div>

    <!-- Misión -->
    <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-2xl">
      <div>
        <h3 class="text-3xl font-bold text-teal-600 dark:text-teal-300">Misión</h3>
        <p class="mt-4 text-gray-700 dark:text-gray-300 leading-relaxed">
          Ofrecer a nuestros clientes una experiencia educativa y sensorial única, brindándoles información clara y accesible sobre cada uno de nuestros productos. Nos enfocamos en la transparencia desde el origen de nuestros granos hasta el proceso de preparación de nuestras bebidas, para que cada cliente pueda disfrutar no solo de un café de calidad, sino también de un aprendizaje sobre los sabores, las técnicas y la sostenibilidad que respaldan nuestros productos.
        </p>
      </div>
      <img data-aos="fade-left" data-aos-duration="20" src="/storage/Imagenes/Genericas/14.webp" alt="Misión" class="w-full h-96 object-cover rounded-lg shadow-lg">
    </div>

    <!-- Valores -->
    <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-2xl">
      <img data-aos="fade-right" data-aos-duration="20" src="/storage/Imagenes/Genericas/15.webp" alt="Valores" class="w-full h-96 object-cover rounded-lg shadow-lg">
      <div>
        <h3 class="text-3xl font-bold text-teal-600 dark:text-teal-300">Valores</h3>
        <ul class="mt-4 text-gray-700 dark:text-gray-300 space-y-4">
          <li>
            <span class="font-bold text-lg text-teal-600 dark:text-teal-300">Calidad:</span> 
            Seleccionamos cuidadosamente nuestros productos para garantizar la mejor experiencia.
          </li>
          <li>
            <span class="font-bold text-lg text-teal-600 dark:text-teal-300">Educación:</span> 
            Brindamos conocimientos detallados sobre el café, permitiendo que nuestros clientes tomen decisiones informadas y disfruten de cada taza con una mayor apreciación.
          </li>
          <li>
            <span class="font-bold text-lg text-teal-600 dark:text-teal-300">Innovación:</span> 
            Buscamos constantemente nuevas formas de sorprender y mejorar la experiencia del cliente.
          </li>
          <li>
            <span class="font-bold text-lg text-teal-600 dark:text-teal-300">Transparencia:</span> 
            Compartimos con nuestros clientes el origen y proceso de nuestros productos a través de información accesible.
          </li>
          <li>
            <span class="font-bold text-lg text-teal-600 dark:text-teal-300">Conexión:</span> 
            Creemos que el café tiene el poder de unir a las personas. Fomentamos un ambiente donde los clientes puedan compartir sus descubrimientos y disfrutar juntos.
          </li>
          <li>
            <span class="font-bold text-lg text-teal-600 dark:text-teal-300">Sostenibilidad:</span> 
            Apoyamos prácticas responsables en todas las etapas del proceso, con el objetivo de promover el comercio justo.
          </li>
        </ul>
      </div>
    </div>

  <div x-data="{ userLoggedIn: false, rating: 0 }" class="mt-20 max-w-lg mx-auto p-6 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-2xl rounded-lg">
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

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();
</script>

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

// animacion al ver objetos

document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.remove("opacity-0");
          entry.target.classList.add("animate-in-view");
          observer.unobserve(entry.target); // solo animar una vez
        }
      });
    }, {
      threshold: 0.1, // 10% visible
    });

    elements.forEach(el => observer.observe(el));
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
  background-image: url('/storage/Imagenes/Genericas/granosdecafe.webp');  /* Cambia por tu imagen */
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

</style>


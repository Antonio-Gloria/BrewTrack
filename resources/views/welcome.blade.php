@include('partials.header')

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper@10/swiper-bundle.min.css" />
<!-- Swiper JS -->
<script src="https://unpkg.com/swiper@10/swiper-bundle.min.js"></script>


<!-- Imagen principal adaptada -->
<div class="relative w-full min-h-[100vh] bg-cover bg-center flex items-center justify-center" loading="lazy" style="background-image: url('/storage/Imagenes/Genericas/fondoinicial_optimizada.webp');">
  <!-- Overlay difuminado -->
  <div class="absolute inset-0 bg-black/80"></div>

  <!-- Contenido centrado -->
  <div class="relative z-10 text-center max-w-3xl px-6">
      <h1 data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1000" class="text-4xl sm:text-6xl font-bold text-white">
          Descubre los sabores que inspiran
      </h1>
      <p class="mt-4 text-xl text-white">
          En nuestra cafetería, cada detalle está diseñado para brindarte una experiencia inolvidable. ¡Explora nuestras especialidades y disfruta el momento!
      </p>
      <a data-aos="zoom-out" data-aos-duration="1500" href="/menu" class="mt-8 inline-block rounded-md bg-rose-500 px-8 py-3 text-white font-medium hover:bg-rose-600 dark:bg-amber-600 dark:hover:bg-amber-700">
          Explora nuestro menú
      </a>
  </div>
</div>


{{-- historia  --}}

<section class="relative h-[89vh] bg-amber-100 dark:bg-teal-950 overflow-hidden">
  <!-- Imagen de fondo en la mitad superior -->
  <div class="absolute w-full h-1/2 bg-cover bg-center flex items-center justify-center" style="background-image: url('/storage/Imagenes/Genericas/fondohistoria.jpg');">
    <!-- Oscurecimiento opcional -->
    <div class="absolute inset-0 bg-black/55"></div>
  </div>

  <!-- Contenido encima -->
  <div class="relative z-10 px-6 py-12 max-w-5xl mx-auto text-center">
    <h2 class="text-3xl font-bold text-neutral-700 dark:text-teal-100 mb-6">
      Nuestra Historia
    </h2>
    <p class="text-lg text-gray-700 dark:text-gray-300 mb-8">
      Todo comenzó con una simple idea: crear un espacio donde cada taza de café contara una historia. Desde el primer día, nuestro objetivo ha sido brindar no solo productos de calidad, sino también momentos inolvidables para nuestros clientes.
    </p>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <!-- Tarjeta 1 -->
      <div data-aos="fade-up" data-aos-delay="100" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <img src="/storage/Imagenes/Genericas/10.jpg" class="h-40 w-full object-cover rounded-lg mb-4">
        <h3 class="text-xl font-bold text-neutral-700 dark:text-teal-100 mb-2">Nuestros Orígenes</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
          Desde nuestras raíces humildes hasta ser un lugar de referencia, siempre hemos priorizado la pasión por lo que hacemos.
        </p>
      </div>
      <!-- Tarjeta 2 -->
      <div data-aos="fade-up" data-aos-delay="400" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <img src="/storage/Imagenes/Genericas/11.jpg" class="h-40 w-full object-cover rounded-lg mb-4">
        <h3 class="text-xl font-bold text-neutral-700 dark:text-teal-100 mb-2">Compromiso con la Calidad</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
          Cada detalle, desde los ingredientes hasta la presentación, está pensado para ofrecerte lo mejor.
        </p>
      </div>
      <!-- Tarjeta 3 -->
      <div data-aos="fade-up" data-aos-delay="700" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
        <img src="/storage/Imagenes/Genericas/12.jpg" class="h-40 w-full object-cover rounded-lg mb-4">
        <h3 class="text-xl font-bold text-neutral-700 dark:text-teal-100 mb-2">Nuestra Visión</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
          Construir un legado que inspire a las futuras generaciones, manteniendo nuestros valores intactos.
        </p>
      </div>
    </div>

    <!-- CTA -->
    <div class="mt-12">
      <a href="/historia" class="rounded-md bg-rose-400 px-6 py-3 text-lg font-medium text-white hover:bg-rose-500 focus:outline-none dark:bg-amber-600 dark:hover:bg-amber-700">
        Descubre Más
      </a>
    </div>
  </div>
</section>

{{-- productos destacados --}}
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper@10/swiper-bundle.min.css" />

<section class="w-full flex justify-center bg-amber-50 dark:bg-teal-950 py-12 px-4">
  <div class="w-full flex justify-center">
    <div class="absolute w-full h-full bg-cover bg-center flex items-center justify-center" style="background-image: url('/storage/Imagenes/Genericas/favoritos.jpg');">
      <!-- Oscurecimiento opcional -->
      <div class="absolute inset-0 bg-black/75"></div>
    </div>
    <div class="relative z-10 max-w-5xl mx-auto max-w-4xl w-full rounded-xl p-6">
      <!-- Título -->
      <h2 class="text-3xl font-bold text-neutral-800 text-center dark:text-teal-100 mb-8 py-6" data-aos="zoom-in">
        No tenemos preferidos, pero...
      </h2>

      <!-- Swiper Carrusel -->
      
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
        @foreach($productosDestacados as $producto)
          <!-- Slide 1 -->
          <div class="swiper-slide flex flex-col md:flex-row items-center gap-6 w-full">
            <!-- Imagen con esfera gris -->
            <div class="relative w-60 h-60 flex justify-center items-center mx-auto">
              <div class="absolute inset-0 rounded-full bg-gray-300 blur-sm scale-110 w-full"></div>
              <img src="{{ $producto->imagen }}" 
                  alt="Producto 1" 
                  class="relative z-10 w-full h-full object-cover rounded-lg shadow-lg" />
            </div>

            <div class="relative w-100 h-60 flex justify-center items-center mx-auto">
              <!-- Detalles -->
              <div class="flex flex-col gap-3 max-w-md">
                <span class="px-3 py-1 text-sm bg-rose-200 dark:bg-amber-600 text-rose-900 dark:text-white rounded-full font-semibold self-start">
                  {{ $producto->categoria_nombre }}
                </span>
                <h3 class="text-xl font-bold text-neutral-800 dark:text-teal-100">{{ $producto->nombre }}</h3>
                <p class="text-sm text-neutral-600 dark:text-gray-400">
                  {{ $producto->descripcion }} 
                </p>
                <div class="flex justify-between items-center mt-2">
                  <span class="text-lg font-semibold text-rose-500 dark:text-amber-400">${{ $producto->precio }}</span>
                  <form action="{{ route('carrito.agregar') }}" method="POST">
                    @csrf
                  <button class="flex items-center gap-1 px-4 py-3 text-xs bg-rose-400 text-white rounded-md hover:opacity-90 dark:bg-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M5 4a3 3 0 0 1 6 0v1h.643a1.5 1.5 0 0 1 1.492 1.35l.7 7A1.5 1.5 0 0 1 12.342 15H3.657a1.5 1.5 0 0 1-1.492-1.65l.7-7A1.5 1.5 0 0 1 4.357 5H5V4Zm4.5 0v1h-3V4a1.5 1.5 0 0 1 3 0Zm-3 3.75a.75.75 0 0 0-1.5 0v1a3 3 3 0 1 0 6 0v-1a.75.75 0 0 0-1.5 0v1a1.5 1.5 0 1 1-3 0v-1Z"/>
                    </svg>
                    Añadir a carrito
                  </button>
                  </form>
                </div>
              </div> 
            </div>
          </div>
@endforeach
        </div>

        <!-- Botones de navegación -->
        <div class="swiper-button-next text-rose-400 dark:text-amber-500" data-aos="zoom-in-right" data-aos-duration="500"></div>
        <div class="swiper-button-prev text-rose-400 dark:text-amber-500" data-aos="zoom-in-left" data-aos-duration="500"></div>
      
      </div>
          
    </div>

  </div>
</section>

  <!-- Swiper JS -->
  <script src="https://unpkg.com/swiper@10/swiper-bundle.min.js"></script>
  <script>
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
  </script>

<!-- Cuadro de reseña -->
<section class="bg-white dark:bg-teal-950 py-8 relative"> 
  <section class="py-16  mt-5">
    <div class="border border-gray-400 rounded-lg p-4 bg-gray-100 dark:bg-teal-800 rounded-2xl shadow-lg p-8 max-w-xl mx-auto relative z-20 text-center">
      @if($reseñas->isEmpty())
        <p class="text-gray-900 dark:text-gray-300">No hay reseñas disponibles en este momento.</p>
        <img src="/storage/Imagenes/Genericas/Taza2.png" class="mx-auto mt-6 w-40 h-auto">
      @else
      @php
        $reseña = $reseñas->random(); // Seleccionar una reseña aleatoria
        @endphp
        <blockquote>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-12 text-white group-hover:scale-105 transition duration-500 ease-out" aria-hidden="true">
          <path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388q0-.527.062-1.054.093-.558.31-.992t.559-.683q.34-.279.868-.279V3q-.868 0-1.52.372a3.3 3.3 0 0 0-1.085.992 4.9 4.9 0 0 0-.62 1.458A7.7 7.7 0 0 0 9 7.558V11a1 1 0 0 0 1 1zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612q0-.527.062-1.054.094-.558.31-.992.217-.434.559-.683.34-.279.868-.279V3q-.868 0-1.52.372a3.3 3.3 0 0 0-1.085.992 4.9 4.9 0 0 0-.62 1.458A7.7 7.7 0 0 0 3 7.558V11a1 1 0 0 0 1 1z" />
        </svg>
          <p class="text-gray-600 dark:text-gray-300 italic mb-6">"{{ $reseña->comentario }}"</p>
          <div class="text-yellow-400 flex justify-center mb-4">
            @for ($i = 0; $i < $reseña->valoracion; $i++)
              ★
            @endfor
          </div>
          <p class="text-sm text-gray-500 dark:text-gray-400">Publicado el {{ $reseña->fecha }}</p>
        </blockquote>
      @endif
    </div>
  </section>
</section>

<!-- Instagram  -->
<section class="bg-white dark:bg-teal-950 py-16 relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
      <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 text-center">¿Ya nos sigues?</h2>
      
      <div class="mt-8">
        
          @if ($randomPosts->isEmpty())
              <p class="text-center text-gray-600 dark:text-gray-300">No hay publicaciones disponibles en este momento.</p>
          @else
              <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                
                @foreach ($randomPosts as $post)
                  @if (isset($post['media_type']) && isset($post['media_url']))
                    <div class="relative" data-aos="zoom-in" data-aos-duration="3000">
                        @if ($post['media_type'] === 'IMAGE' || $post['media_type'] === 'CAROUSEL_ALBUM')
                            <img src="{{ $post['media_url'] }}" alt="Instagram Post" class="w-full h-auto object-cover rounded-lg shadow-lg">
                        @elseif ($post['media_type'] === 'VIDEO')
                            <video controls class="w-full h-auto object-cover rounded-lg shadow-lg">
                                <source src="{{ $post['media_url'] }}" type="video/mp4">
                            </video>
                        @endif
                        <div class="absolute bottom-4 left-4 text-white font-bold text-xl p-2 bg-black bg-opacity-50 rounded-lg">
                            {{ isset($post['caption']) ? Str::limit($post['caption'], 100) : '' }}
                        </div>
                        <a href="{{ $post['permalink'] ?? '#' }}" target="_blank" class="absolute top-4 right-4 text-white bg-black py-2 px-4 rounded-full opacity-75 hover:opacity-100 transition duration-300">Ver en Instagram</a>
                    </div>
                  @endif
                @endforeach
              </div>
          @endif
      </div>
  </div>
</section>


  <!-- Carrusel de imágenes -->
  <section class="bg-white dark:bg-teal-950 py-16 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
      <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 text-center">Nuestro Ambiente</h2>
      <div x-data="{ currentSlide: 0 }" class="relative mt-8">
        <!-- Contenedor de las imágenes decorativas fuera del carrusel -->
        <div class="absolute top-0 left-0 right-0 bottom-0 z-10">
          <!-- Imagen superior izquierda -->
          <img src="/storage/Imagenes/Genericas/enredaderassupeior.png" 
            class="absolute -top-14 -left-11 w-[520px] h-auto pointer-events-none">
          <!-- Imagen inferior derecha -->
          <img src="/storage/Imagenes/Genericas/cafe.png" 
            class="absolute -bottom-10 -right-11 w-[220px] h-auto pointer-events-none z-10" data-aos="fade-left" data-aos-duration="500">
        </div>
      
        <!-- Carrusel -->
        <div class="overflow-hidden relative h-[500px]">
          <!-- Slides -->
          <template x-for="(image, index) in [
              '/storage/Imagenes/Genericas/7.jpg',
              '/storage/Imagenes/Genericas/8.jpg',
              '/storage/Imagenes/Genericas/9.jpg'
            ]" :key="index">
            <img :src="image" :class="{'block': index === currentSlide, 'hidden': index !== currentSlide}" 
              class="absolute inset-0 w-full h-full object-cover rounded transition-opacity duration-500">
          </template>
        </div>
        
        <!-- Botones de navegación -->
        <button @click="currentSlide = (currentSlide > 0) ? currentSlide - 1 : 2" 
          class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-gray-800 text-white p-3 rounded-full hover:bg-gray-600 z-20">
          ❮
        </button>
        <button @click="currentSlide = (currentSlide < 2) ? currentSlide + 1 : 0" 
          class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-gray-800 text-white p-3 rounded-full hover:bg-gray-600 z-20">
          ❯
        </button>
      </div>
    </div>
  </section>
 
@include('partials.footer') 
  
  
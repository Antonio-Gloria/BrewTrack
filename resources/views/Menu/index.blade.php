@include('partials.header')

<section class="relative min-h-screen bg-amber-50 dark:bg-teal-900 py-20">
    <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-neutral-700 dark:text-teal-100 mb-6">
            Nuestro Menú
        </h2>
        <p class="text-lg text-gray-700 dark:text-gray-300 mb-8">
            Explora nuestra selección de bebidas y alimentos preparados con ingredientes de alta calidad
        </p>

        <!-- Filtro de categorías -->
        <div class="mb-12 flex flex-col items-center">
            <label for="categoria" class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                Filtrar por categoría:
            </label>
            <div class="relative">
                <select id="categoria" class="bg-transparent border-b border-gray-400 dark:border-gray-500 text-gray-700 dark:text-gray-300 py-1 px-3 pr-8 focus:outline-none focus:border-teal-500 dark:focus:border-amber-500 appearance-none cursor-pointer">
                    <option value="" class="text-black">Todas</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" class="text-black">{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 pointer-events-none">
                    ▼
                </span>
            </div>
        </div>

        <!-- Contenedor de productos -->
        <div id="productos-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 justify-center">
            @foreach ($categorias as $categoria)
                @if($categoria->productos->count() > 0) <!-- Verificamos si la categoría tiene productos -->
                    @foreach ($categoria->productos as $producto)
                        <article class="group flex flex-col justify-between h-full w-full max-w-[350px] mx-auto rounded-md overflow-hidden bg-amber-100 text-neutral-500 shadow-lg dark:bg-gray-800 dark:text-zinc-50">
                            <div class="relative w-full">
                                <img src="{{ asset($producto->imagen) }}" class="w-full h-48 object-cover transition duration-700 ease-out group-hover:scale-105" />
                            </div>
                            <div class="flex flex-col flex-grow gap-4 p-6">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-lg font-bold text-neutral-700 dark:text-teal-100">{{ $producto->nombre }}</h3>
                                    <span class="text-xl dark:text-amber-600">${{ $producto->precio }}</span>
                                </div>
                                <p class="text-sm text-neutral-600 dark:text-gray-400 flex-grow min-h-[60px] text-justify">
                                    {{ $producto->descripcion }}
                                </p>
                                <div class="mt-auto">
                                    <form action="{{ route('carrito.agregar') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="cantidad" class="w-16 p-2 border rounded-lg text-center text-black" value="1" min="1">
                                            <button type="submit" class="flex cursor-pointer items-center justify-center gap-2 bg-rose-400 px-4 py-2 text-sm font-medium text-white transition hover:opacity-75 rounded-md dark:bg-amber-600">
                                                Añadir al carrito
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @else
                @endif
            @endforeach
        </div>
    </div>
</section>

@include('partials.footer')





<script>
   document.getElementById('categoria').addEventListener('change', function() {
    let categoriaId = this.value;
    let url = '/filtrar-productos?categoria=' + categoriaId;
    
    let productosContainer = document.getElementById('productos-container');
    productosContainer.innerHTML =  `<div class="flex items-center justify-center min-h-[20vh] col-span-full">
                        <p class="text-center text-gray-500 dark:text-gray-400 text-lg">
                            Cargando productos...
                        </p>
                    </div>`;;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            productosContainer.innerHTML = '';

            // Si la respuesta contiene productos vacíos o no hay productos en general
            if (data.length === 0) {
                 productosContainer.innerHTML = 
                 `<div class="flex flex-col items-center justify-center min-h-[20vh] col-span-full text-center">
                        <p class="text-center text-gray-500 dark:text-gray-400 text-lg">
                            ¡Estamos preparando algo rico para ti!
                        </p><hr><p class="text-center text-gray-500 dark:text-gray-400 text-lg">
                            Intenta en otro momento...
                        </p>
                    </div>`;
            return;
            }

            // Si hay productos, mostrar cada uno
            data.forEach(producto => {
                let productoHTML = `
                    <article class="group flex flex-col justify-between h-full w-full max-w-[350px] mx-auto rounded-md overflow-hidden bg-amber-100 text-neutral-500 shadow-lg dark:bg-gray-800 dark:text-zinc-50">
                        <div class="relative w-full">
                            <img src="${producto.imagen}" class="w-full h-48 object-cover transition duration-700 ease-out group-hover:scale-105" />
                        </div>
                        <div class="flex flex-col flex-grow gap-4 p-6">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-bold text-neutral-700 dark:text-teal-100">${producto.nombre}</h3>
                                <span class="text-xl dark:text-amber-600">$${producto.precio}</span>
                            </div>
                            <p class="text-sm text-neutral-600 dark:text-gray-400 flex-grow min-h-[60px] text-justify">
                                ${producto.descripcion}
                            </p>
                            <form action="{{ route('carrito.agregar') }}" method="POST">
                                @csrf
                                <input type="hidden" name="producto_id" value="${producto.id}">
                                <div class="flex items-center gap-2">
                                    <input type="number" name="cantidad" class="w-16 p-2 border rounded-lg text-center text-black" value="1" min="1">
                                    <button type="submit" class="flex cursor-pointer items-center justify-center gap-2 bg-rose-400 px-4 py-2 text-sm font-medium text-white transition hover:opacity-75 rounded-md dark:bg-amber-600">
                                        Añadir al carrito
                                    </button>
                                </div>
                            </form>
                        </div>
                    </article>
                `;
                productosContainer.innerHTML += productoHTML;
            });
        })
        .catch(error => {
            console.error('Error al cargar productos:', error);
            productosContainer.innerHTML = '<p class="text-center text-gray-500 dark:text-gray-400">Hubo un error al cargar los productos. Por favor, intente de nuevo.</p>';
        });
    });

</script>
    
 
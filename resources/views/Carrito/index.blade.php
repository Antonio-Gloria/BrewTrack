@include('partials.header')

<style>
    .container {
        margin-top: 50px;
    }
    .card {
        
        background-color: #2a2a2a;
        border: none;
        border-radius: 10px;
    }
    .btn-primary:disabled {
        background-color: #e0c0a8;
        cursor: not-allowed;
        opacity: 0.6;
    }
    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type="number"] {
        -moz-appearance: textfield;
        background-color: transparent;
    }
    .checkout-box {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 350px;
        margin-left: 20px;
    }
</style>

<section class="relative min-h-screen bg-amber-50 dark:bg-teal-900 to-gray-200 dark:from-teal-950 dark:to-teal-900 py-20 flex flex-col items-center justify-center">
    <h2 class="text-3xl font-bold text-neutral-700 dark:text-teal-100 mb-12 text-center">Carrito de Compras</h2>

    @if($carrito)
    <div class="flex justify-center">
        <div class="flex">
            <div class="overflow-x-auto">
                <table class="bg-white dark:bg-gray-800 shadow-md rounded-lg">
                    <thead>
                        <tr class="bg-amber-200 dark:bg-teal-700 text-neutral-700 dark:text-teal-100">
                            <th class="p-4">Imagen</th>
                            <th class="p-4">Producto</th>
                            <th class="p-4">Precio</th>
                            <th class="p-4">Cantidad</th>
                            <th class="p-4">Total</th>
                            <th class="p-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carrito as $id => $producto)
                            <tr class="border-b dark:border-gray-600">
                                <td class="p-4 text-center"><img src="{{ asset($producto['imagen']) }}" class="h-28 w-28 object-cover rounded"></td>
                                <td class="p-4 text-gray-800 dark:text-gray-300">{{ $producto['nombre'] }}</td>
                                <td class="p-4 font-semibold text-gray-700 dark:text-teal-200">${{ $producto['precio'] }}</td>
                                <td class="p-4">
                                    <button class="px-3 py-2 bg-gray-300 dark:bg-gray-600 rounded hover:bg-gray-400 dark:hover:bg-gray-500 actualizar-carrito" data-id="{{ $id }}" data-accion="restar">-</button>
                                    <input type="number" class="mx-4 text-gray-800 dark:text-white font-bold w-12 text-center cantidad-producto" data-id="{{ $id }}" value="{{ $producto['cantidad'] }}" min="1"/>
                                    <button class="px-3 py-2 bg-gray-300 dark:bg-gray-600 rounded hover:bg-gray-400 dark:hover:bg-gray-500 actualizar-carrito" data-id="{{ $id }}" data-accion="sumar">+</button>
                                </td>
                                <td class="p-4 font-semibold text-gray-700 dark:text-teal-200 total-producto" data-id="{{ $id }}">
                                    ${{ $producto['precio'] * $producto['cantidad'] }}
                                </td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('carrito.eliminar', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash-alt text-lg"></i>
                                        </button> 
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="checkout-box">
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Resumen de Compra</h3>
                <label for="notas" class="block text-gray-600 mb-2">Notas:</label>
                <textarea id="notas" class="w-full p-2 border rounded-lg" rows="3" placeholder="Añade instrucciones especiales..."></textarea>
                <h4 class="mt-4 text-lg font-bold">Total: <span id="cart-total">${{ array_reduce($carrito, fn($total, $producto) => $total + ($producto['precio'] * $producto['cantidad']), 0) }}</span></h4>
                <div class="mt-4 flex items-center">
                    <input type="checkbox" id="terminos" class="mr-2" onchange="toggleCheckoutButton()">
                    <label for="terminos" class="text-gray-600">Aceptar términos y condiciones</label>
                </div>
                <button id="checkout-btn" onclick="checkout()" type="submit" disabled class="btn btn-primary mt-6 w-full flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-amber-600 text-white px-6 py-3 text-center text-sm font-medium tracking-wide transition hover:bg-yellow-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-500 active:opacity-100 active:outline-offset-0">
                    Finalizar compra
                </button>
            </div>
        </div>
    </div>
    @else
    <div class="flex flex-col items-center justify-center text-center">
        <i class="fas fa-shopping-cart text-9xl text-gray-500 dark:text-gray-300 mt-4"></i>
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-300 mt-5">El carrito de compras se encuentra vacío.</h2>
        <p class="text-lg text-gray-800 dark:text-gray-300 mt-1">Agrega algunos productos.</p>
        <a href="/menu" class="inline-block rounded-md border border-transparent bg-rose-400 px-8 py-3 text-center font-medium text-white hover:bg-rose-500 dark:bg-amber-600 dark:hover:bg-amber-700 mt-8">Seguir comprando</a>
    </div>
    @endif
</section>

@include('partials.footer')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const botonesActualizar = document.querySelectorAll('.actualizar-carrito');
        const inputsCantidad = document.querySelectorAll('.cantidad-producto');
        const botonesEliminar = document.querySelectorAll('.eliminar-producto');
    
        // Función para actualizar el carrito con AJAX
        async function actualizarCarrito(id, accion, cantidad = null) {
            let formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}'); // Token de seguridad
            formData.append('_method', 'PATCH'); // Laravel usa PATCH para actualizar
            formData.append('accion', accion);
            if (cantidad !== null) formData.append('cantidad', cantidad);
    
            let response = await fetch(`/carrito/actualizar/${id}`, {
                method: 'POST',
                body: formData
            });
    
            let data = await response.json();
            if (data.success) {
                // Actualizar cantidad y total
                document.querySelector(`.cantidad-producto[data-id="${id}"]`).value = data.cantidad;
                document.querySelector(`.total-producto[data-id="${id}"]`).innerText = `$${data.total}`;
                document.getElementById('cart-total').innerText = `$${data.totalCarrito}`;
    
                // Si la cantidad es 0, eliminar el producto visualmente
                if (data.cantidad === 0) {
                    document.querySelector(`tr[data-id="${id}"]`).remove();
                }
            }
        }
    
        // Manejar botones de sumar/restar
        botonesActualizar.forEach(boton => {
            boton.addEventListener('click', function () {
                let id = this.dataset.id;
                let accion = this.dataset.accion;
                actualizarCarrito(id, accion);
            });
        });
    
        // Manejar cambios manuales en la cantidad
        inputsCantidad.forEach(input => {
            input.addEventListener('change', function () {
                let id = this.dataset.id;
                let cantidad = this.value;
                actualizarCarrito(id, 'escribir', cantidad);
            });
        });
    
    });


    function checkout() {
    if (!document.getElementById('terminos').checked) {
        alert('Debes aceptar los términos y condiciones para continuar.');
        return;
    }
    window.location.href = "{{ route('checkout.create') }}"; 
    }
    
    function toggleCheckoutButton() {
        const checkbox = document.getElementById('terminos');
        const button = document.getElementById('checkout-btn');
        button.disabled = !checkbox.checked;
    }


</script>

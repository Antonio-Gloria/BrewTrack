@include('partials.header')

<section class="relative min-h-screen bg-amber-50 dark:bg-teal-900 py-20 flex flex-col items-center justify-center">
    <h2 class="text-3xl font-bold text-neutral-700 dark:text-teal-100 mb-12 text-center">Finalizar Pago</h2>

    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md w-full max-w-md">

        <p class="text-lg text-gray-700 dark:text-gray-300 mb-4">
            Total a pagar: <strong class="text-xl font-bold text-teal-600 dark:text-teal-300">${{ $total }}</strong>
        </p>

        <script src="https://js.stripe.com/v3/"></script>

        <form id="payment-form">
            @csrf
            <div id="payment-element" class="mb-4">
                </div>

            <button id="submit-button" class_disabled="opacity-50" class="w-full rounded-lg bg-amber-600 text-white px-6 py-3 text-center text-lg font-medium tracking-wide transition hover:bg-yellow-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-500">
                Pagar Ahora
            </button>

            <div id="payment-message" class="text-red-500 mt-2"></div>
        </form>
    </div>
</section>

<script>
    // 6. JavaScript para inicializar Stripe
    const stripe = Stripe('{{ config('services.stripe.key') }}'); // Tu clave PUBLICABLE

    // 7. Usar el clientSecret pasado desde el controlador
    const options = {
        clientSecret: '{{ $clientSecret }}',
        appearance: {
            theme: 'stripe' // o 'night', 'flat'
        }
    };

    // 8. Crear e instanciar el Payment Element
    const elements = stripe.elements(options);
    const paymentElement = elements.create('payment');
    paymentElement.mount('#payment-element'); // Montar en el div

    // 9. Manejar el envío del formulario
    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const messageContainer = document.getElementById('payment-message');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        submitButton.disabled = true;
        messageContainer.textContent = '';

        // 10. Confirmar el pago con Stripe
        const { error } = await stripe.confirmPayment({
            elements,
            confirmParams: {
                // URL a la que redirigir si el pago es exitoso
                // DEBES crear esta ruta y vista (Paso 5)
                return_url: '{{ route('checkout.success') }}', // ¡IMPORTANTE!
            },
        });

        if (error) {
            // Mostrar error al cliente
            messageContainer.textContent = error.message;
            submitButton.disabled = false;
        } else {
            // Esto no debería pasar, la redirección ocurre primero
            messageContainer.textContent = "Procesando pago...";
        }
    });
</script>

@include('partials.footer')
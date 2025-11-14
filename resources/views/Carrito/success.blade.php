@include('partials.header')

<section class="relative min-h-screen bg-amber-50 dark:bg-teal-900 py-20 flex flex-col items-center justify-center text-center">
    
    <div class="bg-white dark:bg-gray-800 p-10 rounded-lg shadow-xl max-w-lg">
        
        <div class="flex justify-center mb-4">
            <svg class="w-20 h-20 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h2 class="text-3xl font-bold text-neutral-800 dark:text-teal-100 mb-4">
            ¡Pago completado con éxito!
        </h2>
        
        <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
            Gracias por tu compra. Hemos recibido tu pago y estamos procesando tu pedido. Recibirás una confirmación por correo electrónico en breve.
        </p>
        
        <a href="{{ route('menu.index') }}" class="inline-block rounded-md border border-transparent bg-amber-600 px-8 py-3 text-center font-medium text-white hover:bg-amber-700 dark:bg-amber-600 dark:hover:bg-amber-700">
            Seguir comprando
        </a>
    </div>

</section>

@include('partials.footer')
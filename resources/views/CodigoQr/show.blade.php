@include('partials.header')

<section class="relative bg-teal-900 dark:bg-teal-900 py-20"> {{-- Ajustado a tu color de fondo --}}
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-center">

    <div class="bg-gray-800 dark:bg-gray-800 shadow-2xl border border-teal-700 dark:border-teal-700 rounded-3xl overflow-hidden max-w-xl w-full">

        <div class="bg-amber-600 dark:bg-amber-600 py-6 px-6 text-center">
            <h2 class="text-4xl font-extrabold text-white tracking-wider uppercase">
                {{ $codigoqr->nombre }}
            </h2>
        </div>

        <div class="flex justify-center py-8 bg-gray-900 dark:bg-gray-900"> 
            <div class="bg-gray-700 dark:bg-gray-700 p-4 rounded-2xl shadow-lg border-2 border-amber-500 dark:border-amber-500"> 
                <img src="{{ asset($codigoqr->imagen) }}"
                     alt="{{ $codigoqr->nombre }}"
                     class="rounded-xl object-cover"
                     style="max-width: 300px;">
            </div>
        </div>

        <div class="px-8 py-4 pb-10 text-center bg-gray-800 dark:bg-gray-800">

            <p class="text-lg text-gray-300 dark:text-gray-300 leading-relaxed mb-6">
                {{ $codigoqr->descripcion }}
            </p>

            <hr class="border-amber-500 dark:border-amber-500 w-24 mx-auto mb-6">

            <h5 class="text-xl font-bold text-white mb-2"> 
                Recomendación del Barista
            </h5>

            <p class="text-md text-gray-400 dark:text-gray-400 italic">
                "{{ $codigoqr->recomendacion }}"
            </p>

        </div>
    </div>
    </div>
</section>

@include('partials.footer')
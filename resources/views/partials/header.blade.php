<title>{{ config('app.name') }}</title>
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/favicon.ico') }}" type="image/x-icon">
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/favicon32x32.png') }}" sizes="32x32">
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/android192x192.png') }}" sizes="192x192">
<link rel="icon" href="{{ asset('storage/Imagenes/Icono/android512x512.png') }}" sizes="512x512">

<link rel="preload" as="image" href="/storage/Imagenes/Genericas/fondoinicial_optimizada.webp" type="image/webp">
<link rel="preload" as="image" href="/storage/Imagenes/Icono/Logo1sinfondo.webp" type="image/webp">
<link rel="preload" as="image" href="/storage/Imagenes/Genericas/granosdecafe.webp" type="image/webp">


<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

@vite('resources/css/app.css')

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<nav x-data="{ mobileMenuIsOpen: false, loggedIn: false }" 
    x-init="
        fetch('/check-auth')
            .then(response => response.json())
            .then(data => { 
                loggedIn = data.authenticated; 
                localStorage.setItem('loggedIn', data.authenticated ? 'true' : 'false'); 
            })
            .catch(() => { 
                loggedIn = false; 
                localStorage.removeItem('loggedIn'); 
            });"
     		class="flex items-center justify-between bg-amber-100 px-6 py-4 dark:bg-teal-950 fixed top-0 left-0 right-0 z-50 shadow-lg" aria-label="penguin ui menu">	<!-- Brand Logo -->
	<a href="/" class="text-2xl font-bold text-neutral-700 dark:text-teal-100">
		<span style="font-family: 'Dancing Script">Brew<span style="font-family: 'Dancing Script" class="text-rose-400 dark:text-amber-600">Track</span></span>
	</a>
	
	<!-- Desktop Menu -->
	<ul class="hidden items-center gap-5 sm:flex">
		<li><a href="/" class="font-medium text-neutral-500 underline-offset-2 hover:text-rose-400 focus:outline-none focus:underline dark:text-zinc-50 dark:hover:text-amber-600">Inicio</a></li>
		<li><a href="/historia" class="font-medium text-neutral-500 underline-offset-2 hover:text-rose-400 focus:outline-none focus:underline dark:text-zinc-50 dark:hover:text-amber-600">Historia</a></li>
		<li><a href="/menu" class="font-medium text-neutral-500 underline-offset-2 hover:text-rose-400 focus:outline-none focus:underline dark:text-zinc-50 dark:hover:text-amber-600" aria-current="page">Menú</a></li>
		<li><a href="/carrito" class="fas fa-shopping-cart text-white hover:text-amber-600 transition-colors duration-300 cursor-pointer"></a></li>

	@auth

		
			<div class="relative" x-data="{ menuOpen: false }" @click.away="menuOpen = false">
				<button @click="menuOpen = !menuOpen" 
					class="flex items-center gap-2 font-medium text-white dark:text-zinc-50 cursor-pointer px-2 py-1 rounded-md bg-green-700 dark:bg-teal-800 shadow-md hover:shadow-lg transition-shadow w-30">
			
					<li><a class="fa-solid fa-mug-hot text-white"></a></li>
					<span :class="menuOpen ? 'rotate-180' : ''" class="text-xs transition-transform duration-300">▼</span>
				</button>
			
				<div x-show="menuOpen" x-transition 
					class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-green-600 dark:bg-teal-900 border border-green-700 dark:border-teal-700">
					
					<hr class="border-t-4 border-amber-500  my-0">

					<div class="px-4 py-2 text-white font-semibold text-left">
						{{ auth()->user()->nombre }}
					</div>

					<hr class="border-t border-white/10 my-2">

					<ul class="py-2">
						<li>
							<a href="/perfil" 
							   class="block px-4 py-2 text-sm font-medium text-white hover:bg-green-700 dark:hover:bg-teal-800">
							   Ver perfil
							</a>
						</li>
						<li>
							<a href="/reseñas/create" 
							   class="block px-4 py-2 text-sm font-medium text-white hover:bg-green-700 dark:hover:bg-teal-800">
							   Dejar una opinión
							</a>
						</li>

						@if(Auth::user() && in_array(Auth::user()->rol_id, ['3', '4', '5']))
							<a href="/productos" 
								class="block px-4 py-2 text-sm font-medium text-white hover:bg-green-700 dark:hover:bg-teal-800">
								Sistema
							</a>
						@endif

						<li>
							<form action="{{ route('logout') }}" method="POST">
								@csrf
								<button type="submit" 
										class="w-full text-left px-4 py-2 text-sm font-medium text-white hover:bg-green-700 dark:hover:bg-red-600">
									Cerrar sesión
								</button>
							</form>
						</li>
					</ul>
				</div>
			</div>
			
		</div>
    @endauth
	
		<!-- Login/Logout Button -->
		<li>
			<!-- Si el usuario no está logueado, muestra el botón de login -->
			@guest
			<span x-show="!loggedIn" @click="login()">
				<a href="/login" class="rounded-md bg-rose-400 px-4 py-2 text-center text-sm font-medium tracking-wide text-white hover:opacity-75 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-400 active:opacity-100 active:outline-offset-0 dark:bg-amber-600 dark:text-zinc-50 dark:focus-visible:outline-amber-600">
					Iniciar sesión
				</a>
			</span>
			@endguest
			
		</li> 
		
	</ul>
	
	<!-- Mobile Menu Button -->
	<button @click="mobileMenuIsOpen = !mobileMenuIsOpen" :aria-expanded="mobileMenuIsOpen" :class="mobileMenuIsOpen ? 'fixed top-6 right-6 z-20' : null" type="button" class="flex text-neutral-500 dark:text-zinc-50 sm:hidden" aria-label="mobile menu" aria-controls="mobileMenu">
		<svg x-cloak x-show="!mobileMenuIsOpen" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
			<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
		</svg>
		<svg x-cloak x-show="mobileMenuIsOpen" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
			<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
		</svg>
	</button>
	<!-- Mobile Menu -->
	<ul x-cloak x-show="mobileMenuIsOpen" x-transition:enter="transition motion-reduce:transition-none ease-out duration-300" x-transition:enter-start="-translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition motion-reduce:transition-none ease-out duration-300" x-transition:leave-start="translate-y-0" x-transition:leave-end="-translate-y-full" id="mobileMenu" class="fixed max-h-svh overflow-y-auto inset-x-0 top-0 z-10 flex flex-col divide-y divide-neutral-200 rounded-b-md bg-amber-100 px-6 pb-6 pt-20 dark:divide-gray-700 dark:bg-teal-950 sm:hidden">
		<li class="py-4"><a href="/" class="w-full text-lg font-medium text-neutral-500 hover:text-rose-400 focus:outline-none focus:underline dark:text-zinc-50 dark:hover:text-amber-600">Inicio</a></li>
		<li class="py-4"><a href="/historia" class="w-full text-lg font-medium text-neutral-500 hover:text-rose-400 focus:outline-none focus:underline dark:text-zinc-50 dark:hover:text-amber-600">Historia</a></li>
		<li class="py-4"><a href="/menu" class="w-full text-lg font-bold text-rose-400 hover:text-rose-400 hover:text-rose-400 focus:outline-none focus:underline dark:text-amber-600 dark:hover:text-amber-600" aria-current="page">Menú</a></li>
		<li class="py-4"><a href="/carrito" class="fas fa-shopping-cart text-white hover:text-amber-600 transition-colors duration-300 cursor-pointer"></a></li>
		
		<!-- Login/Logout Button -->
		<li class="mt-4 w-full border-none">
			<!-- Si el usuario está logueado, muestra el formulario de logout -->
			<span x-show="loggedIn" @click="logout()">
				<form action="{{ route('logout') }}" method="POST" class="inline">
					@csrf
					<button type="submit" class="rounded-md bg-red-500 px-4 py-2 block text-center text-sm font-medium text-white hover:bg-red-600">
						Cerrar sesión
					</button>
				</form>
			</span>
			<!-- Si el usuario no está logueado, muestra el botón de login -->
			<span x-show="!loggedIn" @click="login()">
				<a href="/login" class="rounded-md bg-rose-400 px-4 py-2 text-center text-sm font-medium tracking-wide text-white hover:opacity-75 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-400 active:opacity-100 active:outline-offset-0 dark:bg-amber-600 dark:text-zinc-50 dark:focus-visible:outline-amber-600">
					Iniciar sesión
				</a>
			</span>
		</li>
	</ul>
</nav>

<body class="bg-amber-100 dark:bg-teal-950">

{{-- Animaciones de movimiento al ver --}}

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>

<script>
    function login() {
        localStorage.setItem('loggedIn', 'true');
        window.location.reload(); // Recargar para sincronizar con el backend
    }

    function logout() {
    fetch('{{ route('logout') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).then(response => {
        if (response.ok) {
            localStorage.removeItem('loggedIn');
            window.location.href = '/login'; // Redirigir a la página de login
        } else {
            alert('Error al cerrar sesión');
        }
    }).catch(error => {
        console.error('Error en logout:', error);
    });

</script>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>@yield('title')</title>
</head>

<body class="bg-orange-50 text-stone-800">
    <!-- barra d navegacion -->
    <header class="bg-stone-800 text-orange-100 relative z-30">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold">
                Cartagena <span class="text-orange-400">Experience</span>
            </a>

            <nav class="hidden md:flex gap-6 text-sm font-medium">
                <a href="/" class="hover:text-orange-400">Inicio</a>
                <a href="#actividades_destacadas" class="hover:text-orange-400">Actividades destacadas</a>
                <a href="/eventos" class="hover:text-orange-400">Eventos</a>
                <a href="#" class="hover:text-orange-400">Información</a>
                <a href="#" class="hover:text-orange-400">Contacto</a>
            </nav>

            <!-- en caso d movil, aparece este boton -->
            <button onclick="toggleMenu()" class="md:hidden text-2xl bg-stone-700 px-3 py-1 rounded">☰</button>
        </div>
    </header>

    <!-- overlay del menu lateral del movil -->
    <div id="overlay" onclick="toggleMenu()" class="hidden fixed inset-0 bg-black/50 z-40">
    </div>

    <!-- menu lateral del movil -->
    <aside id="menuMovil" class="fixed top-0 left-0 right-0 w-full bg-stone-900 text-orange-100 z-50
        transform -translate-y-full transition-transform duration-300 rounded-b-3xl shadow-2xl">

        <nav class="flex flex-col items-center justify-center h-full gap-3 text-xl font-semibold align-center">
            <a href="/" class="text-xl font-bold pb-2 pt-4 border-b border-stone-800">
                Cartagena <span class="text-orange-400">Experience</span>
            </a>
            <a onclick="toggleMenu()" href="/" class="w-full px-6 py-4 border-b border-stone-700">Inicio</a>
            <a onclick="toggleMenu()" href="#actividades_destacadas"
                class="w-full px-6 py-4 border-b border-stone-700">Actividades destacadas</a>
            <a onclick="toggleMenu()" href="/eventos" class="w-full px-6 py-4 border-b border-stone-700">Eventos</a>
            <a onclick="toggleMenu()" href="#" class="w-full px-6 py-4 border-b border-stone-700">Información</a>
            <a onclick="toggleMenu()" href="#" class="w-full px-6 py-4 pb-6 border-b border-stone-700">Contacto</a>
        </nav>
    </aside>

    <main>
        @yield('content')
    </main>

    <footer class="bg-stone-900 text-orange-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="font-bold mb-2">Cartagena Experience</h3>
                <p class="text-sm opacity-80">
                    Actividades, eventos y ocio en Cartagena.
                </p>
            </div>

            <div>
                <h4 class="font-semibold mb-2">Secciones</h4>
                <ul class="text-sm space-y-1 opacity-80">
                    <li class="transition-transform duration-300 ease-in-out hover:translate-x-1"><a href="/">Inicio</a>
                    </li>
                    <li class="transition-transform duration-300 ease-in-out hover:translate-x-1"><a
                            href="/eventos">Eventos</a></li>
                    <li class="transition-transform duration-300 ease-in-out hover:translate-x-1"><a
                            href="#actividades_destacadas">Actividades destacadas</a></li>
                    <li class="transition-transform duration-300 ease-in-out hover:translate-x-1"><a
                            href="#">Información</a></li>
                    <li class="transition-transform duration-300 ease-in-out hover:translate-x-1"><a
                            href="#">Contacto</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-2">Contacto</h4>
                <a href="mailto:info@cartagenaexperience.es"
                    class="text-sm opacity-80 hover:underline">info@cartagenaexperience.es</a>
            </div>
        </div>
    </footer>

    <!-- script para las imagenes del hero -->
    <script>
        const slides = document.querySelectorAll('.hero-slide');
        let current = 0;

        setInterval(() => {
            slides[current].classList.remove('opacity-100');
            slides[current].classList.add('opacity-0');

            current = (current + 1) % slides.length;

            slides[current].classList.remove('opacity-0');
            slides[current].classList.add('opacity-100');
        }, 4000);
    </script>

    <!-- script pa menu lateral de movil y overlay -->
    <script>
        function toggleMenu() {
            const menu = document.getElementById('menuMovil');
            const overlay = document.getElementById('overlay');

            menu.classList.toggle('-translate-y-full');
            overlay.classList.toggle('hidden');
        }
    </script>

</body>

</html>
@extends('layouts.base')
@section('title', 'Inicio')

@section('content')

    <!-- hero principal -->
    <section class="bg-gradient-to-r from-orange-600 to-amber-500 text-white">
        <div class="max-w-7xl mx-auto px-4 py-24 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h2 class="text-5xl font-extrabold mb-6">
                    Vive Cartagena<br>
                    <span class="text-orange-100">como nunca</span>
                </h2>
                <p class="mb-8 max-w-md opacity-90">
                    Planes culturales, ocio y experiencias únicas durante todo el año.
                </p>
                <a href="/eventos"
                    class="inline-block bg-stone-900 px-8 py-3 rounded-full font-semibold hover:bg-stone-800">
                    Ver eventos
                </a>
            </div>

            <!-- imagenes q van alternando -->
            <div class="relative h-[350px] md:h-[300px] rounded-xl overflow-hidden shadow-xl">
                <img src="{{ asset('images/hero.jpg') }}"
                    class="hero-slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="{{ asset('images/hero1.jpg') }}"
                    class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="{{ asset('images/hero2.jpg') }}"
                    class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="{{ asset('images/hero3.jpg') }}"
                    class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="{{ asset('images/hero4.jpg') }}"
                    class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>
        </div>
    </section>

    <!-- actividades destacadas -->
    <section id="actividades_destacadas" class="max-w-7xl mx-auto px-4 py-20">
        <h3 class="text-3xl font-bold text-center mb-12">
            Actividades destacadas
        </h3>

        <!-- cards de las actividades -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">

            <article class="bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <div class="h-48">
                    <img src="{{ asset('images/ruta.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1">
                    <h4 class="font-semibold text-lg mb-1">Ruta histórica</h4>
                    <p class="text-sm text-stone-600">Teatro romano y murallas</p>
                </div>
            </article>

            <article class="bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <div class="h-48">
                    <img src="{{ asset('images/kayak.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1">
                    <h4 class="font-semibold text-lg mb-1">Kayak en el puerto</h4>
                    <p class="text-sm text-stone-600">Experiencia marina</p>
                </div>
            </article>

            <article class="bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <div class="h-48">
                    <img src="{{ asset('images/gastronomia.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1">
                    <h4 class="font-semibold text-lg mb-1">Gastronomía local</h4>
                    <p class="text-sm text-stone-600">Sabores tradicionales</p>
                </div>
            </article>

            <article class="bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <div class="h-48">
                    <img src="{{ asset('images/senderismo.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1">
                    <h4 class="font-semibold text-lg mb-1">Senderismo</h4>
                    <p class="text-sm text-stone-600">Naturaleza y vistas</p>
                </div>
            </article>

            <article class="bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <div class="h-48">
                    <img src="{{ asset('images/barco.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1">
                    <h4 class="font-semibold text-lg mb-1">Paseo en barco</h4>
                    <p class="text-sm text-stone-600">Atardecer</p>
                </div>
            </article>

            <article class="bg-white rounded-xl shadow hover:shadow-lg transition flex flex-col overflow-hidden">
                <div class="h-48">
                    <img src="{{ asset('images/arte.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex-1">
                    <h4 class="font-semibold text-lg mb-1">Arte urbano</h4>
                    <p class="text-sm text-stone-600">Cultura contemporánea</p>
                </div>
            </article>

        </div>
    </section>

@endsection
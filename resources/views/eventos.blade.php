@extends('layouts.base')
@section('title', 'Eventos')

@section('content')

    <section class="max-w-7xl mx-auto px-4 py-16">
        <h1 class="text-4xl font-bold mb-4">Eventos en Cartagena</h1>
        <p class="text-stone-600 mb-10">
            Descubre los mejores planes de hoy y esta semana.
        </p>

        <!-- filtros -->
        <div class="flex flex-wrap gap-3 mb-10">
            <a href="/eventos/"
                class="px-5 py-2 bg-white rounded-full shadow text-sm hover:bg-orange-100 cursor-pointer">Todos</a>
            <a href="/eventos?filtro=hoy"
                class="px-5 py-2 bg-white rounded-full shadow text-sm hover:bg-red-100 cursor-pointer">Hoy</a>
            <a href="/eventos?filtro=semana"
                class="px-5 py-2 bg-white rounded-full shadow text-sm hover:bg-blue-100 cursor-pointer">Semana</a>
            <a href="/eventos?filtro=gratis"
                class="px-5 py-2 bg-white rounded-full shadow text-sm hover:bg-pink-100 cursor-pointer">Gratis</a>
            <a href="/eventos?filtro=familias"
                class="px-5 py-2 bg-white rounded-full shadow text-sm hover:bg-yellow-100 cursor-pointer">Familias</a>
        </div>

        <!-- grid de eventos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($eventos as $evento)
                <a href="/evento/{{ $evento['slug'] }}" class="bg-white rounded-xl shadow p-5 relative hover:shadow-lg transition-transform duration-300 ease-out 
                            hover:scale-110">

                    <span @class([
                        "absolute top-3 right-3 text-white text-xs px-3 py-1 rounded-full",
                        'bg-pink-600' => $evento['tipo'] === 'gratis',
                        'bg-blue-600' => $evento['tipo'] === 'semana',
                        'bg-yellow-600' => $evento['tipo'] === 'familias',
                        'bg-red-600' => $evento['tipo'] === 'hoy'
                    ])>
                        {{ ucfirst($evento['tipo']) }}
                    </span>

                    <h3 class="font-semibold text-lg">{{ $evento['titulo'] }}</h3>
                    <p class="text-sm text-stone-600">{{ $evento['lugar'] }}</p>
                </a>
            @endforeach
        </div>

        <!-- paginacion (no esta funcional) -->
        <div class="flex justify-center gap-3 mt-14">
            <span class="px-4 py-2 bg-stone-800 text-white rounded-full cursor-pointer">1</span>
            <span class="px-4 py-2 bg-white rounded-full shadow cursor-pointer">2</span>
            <span class="px-4 py-2 bg-white rounded-full shadow cursor-pointer">3</span>
        </div>
    </section>

@endsection
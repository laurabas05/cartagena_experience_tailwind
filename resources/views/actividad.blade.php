@extends('layouts.base')
@section('title', 'Ruta histórica')

@section('content')

    <section class="max-w-7xl mx-auto px-4 py-16">

        <!-- imagen de la actividad -->
        <img src="{{ $evento['imagen'] }}" class="w-full h-80 object-cover rounded-xl shadow mb-12">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-16">

            <!-- tabla de informacion -->
            <div>
                <h1 class="text-4xl font-bold mb-4">{{ $evento['titulo'] }}</h1>
                <p class="text-stone-600 leading-relaxed mb-5">
                    {{ $evento['descripcion'] }}
                </p>
                <div class="overflow-x-auto">
                    <table class="w-full bg-white rounded-xl shadow">
                        <tr class="border-b">
                            <td class="p-4 font-semibold">Horario</td>
                            <td class="p-4">{{ $evento['horario'] }}</td>
                        </tr>
                        <tr class="border-b">
                            <td class="p-4 font-semibold">Precio</td>
                            <td class="p-4">{{ $evento['precio'] }} €</td>
                        </tr>
                        <tr>
                            <td class="p-4 font-semibold">Duración</td>
                            <td class="p-4">{{ $evento['duracion'] }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- formulario de reserva -->
            <div class="bg-white rounded-xl shadow p-8 max-w-full">
                <h2 class="text-2xl font-bold mb-6">Reserva tu plaza</h2>

                <form method="POST" action="/reserva" class="space-y-4">
                    @csrf
                    <input name="nombre" placeholder="Nombre" class="w-full border p-3 rounded">
                    <input name="email" placeholder="Email" class="w-full border p-3 rounded">
                    <input type="date" name="fecha" class="w-full border p-3 rounded">
                    <input name="personas" placeholder="Personas" class="w-full border p-3 rounded">

                    <button class="w-full bg-orange-600 text-white py-3 rounded-full font-semibold">
                        Reservar
                    </button>
                </form>
            </div>
        </div>

        <!-- modal al realizar la reserva -->
        @if(session('reserva_ok'))
            <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
                <div class="bg-white p-6 rounded-xl shadow text-center max-w-sm w-full mx-4">
                    <h3 class="text-xl font-bold mb-2">Reserva enviada</h3>
                    <p class="text-stone-600 mb-4">Tu reserva ha sido completada correctamente.</p>
                    <a href="/eventos" class="inline-block bg-orange-600 text-white px-5 py-2 rounded-full">
                        Cerrar
                    </a>
                </div>
            </div>
        @endif

    </section>

@endsection
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('index');
});

// eventos estaticos
$eventos = [
    [
        'slug' => 'concierto-puerto',
        'titulo' => 'Concierto al aire libre',
        'lugar' => 'Puerto de Cartagena',
        'tipo' => 'gratis',
        'descripcion' => 'Disfruta de una velada musical única al aire libre en el puerto de Cartagena. Un entorno privilegiado junto al mar donde artistas locales y regionales ofrecen conciertos en directo, creando una experiencia perfecta para relajarse, socializar y vivir la música bajo el cielo nocturno. Ideal para todos los públicos y amantes del ambiente cultural.',
        'precio' => '0',
        'imagen' => '/images/concierto.jpg',
        'horario' => '21:00 - 23:00',
        'duracion' => '2 horas'
    ],
    [
        'slug' => 'festival-gastronomico',
        'titulo' => 'Festival gastronómico',
        'lugar' => 'Centro histórico',
        'tipo' => 'semana',
        'descripcion' => 'Un evento dedicado a los sabores más auténticos de la gastronomía local y mediterránea. Durante toda la jornada podrás recorrer diferentes puestos de comida, foodtrucks y degustaciones de productos tradicionales, acompañados de música en directo y actividades para todos los públicos. Una experiencia pensada para disfrutar con amigos o en familia.',
        'precio' => '5',
        'imagen' => '/images/festival_gastronomico.jpeg',
        'horario' => '12:00 - 18:00',
        'duracion' => '6 horas'
    ],
    [
        'slug' => 'ruta-nocturna',
        'titulo' => 'Ruta nocturna guiada',
        'lugar' => 'Casco antiguo',
        'tipo' => 'hoy',
        'descripcion' => 'Descubre la historia y los rincones más emblemáticos de Cartagena a través de una ruta nocturna guiada. Pasea por el casco antiguo mientras conoces anécdotas, leyendas y hechos históricos que han marcado la ciudad. Una actividad cultural diferente que combina historia, arquitectura y una atmósfera única al caer la noche.',
        'precio' => '15',
        'imagen' => '/images/ruta_nocturna.jpg',
        'horario' => '22:30 - 00:00',
        'duracion' => '1 h 30 min'
    ],
    [
        'slug' => 'cine-verano',
        'titulo' => 'Cine de verano',
        'lugar' => 'Parque Torres',
        'tipo' => 'familias',
        'descripcion' => 'Vive la magia del cine al aire libre en una de las zonas verdes más emblemáticas de la ciudad. El cine de verano ofrece proyecciones de películas para todos los públicos en un ambiente relajado y familiar. Trae tu manta o silla y disfruta de una noche de cine bajo las estrellas, perfecta para compartir con amigos o en familia.',
        'precio' => '8',
        'imagen' => '/images/cine_verano.jpg',
        'horario' => '22:00 - 00:00',
        'duracion' => '2 horas'
    ],
    [
        'slug' => 'paseo-barco-atardecer',
        'titulo' => 'Paseo en barco al atardecer',
        'lugar' => 'Puerto deportivo',
        'tipo' => 'dia',
        'descripcion' => 'Disfruta de un relajante paseo en barco mientras el sol se pone sobre el mar Mediterráneo. La actividad incluye una breve travesía por la costa, vistas panorámicas de la ciudad desde el agua y un ambiente tranquilo ideal para parejas o grupos pequeños. Una forma diferente y especial de vivir el atardecer en Cartagena.',
        'precio' => '15',
        'imagen' => '/images/barco.jpg',
        'horario' => '19:30 - 21:00',
        'duracion' => '1 hora y 30 minutos'
    ],
    [
        'slug' => 'jornada-arte-urbano',
        'titulo' => 'Jornada de arte urbano',
        'lugar' => 'Barrio universitario',
        'tipo' => 'dia',
        'descripcion' => 'Una jornada dedicada al arte urbano y la creatividad contemporánea. Durante el evento, artistas locales realizarán murales en directo, habrá talleres de graffiti, exposiciones y charlas sobre el impacto del arte urbano en la ciudad. Una propuesta cultural diferente que mezcla expresión artística, participación ciudadana y ambiente joven.',
        'precio' => '0',
        'imagen' => '/images/arte.jpg',
        'horario' => '11:00 - 17:00',
        'duracion' => '6 horas'
    ],
    [
        'slug' => 'taller-kayak-costa',
        'titulo' => 'Taller de kayak por la costa',
        'lugar' => 'Playa de Cala Cortina',
        'tipo' => 'dia',
        'descripcion' => 'Actividad deportiva y educativa pensada para descubrir la costa de Cartagena desde el mar. Incluye una breve formación inicial sobre seguridad y manejo del kayak, seguida de una ruta guiada por zonas cercanas a la costa. Es una propuesta ideal tanto para principiantes como para quienes buscan una experiencia activa en contacto con la naturaleza.',
        'precio' => '12',
        'imagen' => '/images/kayak.jpg',
        'horario' => '09:30 - 12:30',
        'duracion' => '3 horas'
    ],
    [
        'slug' => 'mercado-artesania-local',
        'titulo' => 'Mercado de artesanía local',
        'lugar' => 'Plaza del Ayuntamiento',
        'tipo' => 'dia',
        'descripcion' => 'Un mercado al aire libre donde artesanos locales exponen y venden productos hechos a mano como cerámica, joyería, textiles y decoración. El evento está pensado para pasear con calma, conocer a los creadores y apoyar el comercio local. Durante la jornada habrá música ambiente y pequeñas demostraciones de oficios tradicionales.',
        'precio' => '0',
        'imagen' => '/images/artesania.jpg',
        'horario' => '10:00 - 14:00',
        'duracion' => '4 horas'
    ],
];

// lista de eventos y filtros
Route::get('/eventos', function (Request $request) use ($eventos) {

    $filtrados = $eventos;

    if ($request->filtro) {
        $filtrados = array_filter($eventos, function ($evento) use ($request) {
            return $evento['tipo'] == $request->filtro;
        });
    }

    return view('eventos', ['eventos' => $filtrados]);
});

// detalle de la actividad
Route::get('/evento/{slug}', function ($slug) use ($eventos) {

    $evento = collect($eventos)->firstWhere('slug', $slug);

    if (!$evento) {
        abort(404);
    }

    return view('actividad', compact('evento'));
});

// envio falso del form
Route::post('/reserva', function () {
    return back()->with('reserva_ok', true);
});
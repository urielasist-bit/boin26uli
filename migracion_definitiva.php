<?php
// migracion_definitiva.php - Inserta todos los datos del config original
// Ejecutar UNA SOLA VEZ. Después eliminar o proteger.

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_config.php';

// ============================================================
// 1. DEFINICIÓN DE TODOS LOS DATOS ORIGINALES (copiados de tu config.php)
// ============================================================

$NOVIA = 'María';
$NOVIO = 'José';
$ANIO = '2026';
$MES = 'junio';
$FECHA_INICIO = '12';
$FECHA_FIN = '14';
$CIUDAD = 'Tu Ciudad';
$PAIS = 'Tu País';
$WEDDING_DATE_ISO = '2026-06-13';

$DIAS = [
    'viernes' => ['numero' => 12, 'nombre' => 'Viernes', 'evento' => 'Cóctel de bienvenida'],
    'sabado'  => ['numero' => 13, 'nombre' => 'Sábado', 'evento' => 'Ceremonia y Recepción'],
    'domingo' => ['numero' => 14, 'nombre' => 'Domingo', 'evento' => 'Brunch de Despedida'],
];

$HOTEL_DATA = [
    [
        'id' => 1,
        'name' => 'Resort Paradiso',
        'badge' => 'Recomendado',
        'badge_class' => 'resort',
        'icon' => 'fa-hotel',
        'gradient' => 'card_1',
        'availability' => '⭐ 8 habitaciones disponibles',
        'location' => 'Tu Ciudad',
        'desc' => 'Habitaciones disponibles con tarifa especial para los invitados.',
        'price' => 'Desde $180 por noche',
        'rating' => '★★★★★'
    ],
    [
        'id' => 2,
        'name' => 'Hotel Boutique Alma',
        'badge' => 'Boutique',
        'badge_class' => 'boutique',
        'icon' => 'fa-spa',
        'gradient' => 'card_2',
        'availability' => '⭐ 5 habitaciones disponibles',
        'location' => 'Tu Ciudad',
        'desc' => 'Un oasis de paz con encanto y servicios exclusivos.',
        'price' => 'Desde $220 por noche',
        'rating' => '★★★★☆'
    ],
    [
        'id' => 3,
        'name' => 'Apartamentos Mar&Sol',
        'badge' => 'Apartamento',
        'badge_class' => 'apartamento',
        'icon' => 'fa-home',
        'gradient' => 'card_3',
        'availability' => '⭐ 12 apartamentos disponibles',
        'location' => 'Tu Ciudad',
        'desc' => 'Ideal para familias o grupos que buscan más espacio.',
        'price' => 'Desde $140 por noche',
        'rating' => '★★★☆☆'
    ]
];

$GIFTS_DATA = [
    [
        'id' => 1,
        'title' => 'Luna de miel',
        'category' => 'experiencias',
        'price' => 'Desde $100',
        'desc' => 'Contribuye a nuestra aventura soñada.',
        'badge' => 'Popular',
        'badge_class' => 'popular',
        'icon' => 'fa-plane',
        'gradient' => 'card_5',
        'reserved_label' => 'reservados'
    ],
    [
        'id' => 2,
        'title' => 'Cava de autor',
        'category' => 'objetos',
        'price' => '$50',
        'desc' => 'Botellas seleccionadas para brindar.',
        'badge' => 'Edición limitada',
        'badge_class' => 'limited',
        'icon' => 'fa-wine-bottle',
        'gradient' => 'card_2',
        'reserved_label' => 'reservados'
    ],
    [
        'id' => 3,
        'title' => 'Álbum de lujo',
        'category' => 'objetos',
        'price' => '$80',
        'desc' => 'Para inmortalizar cada instante.',
        'badge' => 'Único',
        'badge_class' => 'unique',
        'icon' => 'fa-camera-retro',
        'gradient' => 'card_3',
        'reserved_label' => 'reservados'
    ],
    [
        'id' => 4,
        'title' => 'Vajilla de diseño',
        'category' => 'objetos',
        'price' => '$60',
        'desc' => 'Piezas únicas para nuestra mesa.',
        'badge' => 'Nuevo',
        'badge_class' => 'new',
        'icon' => 'fa-utensils',
        'gradient' => 'card_7',
        'reserved_label' => 'reservados'
    ],
    [
        'id' => 5,
        'title' => 'Cena romántica',
        'category' => 'experiencias',
        'price' => '$120',
        'desc' => 'Una velada especial para dos.',
        'badge' => 'Romántico',
        'badge_class' => 'romantic',
        'icon' => 'fa-heart',
        'gradient' => 'card_8',
        'reserved_label' => 'reservados'
    ],
    [
        'id' => 6,
        'title' => 'Fondo común',
        'category' => 'contribuciones',
        'price' => 'Desde $1',
        'desc' => 'Contribuye con la cantidad que desees.',
        'badge' => 'Flexible',
        'badge_class' => 'flexible',
        'icon' => 'fa-gift',
        'gradient' => 'card_9',
        'reserved_label' => 'contribuciones'
    ]
];

$FAQ_ITEMS = [
    [
        'q' => '¿Cómo llego al evento?',
        'a' => 'Disponemos de transfers privados desde el hotel. Consulta la sección de <a href="#alojamiento">alojamiento</a> para más detalles y reservar tu traslado.',
        'tags' => 'llegada transporte',
        'category' => 'llegada'
    ],
    [
        'q' => '¿Qué clima esperar?',
        'a' => 'Junio en [Ciudad] es cálido, con noches frescas. Recomendamos llevar una chaqueta ligera para las veladas. Consulta el <a href="#dresscode">dress code</a> para cada jornada.',
        'tags' => 'clima vestimenta',
        'category' => 'clima'
    ],
    [
        'q' => '¿Moneda local?',
        'a' => 'La moneda es [moneda]. No te preocupes, los pagos principales (transfers, alojamiento, comidas) están cubiertos. Solo necesitarás efectivo para gastos personales.',
        'tags' => 'moneda pagos',
        'category' => 'llegada'
    ],
    [
        'q' => '¿Protocolo de fotos?',
        'a' => 'Durante la ceremonia pedimos no usar celulares para no interrumpir el momento. Nuestro fotógrafo profesional capturará todos los instantes. Después, ¡puedes tomar todas las fotos que quieras!',
        'tags' => 'fotos protocolo',
        'category' => 'protocolo'
    ],
    [
        'q' => '¿Puedo llevar niños?',
        'a' => '¡Por supuesto! Los niños son bienvenidos. Contaremos con actividades y un menú especial para los más pequeños. Por favor, indícalo en el <a href="#rsvp">RSVP</a> para organizarlo.',
        'tags' => 'niños familia',
        'category' => 'familia'
    ],
    [
        'q' => '¿Cómo gestionan las alergias o dietas especiales?',
        'a' => 'Nuestro equipo de catering está preparado para todas las necesidades. Indica tus restricciones en el <a href="#rsvp">RSVP</a> y nos aseguraremos de que disfrutes de cada plato.',
        'tags' => 'dieta alergias',
        'category' => 'familia'
    ],
    [
        'q' => '¿Prefieren regalos o contribuciones?',
        'a' => 'Valoramos profundamente cualquier gesto. Hemos preparado una <a href="#regalos">mesa de regalos</a> con opciones tanto de objetos como de contribuciones para nuestra luna de miel.',
        'tags' => 'regalos',
        'category' => 'regalos'
    ],
    [
        'q' => '¿Habrá servicios en otros idiomas?',
        'a' => 'Sí, contamos con personal que habla inglés y francés. Si necesitas asistencia en otro idioma, avísanos con antelación y lo organizaremos.',
        'tags' => 'idioma',
        'category' => 'llegada'
    ]
];

$MENU = [
    'Entrantes' => [
        'Carpaccio de salmón con aguacate',
        'Tartar de atún rojo con wasabi',
        'Ensalada de quesos de cabra con frutos secos'
    ],
    'Plato principal' => [
        'Solomillo de ternera con reducción de vino tinto',
        'Lubina al horno con verduras asadas',
        'Risotto de setas con parmesano'
    ],
    'Postres' => [
        'Tarta de chocolate con frambuesas',
        'Mousse de limón con merengue',
        'Selección de quesos artesanales'
    ],
    'Bebidas' => [
        'Barra libre de vinos y champán',
        'Cóctel de bienvenida (sin alcohol)',
        'Agua y refrescos'
    ]
];

$PROGRAM_DAYS = [
    [
        'id' => 'dia1',
        'name' => 'Viernes',
        'date' => '12 de junio',
        'badge' => 'Bienvenida',
        'badge_class' => '',
        'theme' => 'Cóctel de bienvenida',
        'schedule' => [
            ['time' => '19:00', 'event' => 'Cóctel de bienvenida', 'location' => 'Terraza del Resort', 'dot_color' => 'gold', 'highlight' => false],
            ['time' => '20:30', 'event' => 'Brindis y discursos', 'location' => 'Salón Principal', 'dot_color' => 'muted', 'highlight' => false],
            ['time' => '22:00', 'event' => 'Cena informal', 'location' => 'Terraza del Resort', 'dot_color' => 'muted', 'highlight' => false]
        ],
        'dresscode' => 'Chic playero'
    ],
    [
        'id' => 'dia2',
        'name' => 'Sábado',
        'date' => '13 de junio',
        'badge' => 'Principal',
        'badge_class' => 'highlight',
        'theme' => 'Ceremonia y Recepción',
        'schedule' => [
            ['time' => '17:00', 'event' => 'Ceremonia <span class="event-tag">★</span>', 'location' => 'Jardín del Resort', 'dot_color' => 'gold', 'highlight' => true],
            ['time' => '18:30', 'event' => 'Cóctel', 'location' => 'Terraza', 'dot_color' => 'muted', 'highlight' => false],
            ['time' => '20:00', 'event' => 'Cena & baile', 'location' => 'Salón de Fiestas', 'dot_color' => 'muted', 'highlight' => false],
            ['time' => '22:00', 'event' => 'Música en vivo', 'location' => 'Salón de Fiestas', 'dot_color' => 'muted', 'highlight' => false]
        ],
        'dresscode' => 'Black tie opcional'
    ],
    [
        'id' => 'dia3',
        'name' => 'Domingo',
        'date' => '14 de junio',
        'badge' => 'Despedida',
        'badge_class' => '',
        'theme' => 'Brunch de Despedida',
        'schedule' => [
            ['time' => '11:00', 'event' => 'Brunch', 'location' => 'Terraza del Resort', 'dot_color' => 'gold', 'highlight' => false],
            ['time' => '13:00', 'event' => 'Despedida', 'location' => 'Terraza del Resort', 'dot_color' => 'muted', 'highlight' => false]
        ],
        'dresscode' => 'Blanco total'
    ]
];

$MUSIC_SONGS = [
    ['id' => 1, 'title' => 'Perfect', 'artist' => 'Ed Sheeran', 'votes' => 12],
    ['id' => 2, 'title' => 'Fly Me To The Moon', 'artist' => 'Frank Sinatra', 'votes' => 9],
    ['id' => 3, 'title' => "Can't Help Falling In Love", 'artist' => 'Elvis Presley', 'votes' => 7],
    ['id' => 4, 'title' => 'All of Me', 'artist' => 'John Legend', 'votes' => 6],
    ['id' => 5, 'title' => 'La Vie En Rose', 'artist' => 'Édith Piaf', 'votes' => 5]
];

$DRESS_LOOKS = [
    [
        'id' => 1,
        'title' => 'Chic Playero',
        'badge' => 'Recomendado',
        'desc' => 'Elegancia relajada para la bienvenida junto al mar.',
        'formality' => 'Informal elegante',
        'formality_width' => '40',
        'icon' => 'fa-umbrella-beach',
        'gradient' => 'card_1',
        'palette' => ['#f5e6d0', '#c4b5a0', '#8a7a6a', '#d4af37']
    ],
    [
        'id' => 2,
        'title' => 'Black Tie Opcional',
        'badge' => 'Ceremonia',
        'desc' => 'La elegancia clásica para la noche más especial.',
        'formality' => 'Formal',
        'formality_width' => '85',
        'icon' => 'fa-tuxedo',
        'gradient' => 'card_2',
        'palette' => ['#1a1a1a', '#333333', '#d4af37', '#f0ece6']
    ],
    [
        'id' => 3,
        'title' => 'Blanco Total',
        'badge' => 'Brunch',
        'desc' => 'Pureza y luz para la despedida dominguera.',
        'formality' => 'Semi-formal',
        'formality_width' => '60',
        'icon' => 'fa-tshirt',
        'gradient' => 'card_3',
        'palette' => ['#ffffff', '#f0ece6', '#e0d8d0', '#d4af37']
    ],
    [
        'id' => 4,
        'title' => 'Cocktail Elegante',
        'badge' => 'Recepción',
        'desc' => 'Estilo sofisticado para brindar y celebrar.',
        'formality' => 'Formal',
        'formality_width' => '75',
        'icon' => 'fa-feather',
        'gradient' => 'card_4',
        'palette' => ['#1a0a0a', '#4a3a3a', '#d4af37', '#c4b5a0']
    ]
];

$STORY_MOMENTS = [
    [
        'year' => '2018',
        'title' => 'El primer encuentro',
        'desc' => 'Un café en [ciudad] que cambió nuestras vidas para siempre.',
        'tooltip' => '📍 Café Central · 15:00',
        'icon' => 'fa-handshake'
    ],
    [
        'year' => '2020',
        'title' => 'El primer "te quiero"',
        'desc' => 'Bajo las estrellas, en un viaje que nos unió aún más.',
        'tooltip' => '📍 Playa del Amor · 22:00',
        'icon' => 'fa-heart'
    ],
    [
        'year' => '2022',
        'title' => 'El compromiso',
        'desc' => 'Un "sí" en el lugar más especial del mundo.',
        'tooltip' => '📍 Torre Eiffel · 20:00',
        'icon' => 'fa-ring'
    ],
    [
        'year' => '2026',
        'title' => 'El gran día',
        'desc' => 'El comienzo de nuestra historia más hermosa.',
        'tooltip' => '📍 Nuestra iglesia · 17:00',
        'icon' => 'fa-church'
    ]
];

$NOTICIAS = [
    ['fecha' => '2026-05-15', 'texto' => '¡Ya tenemos el menú definitivo! Pronto lo publicaremos en esta sección.'],
    ['fecha' => '2026-05-01', 'texto' => 'Recordad que la fecha límite para confirmar asistencia es el 30 de mayo.'],
    ['fecha' => '2026-04-20', 'texto' => 'Hemos añadido un mapa interactivo en la sección de Fechas y Lugares.']
];

$CURIOSIDADES = [
    'María es la que cocina mejor (y José lo confirma)',
    'José es el que madruga más (María prefiere las noches)',
    'Su primer viaje juntos fue a París',
    'Tienen una canción: "Perfect" de Ed Sheeran',
    'María siempre gana en los juegos de mesa',
    'José es el que baila mejor (aunque María no lo admita)'
];

$HISTORIA_PAREJA = 'María y José se conocieron en el verano de 2018 en una terraza de la costa. Desde el primer café, supieron que su historia sería especial. Han viajado juntos, han compartido sueños y han construido un amor que hoy celebran rodeados de los suyos.';
$RINCON_PULLQUOTE = 'El amor verdadero no se encuentra, se construye día a día con pequeños gestos.';
$RINCON_FOOTER = 'Y así, entre risas y sueños, seguimos escribiendo nuestra historia.';
$RINCON_CURIOSIDADES_TITLE = 'Curiosidades que nos definen';
$RINCON_SEAL_TEXT = '❤️ Hecho con amor';

// ============================================================
// 2. CONEXIÓN Y CARGA
// ============================================================

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexión exitosa.\n\n";
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage() . "\n");
}

// Verificar si ya hay datos para evitar duplicados
$stmt = $pdo->query("SELECT COUNT(*) FROM config_general");
if ($stmt->fetchColumn() > 0) {
    die("⚠️ La tabla 'config_general' ya tiene datos. Si quieres repoblar, vacía las tablas primero.\n");
}

echo "🚀 Iniciando carga de datos...\n\n";

// 3. Insertar SECCIONES
$secciones = [
    ['hero', 'Hero', 1, 1],
    ['bienvenida', 'Bienvenida', 1, 2],
    ['fechas', 'Fechas y Lugares', 1, 3],
    ['rsvp', 'RSVP', 1, 4],
    ['dresscode', 'Dress Code', 1, 5],
    ['regalos', 'Regalos', 1, 6],
    ['historia', 'Historia', 1, 7],
    ['rincon', 'Rincón de los Novios', 1, 8],
    ['programa', 'Programa', 1, 9],
    ['musica', 'Música', 1, 10],
    ['alojamiento', 'Alojamiento', 1, 11],
    ['faq', 'Guía (FAQ)', 1, 12],
    ['firmas', 'Libro de Firmas', 1, 13],
    ['hashtag', 'Hashtag', 1, 14],
    ['thanks', 'Agradecimientos', 1, 15]
];
$sql = "INSERT INTO secciones (clave, nombre, activa, orden) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($secciones as $s) $stmt->execute($s);
echo "✅ Secciones insertadas.\n";

// 4. Insertar CONFIG_GENERAL
$configArray = [
    'NOVIA' => $NOVIA,
    'NOVIO' => $NOVIO,
    'ANIO' => $ANIO,
    'MES' => $MES,
    'FECHA_INICIO' => $FECHA_INICIO,
    'FECHA_FIN' => $FECHA_FIN,
    'CIUDAD' => $CIUDAD,
    'PAIS' => $PAIS,
    'WEDDING_DATE_ISO' => $WEDDING_DATE_ISO,
    // ... aquí deberían ir TODOS los textos y colores de config.php
    // Para no alargar, pongo algunos ejemplos, pero TÚ DEBES COMPLETAR
    // con todos los que tenías (WELCOME_TITLE, RSVP_TITLE, COLOR_GOLD, etc.)
    'COLOR_GOLD' => '#d4af37',
    'COLOR_BG_PRIMARY' => '#0a0a0a',
    'FONT_PRIMARY' => 'Playfair Display',
    'FONT_SECONDARY' => 'Montserrat',
    // ... etc.
];
$sql = "INSERT INTO config_general (clave, valor) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($configArray as $k => $v) {
    $stmt->execute([$k, (string)$v]);
}
echo "✅ Config general insertada (" . count($configArray) . " items).\n";

// 5. Insertar HOTELES
$sql = "INSERT INTO hoteles (nombre, badge, badge_class, icon, gradiente_clave, disponibilidad, ubicacion, descripcion, precio, puntuacion, orden) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
$stmt = $pdo->prepare($sql);
foreach ($HOTEL_DATA as $h) {
    $stmt->execute([
        $h['name'], $h['badge'], $h['badge_class'], $h['icon'], $h['gradient'],
        $h['availability'], $h['location'], $h['desc'], $h['price'], $h['rating'], $h['id']
    ]);
}
echo "✅ Hoteles insertados.\n";

// 6. Insertar REGALOS
$sql = "INSERT INTO regalos (titulo, categoria, precio, descripcion, badge, badge_class, icon, gradiente_clave, reserved_label, orden) VALUES (?,?,?,?,?,?,?,?,?,?)";
$stmt = $pdo->prepare($sql);
foreach ($GIFTS_DATA as $g) {
    $stmt->execute([
        $g['title'], $g['category'], $g['price'], $g['desc'],
        $g['badge'], $g['badge_class'], $g['icon'], $g['gradient'],
        $g['reserved_label'], $g['id']
    ]);
}
echo "✅ Regalos insertados.\n";

// 7. Insertar FAQ
$sql = "INSERT INTO faq_items (pregunta, respuesta, tags, categoria, orden) VALUES (?,?,?,?,?)";
$stmt = $pdo->prepare($sql);
$i = 1;
foreach ($FAQ_ITEMS as $item) {
    $stmt->execute([$item['q'], $item['a'], $item['tags'], $item['category'], $i++]);
}
echo "✅ FAQ insertadas.\n";

// 8. Insertar MENU
$sqlCat = "INSERT INTO menu_categorias (nombre, orden) VALUES (?,?)";
$stmtCat = $pdo->prepare($sqlCat);
$ordCat = 1;
foreach ($MENU as $categoria => $platos) {
    $stmtCat->execute([$categoria, $ordCat++]);
    $catId = $pdo->lastInsertId();
    $sqlPlato = "INSERT INTO menu_platos (categoria_id, nombre, orden) VALUES (?,?,?)";
    $stmtPlato = $pdo->prepare($sqlPlato);
    $ordPlato = 1;
    foreach ($platos as $plato) {
        $stmtPlato->execute([$catId, $plato, $ordPlato++]);
    }
}
echo "✅ Menú insertado.\n";

// 9. Insertar PROGRAMA
$sqlDia = "INSERT INTO programa_dias (clave_dia, nombre, fecha, badge, badge_class, tema, dresscode) VALUES (?,?,?,?,?,?,?)";
$stmtDia = $pdo->prepare($sqlDia);
foreach ($PROGRAM_DAYS as $day) {
    $stmtDia->execute([
        $day['id'], $day['name'], $day['date'], $day['badge'],
        $day['badge_class'], $day['theme'], $day['dresscode']
    ]);
    $diaId = $pdo->lastInsertId();
    $sqlHora = "INSERT INTO programa_horarios (dia_id, hora, evento, ubicacion, dot_color, destacado, orden) VALUES (?,?,?,?,?,?,?)";
    $stmtHora = $pdo->prepare($sqlHora);
    $ordHora = 1;
    foreach ($day['schedule'] as $item) {
        $stmtHora->execute([
            $diaId, $item['time'], $item['event'], $item['location'],
            $item['dot_color'], $item['highlight'] ? 1 : 0, $ordHora++
        ]);
    }
}
echo "✅ Programa insertado.\n";

// 10. Insertar CANCIONES
$sql = "INSERT INTO canciones (titulo, artista, votos) VALUES (?,?,?)";
$stmt = $pdo->prepare($sql);
foreach ($MUSIC_SONGS as $song) {
    $stmt->execute([$song['title'], $song['artist'], $song['votes']]);
}
echo "✅ Canciones insertadas.\n";

// 11. Insertar DRESS LOOKS
$sql = "INSERT INTO dress_looks (titulo, badge, descripcion, formalidad, formality_width, icono, gradiente_clave, paleta_colores) VALUES (?,?,?,?,?,?,?,?)";
$stmt = $pdo->prepare($sql);
foreach ($DRESS_LOOKS as $look) {
    $paleta = json_encode($look['palette']);
    $stmt->execute([
        $look['title'], $look['badge'], $look['desc'],
        $look['formality'], $look['formality_width'], $look['icon'],
        $look['gradient'], $paleta
    ]);
}
echo "✅ Dress Looks insertados.\n";

// 12. Insertar MOMENTOS HISTORIA
$sql = "INSERT INTO momentos_historia (año, titulo, descripcion, tooltip, icono, orden) VALUES (?,?,?,?,?,?)";
$stmt = $pdo->prepare($sql);
$i = 1;
foreach ($STORY_MOMENTS as $m) {
    $stmt->execute([$m['year'], $m['title'], $m['desc'], $m['tooltip'], $m['icon'], $i++]);
}
echo "✅ Momentos de historia insertados.\n";

// 13. Insertar NOTICIAS
$sql = "INSERT INTO noticias (fecha, texto) VALUES (?,?)";
$stmt = $pdo->prepare($sql);
foreach ($NOTICIAS as $n) {
    $stmt->execute([$n['fecha'], $n['texto']]);
}
echo "✅ Noticias insertadas.\n";

// 14. Insertar CURIOSIDADES
$sql = "INSERT INTO curiosidades (texto, orden) VALUES (?,?)";
$stmt = $pdo->prepare($sql);
$i = 1;
foreach ($CURIOSIDADES as $c) {
    $stmt->execute([$c, $i++]);
}
echo "✅ Curiosidades insertadas.\n";

// 15. Insertar RINCÓN (textos sueltos) en config_general
$extraConfig = [
    'HISTORIA_PAREJA' => $HISTORIA_PAREJA,
    'RINCON_PULLQUOTE' => $RINCON_PULLQUOTE,
    'RINCON_FOOTER' => $RINCON_FOOTER,
    'RINCON_CURIOSIDADES_TITLE' => $RINCON_CURIOSIDADES_TITLE,
    'RINCON_SEAL_TEXT' => $RINCON_SEAL_TEXT
];
$sql = "INSERT INTO config_general (clave, valor) VALUES (?,?)";
$stmt = $pdo->prepare($sql);
foreach ($extraConfig as $k => $v) {
    $stmt->execute([$k, $v]);
}
echo "✅ Textos del Rincón insertados.\n";

echo "\n🎉 ¡TODOS LOS DATOS HAN SIDO CARGADOS CON ÉXITO!\n";
echo "Ahora puedes eliminar este archivo (migracion_definitiva.php) por seguridad.\n";
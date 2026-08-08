<?php
// config.php - Cargador central desde BD con fallbacks y arrays estáticos
// ============================================================

require_once __DIR__ . '/db_config.php';

// 1. Conectar a MySQL
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// 2. Cargar configuración general (clave => valor)
$configArray = [];
$stmt = $pdo->query("SELECT clave, valor FROM config_general");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $configArray[$row['clave']] = $row['valor'];
}

// 3. Definir valores por defecto para TODAS las variables
$defaults = [
    // Nombres y fechas
    'NOVIA' => 'María',
    'NOVIO' => 'José',
    'ANIO' => '2026',
    'MES' => 'junio',
    'FECHA_INICIO' => '12',
    'FECHA_FIN' => '14',
    'CIUDAD' => 'Tu Ciudad',
    'PAIS' => 'Tu País',
    'WEDDING_DATE_ISO' => '2026-06-13',

    // Títulos y textos principales
    'WELCOME_TITLE' => 'Comenzar la experiencia',
    'WELCOME_QUOTE' => 'El amor se celebra en cada instante',
    'WELCOME_TEXT' => 'Queridos seres queridos, nos llena de alegría invitarles a vivir con nosotros tres días de magia, conexión y belleza. Cada momento ha sido pensado para compartir nuestra historia y crear recuerdos que atesoraremos siempre.',
    'WELCOME_SUBTITLE' => '· Bienvenidos ·',
    'WELCOME_BTN_TEXT' => 'Descubrir la experiencia',

    'THANKS_QUOTE' => '“Y todos los atardeceres nos recordarán este instante.”',
    'THANKS_MESSAGE' => 'Con todo nuestro amor,',
    'THANKS_BTN_DESCARGAR' => 'Descargar invitación (PDF)',
    'THANKS_DOWNLOAD_SUBTEXT' => 'Guarda este recuerdo para siempre',
    'THANKS_DETAIL_TEXT' => 'Fotografía editorial · Atardecer en Tu Ciudad',

    // Navegación
    'NAV_INICIO' => 'Inicio',
    'NAV_BIENVENIDA' => 'Bienvenida',
    'NAV_FECHAS' => 'Fechas',
    'NAV_RSVP' => 'RSVP',
    'NAV_PROGRAMA' => 'Programa',
    'NAV_GUIA' => 'Guía',
    'NAV_HASHTAG' => '#',

    // Badges
    'BADGE_TODAY' => '¡Hoy!',
    'BADGE_CLOSED' => '¡Cerrado!',
    'BADGE_PAST' => '¡Ya pasó!',

    // Hero
    'HERO_BTN_CALENDARIO' => 'Agregar al calendario',
    'HERO_BTN_CONFIRMAR' => 'Confirmar',
    'HERO_COUNTDOWN_DAYS' => 'Días',
    'HERO_COUNTDOWN_HOURS' => 'Horas',
    'HERO_COUNTDOWN_MINUTES' => 'Minutos',
    'HERO_COUNTDOWN_SECONDS' => 'Segundos',
    'HERO_COUNTDOWN_ARRIVED' => '¡Llegó!',

    // Fechas
    'FECHAS_TITLE' => 'Fechas <span class="gold">·</span> Lugares',
    'FECHAS_SUBTITLE' => 'Tres jornadas, tres experiencias únicas. Agrega cada evento a tu calendario.',
    'FECHAS_MAPA_TEXT' => 'Mapa interactivo disponible en la <a href="#faq">guía del invitado</a>.',
    'FECHAS_HORARIO_VIERNES' => '19:00 – 22:00',
    'FECHAS_HORARIO_SABADO' => '17:00 – 02:00',
    'FECHAS_HORARIO_DOMINGO' => '11:00 – 14:00',
    'FECHAS_DRESS_VIERNES' => 'Chic playero',
    'FECHAS_DRESS_VIERNES_TOOLTIP' => 'Vestimenta elegante pero relajada, ideal para la playa.',
    'FECHAS_DRESS_SABADO' => 'Black tie opcional',
    'FECHAS_DRESS_SABADO_TOOLTIP' => 'Traje de gala, smoking o vestido de noche largo.',
    'FECHAS_DRESS_DOMINGO' => 'Blanco total',
    'FECHAS_DRESS_DOMINGO_TOOLTIP' => 'Vestimenta completamente blanca, elegante y fresca.',
    'FECHAS_BTN_AGREGAR' => 'Agregar',

    // Dress Code
    'DRESS_TITLE' => 'Dress Code <span class="gold">·</span> Editorial',
    'DRESS_SUBTITLE' => 'Cuatro estilos para cuatro momentos. Elige el que te inspire.',
    'DRESS_BTN_VER_DETALLES' => 'Ver detalles',
    'DRESS_BTN_MOODBOARD' => 'Ver moodboard de estilo',
    'DRESS_TIPS_TITLE' => 'Consejos de estilo',

    // RSVP
    'RSVP_TITLE' => 'Confirma tu <span class="gold">lugar</span>',
    'RSVP_SUBTITLE' => 'Cada confirmación es un latido más en nuestra historia. Rellena el formulario y forma parte de nuestro día.',
    'RSVP_BOTON_ENVIAR' => 'Confirmar mi asistencia',
    'RSVP_MENSAJE_EXITO' => '¡Gracias por confirmar! Te esperamos con los brazos abiertos.',
    'RSVP_SUB_MENSAJE' => 'Recibirás un correo con el pase digital y los detalles.',
    'RSVP_ERROR_CAMPOS' => 'Por favor, completa tu nombre y correo electrónico.',
    'RSVP_BLOCK_TITLE_1' => 'Datos personales',
    'RSVP_BLOCK_TITLE_2' => 'Asistencia',
    'RSVP_BLOCK_TITLE_3' => 'Preferencias y logística',

    'RSVP_LABEL_NOMBRE' => 'Tu nombre completo',
    'RSVP_LABEL_EMAIL' => 'Correo electrónico',
    'RSVP_LABEL_TELEFONO' => 'Teléfono (opcional)',
    'RSVP_LABEL_ASISTENCIA' => 'Asistiré a:',
    'RSVP_LABEL_ACOMPANANTES' => 'Número de acompañantes (incluyéndote)',
    'RSVP_LABEL_ALERGIAS' => '¿Tienes alguna alergia o dieta especial?',
    'RSVP_LABEL_NINOS' => 'Traigo niños',
    'RSVP_LABEL_CUANTOS_NINOS' => '¿Cuántos niños?',
    'RSVP_LABEL_TRANSPORTE' => '¿Necesitas transporte desde el hotel?',
    'RSVP_LABEL_HOTEL' => 'Hotel donde te alojas',
    'RSVP_LABEL_MENSAJE' => 'Mensaje para los novios (opcional)',
    'RSVP_LABEL_CANCION' => 'Canción favorita para la orquesta (opcional)',

    'RSVP_PLACEHOLDER_NOMBRE' => 'Escribe tu nombre y apellidos',
    'RSVP_PLACEHOLDER_EMAIL' => 'ejemplo@correo.com',
    'RSVP_PLACEHOLDER_TELEFONO' => '+34 600 000 000',
    'RSVP_PLACEHOLDER_ALERGIAS' => 'Ej: sin gluten, vegetariano, etc.',
    'RSVP_PLACEHOLDER_MENSAJE' => 'Escribe aquí tu dedicatoria...',
    'RSVP_PLACEHOLDER_CANCION' => 'Título y artista',

    // Regalos
    'GIFTS_TITLE' => 'Mesa de Regalos <span class="gold">·</span> Wish List',
    'GIFTS_SUBTITLE' => 'Experiencias y objetos que atesoramos. Contribuye a nuestra historia.',
    'GIFTS_COUNTER_LABEL' => 'regalos ya reservados',
    'GIFTS_THANKS_TEXT' => '“La generosidad es la semilla del amor. Cada regalo, grande o pequeño, florece en nuestro corazón.”',
    'GIFTS_THANKS_SIGNATURE' => '— María & José',
    'GIFTS_BTN_PRINCIPAL' => 'Explorar wish list completa',

    // Historia
    'STORY_TITLE' => 'Nuestra <span class="gold">Historia</span>',
    'STORY_SUBTITLE' => 'Un viaje de amor en imágenes y sonidos.',
    'STORY_BTN_GALERIA' => 'Ver galería de momentos',
    'STORY_QUOTE_TEXT' => 'El amor no se encuentra, se construye día a día.',
    'STORY_QUOTE_AUTHOR' => '— María & José',
    'STORY_VIDEO_LABEL' => 'Ver tráiler cinematográfico (60s)',
    'STORY_VIDEO_DURATION' => '🎬 Edición tipo tráiler · Voz en off',

    // Rincón
    'RINCON_TITLE' => 'Rincón de los <span class="gold">Novios</span>',
    'RINCON_SUBTITLE' => 'Un pedacito de nuestra historia y pequeñas cosas que nos hacen únicos.',
    'RINCON_PULLQUOTE' => 'El amor verdadero no se encuentra, se construye día a día con pequeños gestos.',
    'RINCON_FOOTER' => 'Y así, entre risas y sueños, seguimos escribiendo nuestra historia.',
    'RINCON_CURIOSIDADES_TITLE' => 'Curiosidades que nos definen',
    'RINCON_SEAL_TEXT' => '❤️ Hecho con amor',
    'HISTORIA_PAREJA' => 'María y José se conocieron en el verano de 2018 en una terraza de la costa. Desde el primer café, supieron que su historia sería especial. Han viajado juntos, han compartido sueños y han construido un amor que hoy celebran rodeados de los suyos.',

    // Programa
    'PROGRAM_TITLE' => 'Programa <span class="gold">·</span> Itinerario',
    'PROGRAM_SUBTITLE' => 'Descarga el programa completo o navega por las jornadas.',
    'PROGRAM_BTN_DESCARGAR' => 'Descargar programa',
    'PROGRAM_MENU_TITLE' => 'Menú de la Recepción',

    // Música
    'MUSIC_TITLE' => 'Música <span class="gold">·</span> Playlist',
    'MUSIC_SUBTITLE' => 'Vota por tu canción favorita. Las más votadas sonarán en la boda.',
    'MUSIC_COUNTER_LABEL' => 'votos totales',
    'MUSIC_VOTE_TITLE' => 'Vota por tu canción favorita',
    'MUSIC_VOTE_SUBTITLE' => 'Elige la canción que más te guste para la boda. ¡Las más votadas sonarán en el evento!',
    'MUSIC_VOTE_SUCCESS' => '¡Gracias por tu voto! ❤️',
    'MUSIC_YOUTUBE_URL' => 'https://www.youtube.com/embed/videoseries?list=PL1BeOjunyr6jvm0iUBAZq1qFerCMvvwiD',

    // Alojamiento
    'LODGING_TITLE' => 'Alojamiento <span class="gold">·</span> Concierge',
    'LODGING_SUBTITLE' => 'Hospedaje de lujo y transfers privados para tu comodidad.',
    'LODGING_BTN_VER_OPCIONES' => 'Ver opciones',
    'LODGING_BTN_SOLICITAR' => 'Solicitar servicio',
    'LODGING_BTN_CONTACTAR' => 'Contactar',
    'LODGING_MAPA_LABEL' => 'Mapa interactivo',
    'LODGING_MAPA_DESC' => 'Ubicación de los hoteles y lugares del evento',
    'LODGING_MAPA_HINT' => 'Haz clic para explorar',

    // FAQ
    'FAQ_TITLE' => 'Guía del <span class="gold">Invitado</span>',
    'FAQ_SUBTITLE' => 'Todo lo que necesitas saber para disfrutar al máximo.',
    'FAQ_SEARCH_PLACEHOLDER' => 'Buscar en la guía...',
    'FAQ_SEARCH_HINT' => 'Escribe para filtrar preguntas',
    'FAQ_NO_RESULTS_TITLE' => 'No encontramos preguntas que coincidan con tu búsqueda.',
    'FAQ_NO_RESULTS_HINT' => 'Prueba con otras palabras clave.',
    'FAQ_BTN_DESCARGAR' => 'Descargar guía completa (PDF)',
    'FAQ_NOTICIAS_BADGE' => 'Novedades',
    'FAQ_NOTICIAS_TITLE' => 'Últimas actualizaciones',
    'FAQ_NOTICIAS_EMPTY' => 'No hay actualizaciones por ahora. Vuelve pronto.',

    // Firmas
    'FIRMAS_TITLE' => 'Libro de <span class="gold">Firmas</span> Digital',
    'FIRMAS_SUBTITLE' => 'Déjanos un mensaje. Tus palabras formarán parte de nuestro recuerdo.',
    'FIRMAS_LABEL_NOMBRE' => 'Tu nombre',
    'FIRMAS_LABEL_MENSAJE' => 'Mensaje',
    'FIRMAS_PLACEHOLDER_NOMBRE' => 'Escribe tu nombre',
    'FIRMAS_PLACEHOLDER_MENSAJE' => 'Escribe tu dedicatoria...',
    'FIRMAS_BTN_ENVIAR' => 'Enviar firma',
    'FIRMAS_LIST_TITLE' => 'Mensajes de nuestros invitados',
    'FIRMAS_EMPTY' => 'No hay mensajes aún. Sé el primero en firmar.',
    'FIRMAS_TOAST_SUCCESS' => '¡Firma enviada! Gracias por tu mensaje.',
    'FIRMAS_TOAST_ERROR' => 'Por favor, completa tu nombre y mensaje.',

    // Hashtag
    'HASHTAG_TITLE' => '# <span class="gold">Comparte la magia</span>',
    'HASHTAG_SUBTITLE' => 'Usa nuestro hashtag y prueba el filtro AR personalizado. Tus fotos formarán parte de la galería en vivo.',
    'HASHTAG_BTN_COPIAR' => 'Copiar',
    'HASHTAG_COPY_FEEDBACK' => '¡Copiado!',
    'HASHTAG_GALLERY_HINT' => 'Las fotos con <strong>#' . ($configArray['HASHTAG'] ?? 'bodacristina') . '</strong> aparecerán aquí',
    'HASHTAG_SHARE_TITLE' => 'Comparte esta invitación con quien quieras',

    // Colores
    'COLOR_BG_PRIMARY' => '#0a0a0a',
    'COLOR_BG_ALT' => '#000000',
    'COLOR_BG_CARD' => '#1a1a1a',
    'COLOR_BG_NAV' => 'rgba(10, 10, 10, 0.85)',
    'COLOR_BG_NAV_LIGHT' => 'rgba(10, 10, 10, 0.65)',
    'COLOR_TEXT_PRIMARY' => '#f0ece6',
    'COLOR_TEXT_SECONDARY' => '#d0c8c0',
    'COLOR_TEXT_NAV' => '#dad2ca',
    'COLOR_TEXT_MUTED' => '#b5ada6',
    'COLOR_TEXT_LOW' => '#8a8580',
    'COLOR_TEXT_PLACEHOLDER' => '#5a554f',
    'COLOR_GOLD' => '#d4af37',
    'COLOR_GOLD_SHINE' => '#e8c84a',
    'COLOR_GOLD_DARK' => '#b8962e',
    'COLOR_GOLD_GLOW' => 'rgba(212, 175, 55, 0.15)',
    'COLOR_SUCCESS' => '#27ae60',
    'COLOR_ERROR' => '#e74c3c',
    'COLOR_LIMITED' => '#c0392b',
    'COLOR_BOUTIQUE' => '#8e44ad',
    'COLOR_APARTMENT' => '#2980b9',
    'COLOR_WARNING' => '#f39c12',
    'COLOR_CLOSED' => '#ff4444',
    'COLOR_BORDER_SUBTLE' => 'rgba(212, 175, 55, 0.06)',
    'COLOR_BORDER_MEDIUM' => 'rgba(212, 175, 55, 0.15)',
    'COLOR_BORDER_STRONG' => 'rgba(212, 175, 55, 0.3)',
    'COLOR_SHADOW_LIGHT' => 'rgba(0, 0, 0, 0.1)',
    'COLOR_SHADOW_MEDIUM' => 'rgba(0, 0, 0, 0.2)',
    'COLOR_SHADOW_DARK' => 'rgba(0, 0, 0, 0.75)',
    'FLOWER_OPACITY_OUTER' => '0.06',
    'FLOWER_OPACITY_MID' => '0.08',
    'FLOWER_OPACITY_INNER' => '0.12',

    // Fuentes
    'FONT_PRIMARY' => 'Playfair Display',
    'FONT_SECONDARY' => 'Montserrat',
    'FONT_PRIMARY_WEIGHTS' => 'ital,wght@0,400;0,600;0,700;1,400',
    'FONT_SECONDARY_WEIGHTS' => 'wght@300;400;500;600',
    'FONT_PRIMARY_FALLBACK' => 'serif',
    'FONT_SECONDARY_FALLBACK' => 'sans-serif',
    'FONT_SIZE_H1' => '5.5rem',
    'FONT_SIZE_H2' => '3.2rem',
    'FONT_SIZE_H3' => '1.8rem',
    'FONT_SIZE_H4' => '1.3rem',
    'FONT_SIZE_BODY' => '1rem',
    'FONT_SIZE_SMALL' => '0.85rem',
    'FONT_SIZE_XSMALL' => '0.7rem',
    'FONT_SIZE_NAV' => '0.75rem',
    'FONT_SIZE_BTN' => '0.75rem',
    'FONT_SIZE_HERO_SUB' => '1rem',
    'FONT_SIZE_QUOTE' => '2.2rem',
    'FONT_SIZE_COUNTDOWN' => '3.2rem',

    // Bordes
    'BORDER_RADIUS_CARD' => '20px',
    'BORDER_RADIUS_BTN' => '50px',
    'BORDER_RADIUS_MODAL' => '20px',
    'BORDER_RADIUS_INPUT' => '12px',
    'BORDER_RADIUS_BADGE' => '50px',
    'BORDER_RADIUS_TAG' => '50px',
    'BORDER_RADIUS_IMAGE' => '12px',

    // Rutas
    'URL_VIDEO_HERO' => 'assets/video/hero.webm',
    'URL_PDF_INVITACION' => 'assets/pdf/invitacion.pdf',
    'URL_OG_IMAGE' => 'assets/img/social-poster.jpg',

    // Redes sociales
    'SOCIAL_INSTAGRAM' => 'https://instagram.com/tu-perfil',
    'SOCIAL_FACEBOOK' => 'https://facebook.com/tu-perfil',
    'SOCIAL_PINTEREST' => 'https://pinterest.com/tu-perfil',
    'SOCIAL_YOUTUBE' => 'https://youtube.com/tu-perfil',
    'TEXTO_COMPARTIR' => '¡Nos casamos! Te invitamos a compartir nuestra alegría. Descubre todos los detalles en:',
    'TELEFONO_CONCIERGE' => '+34 600 123 456',
    'EMAIL_CONCIERGE' => 'concierge@boda-mariajose.com',
];

// Mezclar: lo que esté en BD sobreescribe los defaults
foreach ($defaults as $clave => $valor) {
    if (array_key_exists($clave, $configArray)) {
        $$clave = $configArray[$clave];
    } else {
        $$clave = $valor;
    }
}

// --- HASHTAG (necesario para el hint de galería) ---
$HASHTAG = $HASHTAG ?? 'bodacristina';

// ============================================================
// SECCIONES ACTIVAS (desde la base de datos)
// ============================================================
$SECCIONES_ACTIVAS = [];

try {
    $stmt = $pdo->query("SELECT clave FROM secciones WHERE activa = 1 ORDER BY orden ASC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $SECCIONES_ACTIVAS[] = $row['clave'];
    }
} catch (PDOException $e) {
    // Si falla, usar todas las secciones como fallback
    $SECCIONES_ACTIVAS = ['hero', 'bienvenida', 'fechas', 'rsvp', 'dresscode', 'regalos', 'historia', 'rincon', 'programa', 'musica', 'alojamiento', 'faq', 'firmas', 'hashtag', 'thanks'];
}

// ============================================================
// RECONSTRUCCIÓN DE ARRAYS DESDE BD (con fallbacks)
// ============================================================

// --- HOTELES ---
$HOTEL_DATA = [];
$stmt = $pdo->query("SELECT * FROM hoteles ORDER BY orden ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $HOTEL_DATA[] = [
        'id' => (int)$row['id'],
        'name' => $row['nombre'],
        'badge' => $row['badge'],
        'badge_class' => $row['badge_class'],
        'icon' => $row['icon'],
        'gradient' => $row['gradiente_clave'],
        'availability' => $row['disponibilidad'],
        'location' => $row['ubicacion'],
        'desc' => $row['descripcion'],
        'price' => $row['precio'],
        'rating' => $row['puntuacion'],
        'galeria' => $row['galeria'],
        'portada' => (int)$row['portada'],
        'descripcion_larga' => $row['descripcion_larga'],
        'direccion' => $row['direccion'],
        'coordenadas' => $row['coordenadas'],
        'servicios' => $row['servicios'],
        'telefono' => $row['telefono'],
        'email' => $row['email']
    ];
}
if (empty($HOTEL_DATA)) {
    $HOTEL_DATA = [
        // ... fallback (opcional)
    ];
}

// --- REGALOS (con todos los campos extendidos) ---
$GIFTS_DATA = [];
$stmt = $pdo->query("SELECT * FROM regalos ORDER BY orden ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $GIFTS_DATA[] = [
        'id' => (int)$row['id'],
        'title' => $row['titulo'],
        'category' => $row['categoria'],
        'price' => $row['precio'],
        'desc' => $row['descripcion'],
        'badge' => $row['badge'],
        'badge_class' => $row['badge_class'],
        'icon' => $row['icon'],
        'gradient' => $row['gradiente_clave'],
        'reserved_label' => $row['reserved_label'],
        // CAMPOS EXTENDIDOS
        'imagen' => $row['imagen'],
        'descripcion_larga' => $row['descripcion_larga'],
        'direccion' => $row['direccion'],
        'coordenadas' => $row['coordenadas'],
        'servicios' => $row['servicios'],
        'telefono' => $row['telefono'],
        'email' => $row['email']
    ];
}
if (empty($GIFTS_DATA)) {
    $GIFTS_DATA = [
        // ... fallback (opcional)
    ];
}

// --- FAQ ---
$FAQ_ITEMS = [];
$stmt = $pdo->query("SELECT * FROM faq_items ORDER BY orden ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $FAQ_ITEMS[] = [
        'q' => $row['pregunta'],
        'a' => $row['respuesta'],
        'tags' => $row['tags'],
        'category' => $row['categoria']
    ];
}
if (empty($FAQ_ITEMS)) {
    $FAQ_ITEMS = [
        ['q' => '¿Cómo llego al evento?', 'a' => 'Disponemos de transfers privados desde el hotel.', 'tags' => 'llegada transporte', 'category' => 'llegada'],
        ['q' => '¿Qué clima esperar?', 'a' => 'Junio es cálido, con noches frescas.', 'tags' => 'clima vestimenta', 'category' => 'clima'],
    ];
}

// --- MENÚ ---
$MENU = [];
$stmt = $pdo->query("SELECT * FROM menu_categorias ORDER BY orden ASC");
while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $platos = [];
    $stmt2 = $pdo->prepare("SELECT nombre FROM menu_platos WHERE categoria_id = ? ORDER BY orden ASC");
    $stmt2->execute([$cat['id']]);
    while ($plato = $stmt2->fetch(PDO::FETCH_ASSOC)) {
        $platos[] = $plato['nombre'];
    }
    $MENU[$cat['nombre']] = $platos;
}
if (empty($MENU)) {
    $MENU = [
        'Entrantes' => ['Carpaccio de salmón con aguacate', 'Tartar de atún rojo con wasabi'],
        'Plato principal' => ['Solomillo de ternera con reducción de vino tinto', 'Lubina al horno con verduras asadas'],
        'Postres' => ['Tarta de chocolate con frambuesas', 'Mousse de limón con merengue'],
        'Bebidas' => ['Barra libre de vinos y champán', 'Cóctel de bienvenida (sin alcohol)']
    ];
}

// --- PROGRAMA ---
$PROGRAM_DAYS = [];
$stmt = $pdo->query("SELECT * FROM programa_dias");
while ($dia = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $schedule = [];
    $stmt2 = $pdo->prepare("SELECT * FROM programa_horarios WHERE dia_id = ? ORDER BY orden ASC");
    $stmt2->execute([$dia['id']]);
    while ($h = $stmt2->fetch(PDO::FETCH_ASSOC)) {
        $schedule[] = [
            'time' => $h['hora'],
            'event' => $h['evento'],
            'location' => $h['ubicacion'],
            'dot_color' => $h['dot_color'],
            'highlight' => (bool)$h['destacado']
        ];
    }
    $PROGRAM_DAYS[] = [
        'id' => $dia['clave_dia'],
        'name' => $dia['nombre'],
        'date' => $dia['fecha'],
        'badge' => $dia['badge'],
        'badge_class' => $dia['badge_class'],
        'theme' => $dia['tema'],
        'schedule' => $schedule,
        'dresscode' => $dia['dresscode']
    ];
}
if (empty($PROGRAM_DAYS)) {
    $PROGRAM_DAYS = [
        ['id' => 'dia1', 'name' => 'Viernes', 'date' => '12 de junio', 'badge' => 'Bienvenida', 'badge_class' => '', 'theme' => 'Cóctel de bienvenida', 'schedule' => [], 'dresscode' => 'Chic playero'],
        ['id' => 'dia2', 'name' => 'Sábado', 'date' => '13 de junio', 'badge' => 'Principal', 'badge_class' => 'highlight', 'theme' => 'Ceremonia y Recepción', 'schedule' => [], 'dresscode' => 'Black tie opcional'],
        ['id' => 'dia3', 'name' => 'Domingo', 'date' => '14 de junio', 'badge' => 'Despedida', 'badge_class' => '', 'theme' => 'Brunch de Despedida', 'schedule' => [], 'dresscode' => 'Blanco total']
    ];
}

// --- CANCIONES ---
$MUSIC_SONGS = [];
$stmt = $pdo->query("SELECT * FROM canciones ORDER BY id ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $MUSIC_SONGS[] = [
        'id' => (int)$row['id'],
        'title' => $row['titulo'],
        'artist' => $row['artista'],
        'votes' => (int)$row['votos']
    ];
}
if (empty($MUSIC_SONGS)) {
    $MUSIC_SONGS = [
        ['id' => 1, 'title' => 'Perfect', 'artist' => 'Ed Sheeran', 'votes' => 12],
        ['id' => 2, 'title' => 'Fly Me To The Moon', 'artist' => 'Frank Sinatra', 'votes' => 9],
    ];
}

// --- DRESS LOOKS ---
$DRESS_LOOKS = [];
$stmt = $pdo->query("SELECT * FROM dress_looks");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $paleta = json_decode($row['paleta_colores'], true);
    if (!is_array($paleta)) $paleta = ['#ffffff', '#cccccc'];
    $DRESS_LOOKS[] = [
        'id' => (int)$row['id'],
        'title' => $row['titulo'],
        'badge' => $row['badge'],
        'desc' => $row['descripcion'],
        'formality' => $row['formalidad'],
        'formality_width' => $row['formality_width'],
        'icon' => $row['icono'],
        'gradient' => $row['gradiente_clave'],
        'palette' => $paleta
    ];
}
if (empty($DRESS_LOOKS)) {
    $DRESS_LOOKS = [
        ['id' => 1, 'title' => 'Chic Playero', 'badge' => 'Recomendado', 'desc' => 'Elegancia relajada para la bienvenida junto al mar.', 'formality' => 'Informal elegante', 'formality_width' => '40', 'icon' => 'fa-umbrella-beach', 'gradient' => 'card_1', 'palette' => ['#f5e6d0', '#c4b5a0', '#8a7a6a', '#d4af37']],
        ['id' => 2, 'title' => 'Black Tie Opcional', 'badge' => 'Ceremonia', 'desc' => 'La elegancia clásica para la noche más especial.', 'formality' => 'Formal', 'formality_width' => '85', 'icon' => 'fa-tuxedo', 'gradient' => 'card_2', 'palette' => ['#1a1a1a', '#333333', '#d4af37', '#f0ece6']],
    ];
}

// --- MOMENTOS HISTORIA ---
$STORY_MOMENTS = [];
$stmt = $pdo->query("SELECT * FROM momentos_historia ORDER BY orden ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $STORY_MOMENTS[] = [
        'year' => $row['año'],
        'title' => $row['titulo'],
        'desc' => $row['descripcion'],
        'tooltip' => $row['tooltip'],
        'icon' => $row['icono']
    ];
}
if (empty($STORY_MOMENTS)) {
    $STORY_MOMENTS = [
        ['year' => '2018', 'title' => 'El primer encuentro', 'desc' => 'Un café en [ciudad] que cambió nuestras vidas para siempre.', 'tooltip' => '📍 Café Central · 15:00', 'icon' => 'fa-handshake'],
        ['year' => '2020', 'title' => 'El primer "te quiero"', 'desc' => 'Bajo las estrellas, en un viaje que nos unió aún más.', 'tooltip' => '📍 Playa del Amor · 22:00', 'icon' => 'fa-heart'],
    ];
}

// --- NOTICIAS ---
$NOTICIAS = [];
$stmt = $pdo->query("SELECT * FROM noticias ORDER BY fecha DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $NOTICIAS[] = [
        'fecha' => $row['fecha'],
        'texto' => $row['texto']
    ];
}
if (empty($NOTICIAS)) {
    $NOTICIAS = [
        ['fecha' => '2026-05-15', 'texto' => '¡Ya tenemos el menú definitivo! Pronto lo publicaremos en esta sección.'],
        ['fecha' => '2026-05-01', 'texto' => 'Recordad que la fecha límite para confirmar asistencia es el 30 de mayo.'],
    ];
}

// --- CURIOSIDADES ---
$CURIOSIDADES = [];
$stmt = $pdo->query("SELECT texto FROM curiosidades ORDER BY orden ASC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $CURIOSIDADES[] = $row['texto'];
}
if (empty($CURIOSIDADES)) {
    $CURIOSIDADES = [
        'María es la que cocina mejor (y José lo confirma)',
        'José es el que madruga más (María prefiere las noches)',
        'Su primer viaje juntos fue a París',
    ];
}

// ============================================================
// ARRAYS ESTÁTICOS (no están en BD, se definen aquí)
// ============================================================

$DRESS_TIPS = [
    ['icon' => 'fa-sun', 'text' => 'Protección solar'],
    ['icon' => 'fa-umbrella', 'text' => 'Paraguas elegante'],
    ['icon' => 'fa-shoe-prints', 'text' => 'Calzado cómodo'],
    ['icon' => 'fa-ring', 'text' => 'Accesorios dorados']
];

$GIFTS_TABS = [
    ['category' => 'all', 'label' => 'Todos'],
    ['category' => 'experiencias', 'label' => 'Experiencias'],
    ['category' => 'objetos', 'label' => 'Objetos'],
    ['category' => 'contribuciones', 'label' => 'Contribuciones']
];

$LODGING_SERVICES = [
    [
        'icon' => 'fa-shuttle-van',
        'title' => 'Transfers privados',
        'desc' => 'Recogida en el aeropuerto y traslados a cada evento incluidos.',
        'contact_icon' => 'fa-phone-alt',
        'contact_text' => 'Contacto de conserjería: ' . ($TELEFONO_CONCIERGE ?? '+34 600 123 456'),
        'btn_class' => 'transfer',
        'btn_text' => 'Solicitar servicio'
    ],
    [
        'icon' => 'fa-concierge-bell',
        'title' => 'Concierge 24/7',
        'desc' => 'Asistencia personalizada para todas tus necesidades durante la estancia.',
        'contact_icon' => 'fa-envelope',
        'contact_text' => $EMAIL_CONCIERGE ?? 'concierge@boda-mariajose.com',
        'btn_class' => 'concierge',
        'btn_text' => 'Contactar'
    ]
];

$FAQ_TAGS = [
    ['tag' => 'all', 'label' => 'Todos'],
    ['tag' => 'llegada', 'label' => 'Llegada'],
    ['tag' => 'clima', 'label' => 'Clima'],
    ['tag' => 'protocolo', 'label' => 'Protocolo'],
    ['tag' => 'familia', 'label' => 'Familia'],
    ['tag' => 'regalos', 'label' => 'Regalos']
];

$HASHTAG_STEPS = [
    ['number' => '01', 'icon' => 'fa-camera', 'text' => 'Toma una foto', 'desc' => 'Captura tu momento favorito'],
    ['number' => '02', 'icon' => 'fa-magic', 'text' => 'Aplica el filtro AR', 'desc' => 'Marco dorado interactivo'],
    ['number' => '03', 'icon' => 'fa-share-alt', 'text' => 'Comparte con #', 'desc' => 'Forma parte de la galería']
];

$HASHTAG_BUTTONS = [
    ['id' => 'arFilterBtn', 'icon' => 'fa-camera', 'text' => 'Filtro AR', 'sub' => '· Marco personalizado', 'class' => 'btn-ar'],
    ['id' => 'galleryBtn', 'icon' => 'fa-images', 'text' => 'Galería en vivo', 'sub' => '· Ver todas las fotos', 'class' => 'btn-gallery']
];

$RSVP_OPCIONES_ALERGIAS = ['Ninguna', 'Sin gluten', 'Sin lactosa', 'Vegetariano', 'Vegano', 'Alergia a frutos secos', 'Otra (especificar)'];
$RSVP_OPCIONES_TRANSPORTE = ['Sí', 'No'];
$HOTELES_RSVP = array_column($HOTEL_DATA, 'name');
$HOTELES_RSVP[] = 'Otro hotel (especificar en comentarios)';
$RSVP_OPCIONES_HOTEL = $HOTELES_RSVP;

// --- DIAS (fijos) ---
$DIAS = [
    'viernes' => ['numero' => 12, 'nombre' => 'Viernes', 'evento' => 'Cóctel de bienvenida'],
    'sabado'  => ['numero' => 13, 'nombre' => 'Sábado', 'evento' => 'Ceremonia y Recepción'],
    'domingo' => ['numero' => 14, 'nombre' => 'Domingo', 'evento' => 'Brunch de Despedida'],
];

// --- LOCACIONES (fijas) ---
$LOCACION_1 = 'Terraza del Resort';
$LOCACION_2 = 'Jardín del Resort';
$LOCACION_3 = 'Salón de Fiestas';
$DIRECCION_1 = $LOCACION_1 . ', ' . ($CIUDAD ?? 'Tu Ciudad') . ', ' . ($PAIS ?? 'Tu País');
$DIRECCION_2 = $LOCACION_2 . ', ' . ($CIUDAD ?? 'Tu Ciudad') . ', ' . ($PAIS ?? 'Tu País');
$DIRECCION_3 = $LOCACION_3 . ', ' . ($CIUDAD ?? 'Tu Ciudad') . ', ' . ($PAIS ?? 'Tu País');

// --- GRADIENTES (estáticos) ---
$GRADIENTES = [
    'card_1' => ['#1a2a3a', '#2a4a5a'],
    'card_2' => ['#2a1a2a', '#4a2a3a'],
    'card_3' => ['#1a2a2a', '#2a4a4a'],
    'card_4' => ['#2a1a1a', '#3a2a2a'],
    'card_5' => ['#1a2a4a', '#2a4a6a'],
    'card_6' => ['#2a1a2a', '#4a2a3a'],
    'card_7' => ['#2a2a1a', '#4a4a2a'],
    'card_8' => ['#3a1a2a', '#5a2a3a'],
    'card_9' => ['#1a1a3a', '#2a2a5a'],
];

// --- OTROS VALORES FIJOS ---
$HERO_TEXT_SUB = 'rgba(255, 255, 255, 0.6)';
$HERO_AMPERSAND = '#d4af37';
$HERO_BTN_BORDER = 'rgba(212, 175, 55, 0.4)';
$FOOTER_SOCIAL_ICON = '#5a554f';
$FOOTER_SOCIAL_HOVER = '#d4af37';
$FOOTER_TEXT_COPY = '#cbc4bc';
$FOOTER_TEXT_CREDITS = '#6a6560';
$FOOTER_YEAR = '#8a8580';
$FONT_PRIMARY_FALLBACK = 'serif';
$FONT_SECONDARY_FALLBACK = 'sans-serif';

$NOMBRES_COMPLETOS = ($NOVIA ?? '') . ' & ' . ($NOVIO ?? '');
$FECHAS_RANGO = ($FECHA_INICIO ?? '') . ' · ' . ($FECHA_FIN ?? '') . ' de ' . ($MES ?? '');

// --- GOOGLE FONTS ---
$FONT_PRIMARY_CLEAN = str_replace(' ', '+', $FONT_PRIMARY ?? 'Playfair+Display');
$FONT_SECONDARY_CLEAN = str_replace(' ', '+', $FONT_SECONDARY ?? 'Montserrat');
$GOOGLE_FONTS_URL = "https://fonts.googleapis.com/css2?family={$FONT_PRIMARY_CLEAN}:{$FONT_PRIMARY_WEIGHTS}&family={$FONT_SECONDARY_CLEAN}:{$FONT_SECONDARY_WEIGHTS}&display=swap";

// ============================================================
// DEFINIR CONSTANTES
// ============================================================
$definir = [
    'COLOR_BG_PRIMARY', 'COLOR_BG_ALT', 'COLOR_BG_CARD', 'COLOR_BG_NAV', 'COLOR_BG_NAV_LIGHT',
    'COLOR_TEXT_PRIMARY', 'COLOR_TEXT_SECONDARY', 'COLOR_TEXT_NAV', 'COLOR_TEXT_MUTED', 'COLOR_TEXT_LOW', 'COLOR_TEXT_PLACEHOLDER',
    'COLOR_GOLD', 'COLOR_GOLD_SHINE', 'COLOR_GOLD_DARK', 'COLOR_GOLD_GLOW',
    'COLOR_SUCCESS', 'COLOR_ERROR', 'COLOR_LIMITED', 'COLOR_BOUTIQUE', 'COLOR_APARTMENT', 'COLOR_WARNING', 'COLOR_CLOSED',
    'COLOR_BORDER_SUBTLE', 'COLOR_BORDER_MEDIUM', 'COLOR_BORDER_STRONG', 'COLOR_SHADOW_LIGHT', 'COLOR_SHADOW_MEDIUM', 'COLOR_SHADOW_DARK',
    'FLOWER_OPACITY_OUTER', 'FLOWER_OPACITY_MID', 'FLOWER_OPACITY_INNER',
    'HERO_TEXT_SUB', 'HERO_AMPERSAND', 'HERO_BTN_BORDER',
    'FOOTER_SOCIAL_ICON', 'FOOTER_SOCIAL_HOVER', 'FOOTER_TEXT_COPY', 'FOOTER_TEXT_CREDITS', 'FOOTER_YEAR',
    'FONT_PRIMARY', 'FONT_SECONDARY', 'FONT_PRIMARY_FALLBACK', 'FONT_SECONDARY_FALLBACK',
    'FONT_PRIMARY_WEIGHTS', 'FONT_SECONDARY_WEIGHTS',
    'FONT_SIZE_H1', 'FONT_SIZE_H2', 'FONT_SIZE_H3', 'FONT_SIZE_H4', 'FONT_SIZE_BODY', 'FONT_SIZE_SMALL', 'FONT_SIZE_XSMALL',
    'FONT_SIZE_NAV', 'FONT_SIZE_BTN', 'FONT_SIZE_HERO_SUB', 'FONT_SIZE_QUOTE', 'FONT_SIZE_COUNTDOWN',
    'BORDER_RADIUS_CARD', 'BORDER_RADIUS_BTN', 'BORDER_RADIUS_MODAL', 'BORDER_RADIUS_INPUT', 'BORDER_RADIUS_BADGE', 'BORDER_RADIUS_TAG', 'BORDER_RADIUS_IMAGE',
    'URL_VIDEO_HERO', 'URL_PDF_INVITACION', 'URL_OG_IMAGE',
    'SOCIAL_INSTAGRAM', 'SOCIAL_FACEBOOK', 'SOCIAL_PINTEREST', 'SOCIAL_YOUTUBE',
    'GOOGLE_FONTS_URL'
];
foreach ($definir as $const) {
    if (isset($$const)) {
        define($const, $$const);
    } else {
        define($const, null);
    }
}

// Constantes adicionales (calculadas)
define('NOMBRES_COMPLETOS', $NOMBRES_COMPLETOS);
define('FECHAS_RANGO', $FECHAS_RANGO);

// Fin de config.php
?>
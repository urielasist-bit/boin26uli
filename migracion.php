<?php
// migracion.php - Script de una sola ejecución
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";

// 1. Incluir el config actual para tener acceso a todas las variables
if (!file_exists('config.php')) {
    die("❌ No se encuentra config.php. Asegúrate de que el archivo original esté presente.\n");
}
include 'config.php';

// 2. Conectar a la BD
require_once 'db_config.php';
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexión a BD exitosa.\n";
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage() . "\n");
}

// 3. Verificar si ya hay datos para evitar duplicados
$stmt = $pdo->query("SELECT COUNT(*) FROM config_general");
$count = $stmt->fetchColumn();
if ($count > 0) {
    die("⚠️ La tabla 'config_general' ya tiene datos. La migración ya se ejecutó. Deteniendo ejecución.\n");
}

echo "🚀 Iniciando migración de datos...\n\n";

// -------------------------------------------------------
// 3.1. Insertar secciones
// -------------------------------------------------------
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
foreach ($secciones as $s) {
    $stmt->execute($s);
}
echo "✅ Secciones insertadas.\n";

// -------------------------------------------------------
// 3.2. Insertar configuración general (textos y colores)
// -------------------------------------------------------
$configData = [
    // Nombres y fechas
    'NOVIA' => $NOVIA,
    'NOVIO' => $NOVIO,
    'ANIO' => $ANIO,
    'MES' => $MES,
    'FECHA_INICIO' => $FECHA_INICIO,
    'FECHA_FIN' => $FECHA_FIN,
    'CIUDAD' => $CIUDAD,
    'PAIS' => $PAIS,
    'WEDDING_DATE_ISO' => $WEDDING_DATE_ISO,
    
    // Títulos y textos principales
    'WELCOME_TITLE' => $WELCOME_TITLE,
    'WELCOME_QUOTE' => $WELCOME_QUOTE,
    'WELCOME_TEXT' => $WELCOME_TEXT,
    'WELCOME_SUBTITLE' => $WELCOME_SUBTITLE,
    'WELCOME_BTN_TEXT' => $WELCOME_BTN_TEXT,
    
    'THANKS_QUOTE' => $THANKS_QUOTE,
    'THANKS_MESSAGE' => $THANKS_MESSAGE,
    'THANKS_BTN_DESCARGAR' => $THANKS_BTN_DESCARGAR,
    'THANKS_DOWNLOAD_SUBTEXT' => $THANKS_DOWNLOAD_SUBTEXT,
    'THANKS_DETAIL_TEXT' => $THANKS_DETAIL_TEXT,
    
    // RSVP
    'RSVP_TITLE' => $RSVP_TITLE,
    'RSVP_SUBTITLE' => $RSVP_SUBTITLE,
    'RSVP_BOTON_ENVIAR' => $RSVP_BOTON_ENVIAR,
    'RSVP_MENSAJE_EXITO' => $RSVP_MENSAJE_EXITO,
    'RSVP_SUB_MENSAJE' => $RSVP_SUB_MENSAJE,
    'RSVP_ERROR_CAMPOS' => $RSVP_ERROR_CAMPOS,
    'RSVP_BLOCK_TITLE_1' => $RSVP_BLOCK_TITLE_1,
    'RSVP_BLOCK_TITLE_2' => $RSVP_BLOCK_TITLE_2,
    'RSVP_BLOCK_TITLE_3' => $RSVP_BLOCK_TITLE_3,
    
    // Labels RSVP
    'RSVP_LABEL_NOMBRE' => $RSVP_LABEL_NOMBRE,
    'RSVP_LABEL_EMAIL' => $RSVP_LABEL_EMAIL,
    'RSVP_LABEL_TELEFONO' => $RSVP_LABEL_TELEFONO,
    'RSVP_LABEL_ASISTENCIA' => $RSVP_LABEL_ASISTENCIA,
    'RSVP_LABEL_ACOMPANANTES' => $RSVP_LABEL_ACOMPANANTES,
    'RSVP_LABEL_ALERGIAS' => $RSVP_LABEL_ALERGIAS,
    'RSVP_LABEL_NINOS' => $RSVP_LABEL_NINOS,
    'RSVP_LABEL_CUANTOS_NINOS' => $RSVP_LABEL_CUANTOS_NINOS,
    'RSVP_LABEL_TRANSPORTE' => $RSVP_LABEL_TRANSPORTE,
    'RSVP_LABEL_HOTEL' => $RSVP_LABEL_HOTEL,
    'RSVP_LABEL_MENSAJE' => $RSVP_LABEL_MENSAJE,
    'RSVP_LABEL_CANCION' => $RSVP_LABEL_CANCION,
    
    'RSVP_PLACEHOLDER_NOMBRE' => $RSVP_PLACEHOLDER_NOMBRE,
    'RSVP_PLACEHOLDER_EMAIL' => $RSVP_PLACEHOLDER_EMAIL,
    'RSVP_PLACEHOLDER_TELEFONO' => $RSVP_PLACEHOLDER_TELEFONO,
    'RSVP_PLACEHOLDER_ALERGIAS' => $RSVP_PLACEHOLDER_ALERGIAS,
    'RSVP_PLACEHOLDER_MENSAJE' => $RSVP_PLACEHOLDER_MENSAJE,
    'RSVP_PLACEHOLDER_CANCION' => $RSVP_PLACEHOLDER_CANCION,
    
    // Navegación
    'NAV_INICIO' => $NAV_INICIO,
    'NAV_BIENVENIDA' => $NAV_BIENVENIDA,
    'NAV_FECHAS' => $NAV_FECHAS,
    'NAV_RSVP' => $NAV_RSVP,
    'NAV_PROGRAMA' => $NAV_PROGRAMA,
    'NAV_GUIA' => $NAV_GUIA,
    'NAV_HASHTAG' => $NAV_HASHTAG,
    
    // Badges
    'BADGE_TODAY' => $BADGE_TODAY,
    'BADGE_CLOSED' => $BADGE_CLOSED,
    'BADGE_PAST' => $BADGE_PAST,
    
    // Colores (los más importantes)
    'COLOR_BG_PRIMARY' => $COLOR_BG_PRIMARY,
    'COLOR_BG_ALT' => $COLOR_BG_ALT,
    'COLOR_BG_CARD' => $COLOR_BG_CARD,
    'COLOR_BG_NAV' => $COLOR_BG_NAV,
    'COLOR_TEXT_PRIMARY' => $COLOR_TEXT_PRIMARY,
    'COLOR_TEXT_SECONDARY' => $COLOR_TEXT_SECONDARY,
    'COLOR_TEXT_MUTED' => $COLOR_TEXT_MUTED,
    'COLOR_GOLD' => $COLOR_GOLD,
    'COLOR_GOLD_SHINE' => $COLOR_GOLD_SHINE,
    'COLOR_GOLD_DARK' => $COLOR_GOLD_DARK,
    'COLOR_GOLD_GLOW' => $COLOR_GOLD_GLOW,
    'COLOR_SUCCESS' => $COLOR_SUCCESS,
    'COLOR_ERROR' => $COLOR_ERROR,
    
    // Fuentes y tamaños
    'FONT_PRIMARY' => $FONT_PRIMARY,
    'FONT_SECONDARY' => $FONT_SECONDARY,
    'FONT_SIZE_H1' => $FONT_SIZE_H1,
    'FONT_SIZE_H2' => $FONT_SIZE_H2,
    'FONT_SIZE_H3' => $FONT_SIZE_H3,
    'FONT_SIZE_QUOTE' => $FONT_SIZE_QUOTE,
    'FONT_SIZE_COUNTDOWN' => $FONT_SIZE_COUNTDOWN,
    
    // Radios
    'BORDER_RADIUS_CARD' => $BORDER_RADIUS_CARD,
    'BORDER_RADIUS_BTN' => $BORDER_RADIUS_BTN,
    'BORDER_RADIUS_MODAL' => $BORDER_RADIUS_MODAL,
    
    // Hero
    'HERO_BTN_CALENDARIO' => $HERO_BTN_CALENDARIO,
    'HERO_BTN_CONFIRMAR' => $HERO_BTN_CONFIRMAR,
    'HERO_COUNTDOWN_DAYS' => $HERO_COUNTDOWN_DAYS,
    'HERO_COUNTDOWN_HOURS' => $HERO_COUNTDOWN_HOURS,
    'HERO_COUNTDOWN_MINUTES' => $HERO_COUNTDOWN_MINUTES,
    'HERO_COUNTDOWN_SECONDS' => $HERO_COUNTDOWN_SECONDS,
    'HERO_COUNTDOWN_ARRIVED' => $HERO_COUNTDOWN_ARRIVED,
    
    // Fechas
    'FECHAS_TITLE' => $FECHAS_TITLE,
    'FECHAS_SUBTITLE' => $FECHAS_SUBTITLE,
    'FECHAS_MAPA_TEXT' => $FECHAS_MAPA_TEXT,
    'FECHAS_HORARIO_VIERNES' => $FECHAS_HORARIO_VIERNES,
    'FECHAS_HORARIO_SABADO' => $FECHAS_HORARIO_SABADO,
    'FECHAS_HORARIO_DOMINGO' => $FECHAS_HORARIO_DOMINGO,
    'FECHAS_DRESS_VIERNES' => $FECHAS_DRESS_VIERNES,
    'FECHAS_DRESS_VIERNES_TOOLTIP' => $FECHAS_DRESS_VIERNES_TOOLTIP,
    'FECHAS_DRESS_SABADO' => $FECHAS_DRESS_SABADO,
    'FECHAS_DRESS_SABADO_TOOLTIP' => $FECHAS_DRESS_SABADO_TOOLTIP,
    'FECHAS_DRESS_DOMINGO' => $FECHAS_DRESS_DOMINGO,
    'FECHAS_DRESS_DOMINGO_TOOLTIP' => $FECHAS_DRESS_DOMINGO_TOOLTIP,
    'FECHAS_BTN_AGREGAR' => $FECHAS_BTN_AGREGAR,
    
    // Dress Code
    'DRESS_TITLE' => $DRESS_TITLE,
    'DRESS_SUBTITLE' => $DRESS_SUBTITLE,
    'DRESS_BTN_VER_DETALLES' => $DRESS_BTN_VER_DETALLES,
    'DRESS_BTN_MOODBOARD' => $DRESS_BTN_MOODBOARD,
    'DRESS_TIPS_TITLE' => $DRESS_TIPS_TITLE,
    
    // Regalos
    'GIFTS_TITLE' => $GIFTS_TITLE,
    'GIFTS_SUBTITLE' => $GIFTS_SUBTITLE,
    'GIFTS_COUNTER_LABEL' => $GIFTS_COUNTER_LABEL,
    'GIFTS_THANKS_TEXT' => $GIFTS_THANKS_TEXT,
    'GIFTS_THANKS_SIGNATURE' => $GIFTS_THANKS_SIGNATURE,
    'GIFTS_BTN_PRINCIPAL' => $GIFTS_BTN_PRINCIPAL,
    
    // Historia
    'STORY_TITLE' => $STORY_TITLE,
    'STORY_SUBTITLE' => $STORY_SUBTITLE,
    'STORY_BTN_GALERIA' => $STORY_BTN_GALERIA,
    'STORY_QUOTE_TEXT' => $STORY_QUOTE_TEXT,
    'STORY_QUOTE_AUTHOR' => $STORY_QUOTE_AUTHOR,
    'STORY_VIDEO_LABEL' => $STORY_VIDEO_LABEL,
    'STORY_VIDEO_DURATION' => $STORY_VIDEO_DURATION,
    
    // Rincón
    'RINCON_TITLE' => $RINCON_TITLE,
    'RINCON_SUBTITLE' => $RINCON_SUBTITLE,
    'RINCON_PULLQUOTE' => $RINCON_PULLQUOTE,
    'RINCON_FOOTER' => $RINCON_FOOTER,
    'RINCON_CURIOSIDADES_TITLE' => $RINCON_CURIOSIDADES_TITLE,
    'RINCON_SEAL_TEXT' => $RINCON_SEAL_TEXT,
    'HISTORIA_PAREJA' => $HISTORIA_PAREJA,
    
    // Programa
    'PROGRAM_TITLE' => $PROGRAM_TITLE,
    'PROGRAM_SUBTITLE' => $PROGRAM_SUBTITLE,
    'PROGRAM_BTN_DESCARGAR' => $PROGRAM_BTN_DESCARGAR,
    'PROGRAM_MENU_TITLE' => $PROGRAM_MENU_TITLE,
    
    // Música
    'MUSIC_TITLE' => $MUSIC_TITLE,
    'MUSIC_SUBTITLE' => $MUSIC_SUBTITLE,
    'MUSIC_COUNTER_LABEL' => $MUSIC_COUNTER_LABEL,
    'MUSIC_VOTE_TITLE' => $MUSIC_VOTE_TITLE,
    'MUSIC_VOTE_SUBTITLE' => $MUSIC_VOTE_SUBTITLE,
    'MUSIC_VOTE_SUCCESS' => $MUSIC_VOTE_SUCCESS,
    'MUSIC_YOUTUBE_URL' => $MUSIC_YOUTUBE_URL,
    
    // Alojamiento
    'LODGING_TITLE' => $LODGING_TITLE,
    'LODGING_SUBTITLE' => $LODGING_SUBTITLE,
    'LODGING_BTN_VER_OPCIONES' => $LODGING_BTN_VER_OPCIONES,
    'LODGING_BTN_SOLICITAR' => $LODGING_BTN_SOLICITAR,
    'LODGING_BTN_CONTACTAR' => $LODGING_BTN_CONTACTAR,
    'LODGING_MAPA_LABEL' => $LODGING_MAPA_LABEL,
    'LODGING_MAPA_DESC' => $LODGING_MAPA_DESC,
    'LODGING_MAPA_HINT' => $LODGING_MAPA_HINT,
    
    // FAQ
    'FAQ_TITLE' => $FAQ_TITLE,
    'FAQ_SUBTITLE' => $FAQ_SUBTITLE,
    'FAQ_SEARCH_PLACEHOLDER' => $FAQ_SEARCH_PLACEHOLDER,
    'FAQ_SEARCH_HINT' => $FAQ_SEARCH_HINT,
    'FAQ_NO_RESULTS_TITLE' => $FAQ_NO_RESULTS_TITLE,
    'FAQ_NO_RESULTS_HINT' => $FAQ_NO_RESULTS_HINT,
    'FAQ_BTN_DESCARGAR' => $FAQ_BTN_DESCARGAR,
    'FAQ_NOTICIAS_BADGE' => $FAQ_NOTICIAS_BADGE,
    'FAQ_NOTICIAS_TITLE' => $FAQ_NOTICIAS_TITLE,
    'FAQ_NOTICIAS_EMPTY' => $FAQ_NOTICIAS_EMPTY,
    
    // Firmas
    'FIRMAS_TITLE' => $FIRMAS_TITLE,
    'FIRMAS_SUBTITLE' => $FIRMAS_SUBTITLE,
    'FIRMAS_LABEL_NOMBRE' => $FIRMAS_LABEL_NOMBRE,
    'FIRMAS_LABEL_MENSAJE' => $FIRMAS_LABEL_MENSAJE,
    'FIRMAS_PLACEHOLDER_NOMBRE' => $FIRMAS_PLACEHOLDER_NOMBRE,
    'FIRMAS_PLACEHOLDER_MENSAJE' => $FIRMAS_PLACEHOLDER_MENSAJE,
    'FIRMAS_BTN_ENVIAR' => $FIRMAS_BTN_ENVIAR,
    'FIRMAS_LIST_TITLE' => $FIRMAS_LIST_TITLE,
    'FIRMAS_EMPTY' => $FIRMAS_EMPTY,
    'FIRMAS_TOAST_SUCCESS' => $FIRMAS_TOAST_SUCCESS,
    'FIRMAS_TOAST_ERROR' => $FIRMAS_TOAST_ERROR,
    
    // Hashtag
    'HASHTAG_TITLE' => $HASHTAG_TITLE,
    'HASHTAG_SUBTITLE' => $HASHTAG_SUBTITLE,
    'HASHTAG_BTN_COPIAR' => $HASHTAG_BTN_COPIAR,
    'HASHTAG_COPY_FEEDBACK' => $HASHTAG_COPY_FEEDBACK,
    'HASHTAG_GALLERY_HINT' => $HASHTAG_GALLERY_HINT,
    'HASHTAG_SHARE_TITLE' => $HASHTAG_SHARE_TITLE,
    
    // Hashtag pasos
    'HASHTAG_STEP_01' => $HASHTAG_STEPS[0]['text'],
    'HASHTAG_STEP_02' => $HASHTAG_STEPS[1]['text'],
    'HASHTAG_STEP_03' => $HASHTAG_STEPS[2]['text'],
    
    // Hashtag botones
    'HASHTAG_BTN_AR_TEXT' => $HASHTAG_BUTTONS[0]['text'],
    'HASHTAG_BTN_GALLERY_TEXT' => $HASHTAG_BUTTONS[1]['text'],
    
    // Misc
    'HASHTAG' => $HASHTAG,
    'URL_VIDEO_HERO' => $URL_VIDEO_HERO,
    'URL_PDF_INVITACION' => $URL_PDF_INVITACION,
    'URL_OG_IMAGE' => $URL_OG_IMAGE,
    'SOCIAL_INSTAGRAM' => $SOCIAL_INSTAGRAM,
    'SOCIAL_FACEBOOK' => $SOCIAL_FACEBOOK,
    'SOCIAL_PINTEREST' => $SOCIAL_PINTEREST,
    'SOCIAL_YOUTUBE' => $SOCIAL_YOUTUBE,
    'TEXTO_COMPARTIR' => $TEXTO_COMPARTIR,
    'TELEFONO_CONCIERGE' => $TELEFONO_CONCIERGE,
    'EMAIL_CONCIERGE' => $EMAIL_CONCIERGE,
    'GOOGLE_FONTS_URL' => $GOOGLE_FONTS_URL,
];

$sql = "INSERT INTO config_general (clave, valor) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($configData as $clave => $valor) {
    // Si es booleano o null, lo convertimos a string para guardar
    if (is_bool($valor)) $valor = $valor ? 'true' : 'false';
    if (is_null($valor)) $valor = '';
    $stmt->execute([$clave, (string)$valor]);
}
echo "✅ Configuración general insertada (" . count($configData) . " items).\n";

// -------------------------------------------------------
// 3.3. Insertar hoteles
// -------------------------------------------------------
$sql = "INSERT INTO hoteles (nombre, badge, badge_class, icon, gradiente_clave, disponibilidad, ubicacion, descripcion, precio, puntuacion, orden) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($HOTEL_DATA as $h) {
    $stmt->execute([
        $h['name'],
        $h['badge'],
        $h['badge_class'],
        $h['icon'],
        $h['gradient'],
        $h['availability'],
        $h['location'],
        $h['desc'],
        $h['price'],
        $h['rating'],
        $h['id']
    ]);
}
echo "✅ Hoteles insertados.\n";

// -------------------------------------------------------
// 3.4. Insertar regalos
// -------------------------------------------------------
$sql = "INSERT INTO regalos (titulo, categoria, precio, descripcion, badge, badge_class, icon, gradiente_clave, reserved_label, orden) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($GIFTS_DATA as $g) {
    $stmt->execute([
        $g['title'],
        $g['category'],
        $g['price'],
        $g['desc'],
        $g['badge'],
        $g['badge_class'],
        $g['icon'],
        $g['gradient'],
        $g['reserved_label'],
        $g['id']
    ]);
}
echo "✅ Regalos insertados.\n";

// -------------------------------------------------------
// 3.5. Insertar FAQ
// -------------------------------------------------------
$sql = "INSERT INTO faq_items (pregunta, respuesta, tags, categoria, orden) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$orden_faq = 1;
foreach ($FAQ_ITEMS as $item) {
    $stmt->execute([
        $item['q'],
        $item['a'],
        $item['tags'],
        $item['category'],
        $orden_faq++
    ]);
}
echo "✅ FAQ insertadas.\n";

// -------------------------------------------------------
// 3.6. Insertar Menú
// -------------------------------------------------------
$sqlCat = "INSERT INTO menu_categorias (nombre, orden) VALUES (?, ?)";
$stmtCat = $pdo->prepare($sqlCat);
$ordenCat = 1;
foreach ($MENU as $categoria => $platos) {
    $stmtCat->execute([$categoria, $ordenCat++]);
    $catId = $pdo->lastInsertId();
    $sqlPlato = "INSERT INTO menu_platos (categoria_id, nombre, orden) VALUES (?, ?, ?)";
    $stmtPlato = $pdo->prepare($sqlPlato);
    $ordenPlato = 1;
    foreach ($platos as $plato) {
        $stmtPlato->execute([$catId, $plato, $ordenPlato++]);
    }
}
echo "✅ Menú insertado.\n";

// -------------------------------------------------------
// 3.7. Insertar Programa (Días y Horarios)
// -------------------------------------------------------
$sqlDia = "INSERT INTO programa_dias (clave_dia, nombre, fecha, badge, badge_class, tema, dresscode) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmtDia = $pdo->prepare($sqlDia);
foreach ($PROGRAM_DAYS as $day) {
    $badge_class = isset($day['badge_class']) ? $day['badge_class'] : '';
    $stmtDia->execute([
        $day['id'],
        $day['name'],
        $day['date'],
        $day['badge'],
        $badge_class,
        $day['theme'],
        $day['dresscode']
    ]);
    $diaId = $pdo->lastInsertId();
    
    $sqlHorario = "INSERT INTO programa_horarios (dia_id, hora, evento, ubicacion, dot_color, destacado, orden) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmtHorario = $pdo->prepare($sqlHorario);
    $ordenHorario = 1;
    foreach ($day['schedule'] as $item) {
        $destacado = isset($item['highlight']) && $item['highlight'] ? 1 : 0;
        $stmtHorario->execute([
            $diaId,
            $item['time'],
            $item['event'],
            $item['location'],
            $item['dot_color'],
            $destacado,
            $ordenHorario++
        ]);
    }
}
echo "✅ Programa insertado.\n";

// -------------------------------------------------------
// 3.8. Insertar Canciones
// -------------------------------------------------------
$sql = "INSERT INTO canciones (titulo, artista, votos) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($MUSIC_SONGS as $song) {
    $stmt->execute([$song['title'], $song['artist'], $song['votes']]);
}
echo "✅ Canciones insertadas.\n";

// -------------------------------------------------------
// 3.9. Insertar Dress Looks
// -------------------------------------------------------
$sql = "INSERT INTO dress_looks (titulo, badge, descripcion, formalidad, formality_width, icono, gradiente_clave, paleta_colores) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($DRESS_LOOKS as $look) {
    $paleta = json_encode($look['palette']);
    $stmt->execute([
        $look['title'],
        $look['badge'],
        $look['desc'],
        $look['formality'],
        $look['formality_width'],
        $look['icon'],
        $look['gradient'],
        $paleta
    ]);
}
echo "✅ Dress Looks insertados.\n";

// -------------------------------------------------------
// 3.10. Insertar Momentos de la Historia
// -------------------------------------------------------
$sql = "INSERT INTO momentos_historia (año, titulo, descripcion, tooltip, icono, orden) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$orden = 1;
foreach ($STORY_MOMENTS as $moment) {
    $stmt->execute([
        $moment['year'],
        $moment['title'],
        $moment['desc'],
        $moment['tooltip'],
        $moment['icon'],
        $orden++
    ]);
}
echo "✅ Momentos de historia insertados.\n";

// -------------------------------------------------------
// 3.11. Insertar Noticias
// -------------------------------------------------------
$sql = "INSERT INTO noticias (fecha, texto) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
foreach ($NOTICIAS as $noticia) {
    $stmt->execute([$noticia['fecha'], $noticia['texto']]);
}
echo "✅ Noticias insertadas.\n";

// -------------------------------------------------------
// 3.12. Insertar Curiosidades
// -------------------------------------------------------
$sql = "INSERT INTO curiosidades (texto, orden) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
$orden = 1;
foreach ($CURIOSIDADES as $c) {
    $stmt->execute([$c, $orden++]);
}
echo "✅ Curiosidades insertadas.\n";

// -------------------------------------------------------
// 4. Finalizar
// -------------------------------------------------------
echo "\n🎉 ¡MIGRACIÓN COMPLETADA CON ÉXITO!\n";
echo "Ahora puedes eliminar o renombrar este archivo (migracion.php) por seguridad.\n";
echo "Tu nuevo config.php cargará todos los datos desde la base de datos.\n";
echo "</pre>";
<?php
/**
 * global.php - Configuraciones globales compartidas por todas las secciones
 */

// ============================================================
// GRADIENTES
// ============================================================
$GRADIENTES = [
    'card_1' => ['label' => 'Azul profundo', 'colors' => ['#1a2a3a', '#2a4a5a']],
    'card_2' => ['label' => 'Burdeos', 'colors' => ['#2a1a2a', '#4a2a3a']],
    'card_3' => ['label' => 'Verde bosque', 'colors' => ['#1a2a2a', '#2a4a4a']],
    'card_4' => ['label' => 'Caoba', 'colors' => ['#2a1a1a', '#3a2a2a']],
    'card_5' => ['label' => 'Azul marino', 'colors' => ['#1a2a4a', '#2a4a6a']],
    'card_6' => ['label' => 'Ciruela', 'colors' => ['#2a1a2a', '#4a2a3a']],
    'card_7' => ['label' => 'Oliva', 'colors' => ['#2a2a1a', '#4a4a2a']],
    'card_8' => ['label' => 'Granate', 'colors' => ['#3a1a2a', '#5a2a3a']],
    'card_9' => ['label' => 'Índigo', 'colors' => ['#1a1a3a', '#2a2a5a']]
];

// ============================================================
// ICONOS (para hoteles, regalos, etc.)
// ============================================================
$ICONOS = [
    'fa-hotel' => ['label' => 'Hotel', 'icon' => '🏨'],
    'fa-spa' => ['label' => 'Spa', 'icon' => '💆'],
    'fa-home' => ['label' => 'Apartamento', 'icon' => '🏠'],
    'fa-campground' => ['label' => 'Cabaña', 'icon' => '🏕️'],
    'fa-swimming-pool' => ['label' => 'Piscina', 'icon' => '🏊'],
    'fa-umbrella-beach' => ['label' => 'Playa', 'icon' => '🏖️'],
    'fa-gift' => ['label' => 'Regalo', 'icon' => '🎁'],
    'fa-plane' => ['label' => 'Avión', 'icon' => '✈️'],
    'fa-wine-bottle' => ['label' => 'Vino', 'icon' => '🍷'],
    'fa-camera-retro' => ['label' => 'Cámara', 'icon' => '📷'],
    'fa-utensils' => ['label' => 'Utensilios', 'icon' => '🍽️'],
    'fa-heart' => ['label' => 'Corazón', 'icon' => '❤️'],
    'fa-music' => ['label' => 'Música', 'icon' => '🎵'],
    'fa-tshirt' => ['label' => 'Vestimenta', 'icon' => '👕'],
    'fa-tuxedo' => ['label' => 'Esmoquin', 'icon' => '🤵'],
    'fa-feather' => ['label' => 'Pluma', 'icon' => '🪶'],
    'fa-star' => ['label' => 'Estrella', 'icon' => '⭐'],
    'fa-clock' => ['label' => 'Reloj', 'icon' => '🕐'],
    'fa-calendar-alt' => ['label' => 'Calendario', 'icon' => '📅']
];

// ============================================================
// BADGE CLASSES
// ============================================================
$BADGE_CLASSES = [
    'resort' => ['label' => 'Resort', 'color' => '#d4af37', 'bg' => 'rgba(212,175,55,0.15)'],
    'boutique' => ['label' => 'Boutique', 'color' => '#8e44ad', 'bg' => 'rgba(142,68,173,0.15)'],
    'apartamento' => ['label' => 'Apartamento', 'color' => '#2980b9', 'bg' => 'rgba(41,128,185,0.15)'],
    'popular' => ['label' => 'Popular', 'color' => '#d4af37', 'bg' => 'rgba(212,175,55,0.15)'],
    'limited' => ['label' => 'Edición limitada', 'color' => '#c0392b', 'bg' => 'rgba(192,57,43,0.15)'],
    'unique' => ['label' => 'Único', 'color' => '#8e44ad', 'bg' => 'rgba(142,68,173,0.15)'],
    'new' => ['label' => 'Nuevo', 'color' => '#27ae60', 'bg' => 'rgba(39,174,96,0.15)'],
    'romantic' => ['label' => 'Romántico', 'color' => '#e74c3c', 'bg' => 'rgba(231,76,60,0.15)'],
    'flexible' => ['label' => 'Flexible', 'color' => '#2980b9', 'bg' => 'rgba(41,128,185,0.15)']
];

// ============================================================
// COLORES PARA CATEGORÍAS (FAQ, Menú, etc.)
// ============================================================
$COLORES_CATEGORIAS = [
    'llegada' => ['label' => 'Llegada', 'color' => '#d4af37', 'bg' => 'rgba(212,175,55,0.15)'],
    'clima' => ['label' => 'Clima', 'color' => '#2980b9', 'bg' => 'rgba(41,128,185,0.15)'],
    'protocolo' => ['label' => 'Protocolo', 'color' => '#8e44ad', 'bg' => 'rgba(142,68,173,0.15)'],
    'familia' => ['label' => 'Familia', 'color' => '#27ae60', 'bg' => 'rgba(39,174,96,0.15)'],
    'regalos' => ['label' => 'Regalos', 'color' => '#e74c3c', 'bg' => 'rgba(231,76,60,0.15)'],
    'otros' => ['label' => 'Otros', 'color' => '#7f8c8d', 'bg' => 'rgba(127,140,141,0.15)']
];

// ============================================================
// CONSTANTES DE SISTEMA
// ============================================================
define('MAX_FILE_SIZE', 2 * 1024 * 1024);
define('MIME_PERMITIDOS', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('UPLOAD_DIR', '../../assets/img/');
define('THUMB_DIR', '../../assets/img/thumbnails/');
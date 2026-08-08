<?php 
  // Incluir configuración global
  include 'config.php'; 
  
  // === CONSTRUIR URL ABSOLUTA PARA OPEN GRAPH ===
  $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
  $host = $_SERVER['HTTP_HOST'];
  $uri = rtrim(dirname($_SERVER['REQUEST_URI']), '/');
  $site_url = $protocol . $host . $uri . '/';
  
  // === VARIABLES SEO (con ruta centralizada) ===
  $seo_title = "Invitación de Boda · {$NOVIA} & {$NOVIO} · {$ANIO}";
  $seo_description = "Invitación digital de la boda de {$NOVIA} y {$NOVIO}. Un evento multidía en {$CIUDAD} con celebración, música y momentos inolvidables. Confirma tu asistencia.";
  $seo_image = $site_url . URL_OG_IMAGE;
  
  // === CÁLCULO INICIAL DEL BADGE ===
  $timestampWedding = strtotime($WEDDING_DATE_ISO);
  $timestampNow = time();
  $diffSeconds = $timestampWedding - $timestampNow;
  $daysLeftInitial = ceil($diffSeconds / 86400);

  if ($daysLeftInitial > 0) {
      $initialBadgeText = $daysLeftInitial;
  } elseif ($daysLeftInitial == 0) {
      $initialBadgeText = $BADGE_TODAY;
  } else {
      $initialBadgeText = $BADGE_CLOSED;
  }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- ===== SEO Y META TAGS ===== -->
  <title><?= htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="robots" content="index, follow">
  
  <!-- ===== CANONICAL ===== -->
  <link rel="canonical" href="<?= htmlspecialchars($site_url, ENT_QUOTES, 'UTF-8') ?>">
  
  <!-- ===== OPEN GRAPH ===== -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($site_url, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:title" content="<?= htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="<?= htmlspecialchars($seo_image, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="es_ES">
  
  <!-- ===== TWITTER CARDS ===== -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="<?= htmlspecialchars($site_url, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:title" content="<?= htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($seo_image, ENT_QUOTES, 'UTF-8') ?>">
  
  <!-- ===== FAVICON (SVG inline) ===== -->
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%230a0a0a' stroke='%23d4af37' stroke-width='4'/%3E%3Ctext x='50' y='68' font-family='Playfair Display,serif' font-size='40' font-weight='bold' text-anchor='middle' fill='%23d4af37'%3E<?= substr(htmlspecialchars($NOVIA, ENT_QUOTES, 'UTF-8'),0,1).substr(htmlspecialchars($NOVIO, ENT_QUOTES, 'UTF-8'),0,1) ?>%3C/text%3E%3C/svg%3E" type="image/svg+xml">
  
  <!-- ===== FUENTES (dinámicas desde config.php) ===== -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="<?= $GOOGLE_FONTS_URL ?>" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <!-- ===== CSS COMBINADO Y MINIFICADO ===== -->
  <link rel="stylesheet" href="assets/css/bundle.min.css">

  <!-- ============================================================
       INYECCIÓN DE ESTILOS CENTRALIZADOS (DESDE config.php)
       ============================================================ -->
  <style>
    /* ============================================================
       SOBRESCRITURA DE ESTILOS · VERSIÓN OSCURA
       ============================================================ */

    /* === 1. FONDOS GENERALES === */
    body,
    #bienvenida, #fechas, #rsvp, #dresscode, #regalos, #historia,
    #alojamiento, #programa, #musica, #faq, #hashtag, #firmas, #thanks,
    .section-padding, .section-welcome, .section-dates, .section-rsvp,
    .section-dresscode, .section-gifts, .section-story, .section-lodging,
    .section-program, .section-music, .section-faq, .section-hashtag,
    .section-firmas, .section-thanks {
      background-color: <?= COLOR_BG_PRIMARY ?> !important;
    }

    /* === 2. FONDOS ALTERNOS === */
    #rsvp, #regalos, #programa, #hashtag {
      background-color: <?= COLOR_BG_ALT ?> !important;
    }

    /* === 3. FONDOS DE TARJETAS, MODALES Y CONTENEDORES === */
    .lodging-card, .gift-card, .dresscode-card,
    .timeline-item, .story-moment .moment-content,
    .music-vote-wrapper, .faq-noticias,
    .faq-item, .program-panel .panel-content,
    .hotel-modal .modal-content, .gift-modal .modal-content,
    .dresscode-modal .modal-content, .firma-item,
    .lodging-services .service-card, .hashtag-display,
    .countdown-item, .padrino-card {
      background: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
      box-shadow: 0 4px 30px <?= COLOR_SHADOW_MEDIUM ?> !important;
    }

    /* === 3.1 EXCEPCIÓN: FORMULARIO RSVP === */
    .rsvp-form-wrapper {
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
    }

    /* === 4. NAVEGACIÓN === */
    #mainNav {
      background: <?= COLOR_BG_NAV ?> !important;
      backdrop-filter: blur(16px) !important;
      -webkit-backdrop-filter: blur(16px) !important;
      border-bottom: 1px solid <?= COLOR_BORDER_SUBTLE ?> !important;
    }
    #mainNav .logo,
    #mainNav .logo .nombre,
    #mainNav .logo .monograma,
    #mainNav .logo .year {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }
    #mainNav .logo .monograma {
      color: <?= COLOR_GOLD ?> !important;
    }
    #mainNav .nav-links a {
      color: <?= COLOR_TEXT_NAV ?> !important;
    }
    #mainNav .nav-links a:hover,
    #mainNav .nav-links a.active {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }
    #mainNav .nav-links a.highlight {
      color: <?= COLOR_GOLD ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
    }
    #mainNav .nav-links a.highlight:hover {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
    }
    .nav-toggle {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }

    /* === 5. TEXTOS PRINCIPALES === */
    h1, h2, h3, h4, .section-title, .welcome-title,
    .thanks-quote, .padrino-nombre,
    .lodging-card .card-content h3,
    .gift-card .gift-content h3,
    .dresscode-card .card-content h3,
    .timeline-details .event-title,
    .program-panel .panel-header .panel-day,
    .rsvp-progress .step-dot.active .dot-label,
    .faq-item .faq-question h4,
    .story-moment .moment-text h4,
    .countdown-number {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }

    /* === 6. TEXTOS SECUNDARIOS Y PÁRRAFOS === */
    p, .section-subtitle, .welcome-text p,
    .timeline-details .event-details,
    .lodging-card .card-description,
    .gift-card .gift-content > p,
    .dresscode-card .card-content > p,
    .story-content p,
    .faq-item .faq-answer p,
    .rincon-pullquote span,
    .hashtag-steps .step-text,
    .hashtag-steps .step-desc,
    .counter-label, .vote-title, .vote-artist,
    .firma-texto, .padrino-rol {
      color: <?= COLOR_TEXT_SECONDARY ?> !important;
    }

    /* === 7. ELEMENTOS DE METADATOS Y MUTED === */
    .timeline-day .day-name,
    .event-dresscode .badge,
    .lodging-card .card-availability,
    .lodging-card .card-location,
    .gift-card .gift-meta .gift-reserved,
    .faq-stats .stat-label,
    .search-hint, .noticia-fecha,
    .hashtag-gallery .gallery-hint,
    .thanks-detail, .footer-copy .footer-credits,
    .schedule-item .schedule-location,
    .schedule-item .schedule-event .event-tag,
    .program-tab .tab-sub,
    .countdown-label,
    .rsvp-progress .step-dot .dot-label {
      color: <?= COLOR_TEXT_MUTED ?> !important;
    }

    /* === 8. EL ORO === */
    .gold, .gold i, .section-title .gold,
    .welcome-title, .timeline-day .day-number,
    .schedule-item .schedule-time,
    .countdown-number,
    .padrino-ornament .diamond,
    .gifts-counter .counter-number,
    .music-counter .counter-number,
    .hashtag-display .hashtag-symbol,
    .btn-gold:not(.hero-btn) {
      color: <?= COLOR_GOLD ?> !important;
    }

    /* === 8.1 BOTONES GOLD === */
    .btn-gold:not(.hero-btn) {
      background: transparent !important;
      border-color: <?= COLOR_GOLD ?> !important;
    }
    .btn-gold:not(.hero-btn):hover {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_GOLD ?> !important;
    }

    /* === 9. FORMULARIOS === */
    #rsvp .form-group input,
    #rsvp .form-group select,
    #rsvp .form-group textarea,
    .firma-form .form-group input,
    .firma-form .form-group textarea {
      background: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
      border-radius: <?= BORDER_RADIUS_INPUT ?> !important;
    }
    #rsvp .form-group input:focus,
    #rsvp .form-group select:focus,
    #rsvp .form-group textarea:focus {
      border-color: <?= COLOR_GOLD ?> !important;
      box-shadow: 0 0 0 4px <?= COLOR_GOLD_GLOW ?> !important;
    }
    #rsvp .form-group label,
    .firma-form .form-group label {
      color: <?= COLOR_TEXT_MUTED ?> !important;
    }
    #rsvp .checkbox-item {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }

    /* === 10. HERO === */
    .hero > div[style*="background"] {
      background: <?= COLOR_SHADOW_DARK ?> !important;
    }
    .hero h1 span {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }
    .hero h1 span:last-child {
      color: <?= COLOR_GOLD ?> !important;
    }
    .hero .hero-btn:not(.btn-gold) {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
      border-color: <?= COLOR_TEXT_MUTED ?> !important;
    }
    .hero .hero-btn:not(.btn-gold):hover {
      background: <?= COLOR_TEXT_PRIMARY ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
    }
    .hero .btn-gold {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_GOLD ?> !important;
    }
    .hero .btn-gold:hover {
      background: <?= COLOR_TEXT_PRIMARY ?> !important;
      border-color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }

    /* === 11. CONTADOR DEL HERO === */
    .countdown-item {
      background: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
      border-radius: <?= BORDER_RADIUS_CARD ?> !important;
    }
    .countdown-number {
      color: <?= COLOR_GOLD ?> !important;
    }

    /* === 12. FOOTER === */
    #mainFooter {
      background: <?= COLOR_BG_PRIMARY ?> !important;
      border-top: 1px solid <?= COLOR_BORDER_SUBTLE ?> !important;
    }
    #mainFooter .footer-text,
    #mainFooter .footer-copy .footer-text {
      color: <?= COLOR_TEXT_MUTED ?> !important;
    }
    #mainFooter .footer-names {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }
    #mainFooter .footer-credits {
      color: <?= COLOR_TEXT_LOW ?> !important;
    }
    .footer-social .social-link {
      color: <?= FOOTER_SOCIAL_ICON ?> !important;
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
    }
    .footer-social .social-link:hover {
      color: <?= FOOTER_SOCIAL_HOVER ?> !important;
      border-color: <?= COLOR_GOLD ?> !important;
    }

    /* === 13. BOTONES GENERALES === */
    .btn:not(.btn-gold):not(.btn-rsvp):not(.hero-btn) {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
      border-radius: <?= BORDER_RADIUS_BTN ?> !important;
    }
    .btn:not(.btn-gold):not(.btn-rsvp):not(.hero-btn):hover {
      background: <?= COLOR_TEXT_PRIMARY ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
    }

    /* === 14. BADGES Y ETIQUETAS === */
    .event-dresscode .badge,
    .dresscode-badge {
      color: <?= COLOR_GOLD ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
      background: rgba(212, 175, 55, 0.04) !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .gift-card .gift-badge.popular,
    .lodging-card .card-badge.resort,
    .dresscode-card .card-visual .card-badge {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .gift-card .gift-badge.limited {
      background: <?= COLOR_LIMITED ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .gift-card .gift-badge.unique {
      background: <?= COLOR_BOUTIQUE ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .gift-card .gift-badge.new {
      background: <?= COLOR_SUCCESS ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .gift-card .gift-badge.romantic {
      background: <?= COLOR_ERROR ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .gift-card .gift-badge.flexible {
      background: <?= COLOR_APARTMENT ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .lodging-card .card-badge.boutique {
      background: <?= COLOR_BOUTIQUE ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .lodging-card .card-badge.apartamento {
      background: <?= COLOR_APARTMENT ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }

    /* === 15. PROGRAMA TABS === */
    .program-tabs {
      background: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
      border-radius: <?= BORDER_RADIUS_BTN ?> !important;
    }
    .program-tab {
      color: <?= COLOR_TEXT_MUTED ?> !important;
    }
    .program-tab:hover {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }
    .program-tab.active {
      color: <?= COLOR_BG_CARD ?> !important;
    }
    .program-tab.active .tab-sub {
      color: rgba(255, 255, 255, 0.6) !important;
    }
    .program-tabs .tab-slider {
      background: <?= COLOR_GOLD ?> !important;
      border-radius: <?= BORDER_RADIUS_BTN ?> !important;
    }

    /* === 16. TOASTS === */
    .toast-container .toast {
      background: <?= COLOR_BG_CARD ?> !important;
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
      border-radius: <?= BORDER_RADIUS_CARD ?> !important;
    }
    .toast-container .toast.toast-success {
      border-left-color: <?= COLOR_SUCCESS ?> !important;
    }
    .toast-container .toast.toast-error {
      border-left-color: <?= COLOR_ERROR ?> !important;
    }
    .toast-container .toast.toast-warning {
      border-left-color: <?= COLOR_WARNING ?> !important;
    }

    /* === 17. BORDES Y LÍNEAS DIVISORIAS === */
    .welcome-ornament .line,
    .dates-ornament .line,
    .rsvp-ornament .line,
    .dresscode-ornament .line,
    .gifts-ornament .line,
    .story-ornament .line,
    .lodging-ornament .line,
    .program-ornament .line,
    .music-ornament .line,
    .faq-ornament .line,
    .hashtag-ornament .line,
    .thanks-ornament .line,
    .firmas-ornament .line,
    .padrinos-ornament .line {
      background: <?= COLOR_BORDER_SUBTLE ?> !important;
    }

    /* === 18. RINCÓN DE LOS NOVIOS === */
    .rincon-pullquote {
      background: rgba(212, 175, 55, 0.04) !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
    }
    .rincon-pullquote:hover {
      background: rgba(212, 175, 55, 0.07) !important;
    }

    /* === 19. SCROLLBAR === */
    ::-webkit-scrollbar-track {
      background: <?= COLOR_BG_CARD ?> !important;
    }
    ::-webkit-scrollbar-thumb {
      background: <?= COLOR_GOLD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }

    /* === 20. SELECTORES DE FECHA === */
    .btn-cal {
      color: <?= COLOR_GOLD ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
      border-radius: <?= BORDER_RADIUS_BTN ?> !important;
    }
    .btn-cal:hover {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
    }
    .btn-cal.added {
      background: rgba(212, 175, 55, 0.08) !important;
      border-color: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_GOLD ?> !important;
    }

    /* === 21. BADGE DE DÍAS === */
    #mainNav .nav-links a .badge {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      box-shadow: 0 2px 10px <?= COLOR_GOLD_GLOW ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }

    /* === 22. PROGRESS BAR === */
    #mainNav .progress-bar {
      background: linear-gradient(90deg, <?= COLOR_GOLD ?>, <?= COLOR_TEXT_PRIMARY ?>) !important;
    }
    .rsvp-progress .progress-fill {
      background: linear-gradient(90deg, <?= COLOR_GOLD ?>, <?= COLOR_TEXT_PRIMARY ?>) !important;
    }

    /* === 23. DRESS CODE PALETA === */
    .dresscode-card .card-palette .color-dot {
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
    }
    .dresscode-card .card-palette .color-dot:hover {
      border-color: <?= COLOR_GOLD ?> !important;
    }

    /* === 24. MÚSICA === */
    .vote-item {
      background: <?= COLOR_BG_CARD ?> !important;
      border-color: <?= COLOR_BORDER_SUBTLE ?> !important;
      border-radius: <?= BORDER_RADIUS_CARD ?> !important;
    }
    .vote-item:hover {
      background: rgba(255, 255, 255, 0.03) !important;
    }
    .vote-item .vote-rank.top {
      color: <?= COLOR_GOLD ?> !important;
    }
    .btn-vote {
      color: <?= COLOR_GOLD ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
      border-radius: <?= BORDER_RADIUS_BTN ?> !important;
    }
    .btn-vote:hover {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
    }
    .vote-message {
      background: rgba(39, 174, 96, 0.08) !important;
      border-color: rgba(39, 174, 96, 0.15) !important;
      color: <?= COLOR_SUCCESS ?> !important;
      border-radius: <?= BORDER_RADIUS_CARD ?> !important;
    }

    /* === 25. NOTICIAS === */
    .noticia-item.reciente {
      border-left-color: <?= COLOR_GOLD ?> !important;
      background: rgba(212, 175, 55, 0.02) !important;
    }
    .noticia-item.reciente:hover {
      background: rgba(212, 175, 55, 0.04) !important;
    }
    .noticia-dot {
      background: <?= COLOR_BORDER_SUBTLE ?> !important;
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
    }
    .noticia-item.reciente .noticia-dot {
      background: <?= COLOR_GOLD ?> !important;
      border-color: <?= COLOR_GOLD ?> !important;
    }
    .noticia-new-badge {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .noticias-badge {
      background: <?= COLOR_GOLD ?> !important;
      color: <?= COLOR_BG_CARD ?> !important;
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }
    .noticia-fecha i {
      color: rgba(212, 175, 55, 0.3) !important;
    }

    /* === 26. ICONOS DE TARJETAS === */
    .dresscode-card .card-visual .card-icon,
    .gift-card .gift-visual .gift-icon,
    .lodging-card .card-visual .card-icon,
    .padrino-icon-wrapper i {
      color: rgba(255, 255, 255, 0.1) !important;
    }
    .dresscode-card:hover .card-visual .card-icon,
    .gift-card:hover .gift-visual .gift-icon,
    .lodging-card:hover .card-visual .card-icon {
      color: rgba(255, 255, 255, 0.2) !important;
    }

    /* === 27. SEPARADORES DE TIMELINE === */
    .timeline-separator .diamond {
      color: <?= COLOR_GOLD ?> !important;
    }
    .timeline-rail {
      background: linear-gradient(180deg, transparent, <?= COLOR_BORDER_SUBTLE ?>, <?= COLOR_BORDER_MEDIUM ?>, <?= COLOR_BORDER_SUBTLE ?>, transparent) !important;
    }
    .timeline-connector {
      border-color: <?= COLOR_BORDER_MEDIUM ?> !important;
    }
    .timeline-item.visible .timeline-connector {
      background: rgba(212, 175, 55, 0.2) !important;
      border-color: <?= COLOR_GOLD ?> !important;
    }
    .timeline-item, .timeline-item .timeline-content-wrapper {
      border-radius: <?= BORDER_RADIUS_CARD ?> !important;
    }

    /* === 28. ENLACES === */
    a:not(.btn):not(.nav-links a):not(.logo):not(.footer-backtop):not(.social-link) {
      color: <?= COLOR_GOLD ?> !important;
    }
    a:not(.btn):not(.nav-links a):not(.logo):not(.footer-backtop):not(.social-link):hover {
      color: <?= COLOR_TEXT_PRIMARY ?> !important;
    }

    /* === 29. PLACEHOLDERS === */
    ::-webkit-input-placeholder {
      color: <?= COLOR_TEXT_PLACEHOLDER ?> !important;
    }
    ::-moz-placeholder {
      color: <?= COLOR_TEXT_PLACEHOLDER ?> !important;
    }
    :-ms-input-placeholder {
      color: <?= COLOR_TEXT_PLACEHOLDER ?> !important;
    }
    ::placeholder {
      color: <?= COLOR_TEXT_PLACEHOLDER ?> !important;
    }

    /* ============================================================
       === 30. FUENTES TIPOGRÁFICAS ===
       ============================================================ */
    body, p, .section-subtitle, .welcome-text p,
    .timeline-details .event-details, .lodging-card .card-description,
    .gift-card .gift-content > p, .dresscode-card .card-content > p,
    .story-content p, .faq-item .faq-answer p, .rincon-pullquote span,
    .hashtag-steps .step-text, .hashtag-steps .step-desc,
    .counter-label, .vote-title, .vote-artist,
    .firma-texto, .padrino-rol, .btn, .btn-cal, .btn-vote,
    .nav-links a, .nav-toggle, .countdown-label,
    .schedule-item .schedule-event, .schedule-item .schedule-location,
    .program-tab, .program-tab .tab-sub,
    .faq-tags .tag-btn, .search-hint, .noticia-fecha,
    .noticia-texto, .thanks-message, .thanks-detail,
    .footer-text, .footer-credits, .footer-backtop,
    .social-btn, .compartir-buttons .social-btn,
    input, select, textarea, label,
    .dresscode-tips .tip-item span,
    .lodging-services .service-card p,
    .service-contact, .card-availability,
    .gift-meta .gift-reserved, .gift-meta .gift-price,
    .event-dresscode .badge, .dresscode-badge,
    .timeline-day .day-name, .day-countdown,
    .rsvp-progress .step-dot .dot-label,
    .rsvp-social .label, .rsvp-social .label-sub,
    .form-message, .form-message span, .form-message small {
      font-family: '<?= FONT_SECONDARY ?>', <?= FONT_SECONDARY_FALLBACK ?> !important;
    }

    h1, h2, h3, h4, .section-title, .welcome-title,
    .thanks-quote, .padrino-nombre,
    .lodging-card .card-content h3,
    .gift-card .gift-content h3,
    .dresscode-card .card-content h3,
    .timeline-details .event-title,
    .program-panel .panel-header .panel-day,
    .faq-item .faq-question h4,
    .story-moment .moment-text h4,
    .countdown-number,
    .hashtag-display .hashtag-text,
    .thanks-couple .name,
    .thanks-couple .ampersand,
    .rincon-pullquote span,
    .program-panel .panel-header .panel-day,
    .gifts-counter .counter-number,
    .music-counter .counter-number,
    .hashtag-display .hashtag-symbol,
    .welcome-quote p,
    .welcome-quote .capitular,
    .timeline-day .day-number,
    .schedule-item .schedule-time,
    .rsvp-progress .step-dot.active .dot-label,
    .padrino-ornament .diamond,
    .dates-ornament .diamond,
    .rsvp-ornament .diamond,
    .dresscode-ornament .diamond,
    .gifts-ornament .diamond,
    .story-ornament .diamond,
    .lodging-ornament .diamond,
    .program-ornament .diamond,
    .music-ornament .diamond,
    .faq-ornament .diamond,
    .hashtag-ornament .diamond,
    .thanks-ornament .diamond,
    .firmas-ornament .diamond,
    .padrinos-ornament .diamond,
    .btn-gold:not(.hero-btn),
    .hero h1,
    .hero h1 span,
    .hero h1 span:last-child,
    .countdown-number {
      font-family: '<?= FONT_PRIMARY ?>', <?= FONT_PRIMARY_FALLBACK ?> !important;
    }

    .drop-cap-inline,
    .rincon-pullquote span,
    .noticias-header h4,
    .firmas-list-wrapper h4,
    .music-vote-wrapper .vote-header h4,
    .dresscode-tips h4,
    .lodging-services .service-card h4,
    .gifts-thanks .thanks-signature,
    .padrinos-footer .footer-quote p,
    .padrinos-footer .footer-signature,
    #mainNav .logo,
    .footer-monograma {
      font-family: '<?= FONT_PRIMARY ?>', <?= FONT_PRIMARY_FALLBACK ?> !important;
    }

    /* ============================================================
       === 31. TAMAÑOS TIPOGRÁFICOS ===
       ============================================================ */
    h1, .hero h1 { font-size: <?= FONT_SIZE_H1 ?> !important; }
    h2, .section-title { font-size: <?= FONT_SIZE_H2 ?> !important; }
    h3 { font-size: <?= FONT_SIZE_H3 ?> !important; }
    h4 { font-size: <?= FONT_SIZE_H4 ?> !important; }
    body, p, .section-subtitle, .welcome-text p { font-size: <?= FONT_SIZE_BODY ?> !important; }
    .countdown-number { font-size: <?= FONT_SIZE_COUNTDOWN ?> !important; }
    .welcome-quote p { font-size: <?= FONT_SIZE_QUOTE ?> !important; }
    .nav-links a { font-size: <?= FONT_SIZE_NAV ?> !important; }
    .btn, .btn-cal, .btn-vote, .btn-gold, .hero .hero-btn { font-size: <?= FONT_SIZE_BTN ?> !important; }
    .hero p { font-size: <?= FONT_SIZE_HERO_SUB ?> !important; }
    .footer-text, .footer-credits, .thanks-detail, .noticia-fecha { font-size: <?= FONT_SIZE_SMALL ?> !important; }
    .badge, .card-badge, .gift-badge, .noticia-new-badge, .noticias-badge { font-size: <?= FONT_SIZE_XSMALL ?> !important; }

    /* ============================================================
       === 32. BORDES Y ESQUINAS ===
       ============================================================ */
    .lodging-card, .gift-card, .dresscode-card,
    .padrino-card, .timeline-item, .story-moment .moment-content,
    .faq-item, .program-panel .panel-content,
    .hotel-modal .modal-content, .gift-modal .modal-content,
    .dresscode-modal .modal-content,
    .music-vote-wrapper, .faq-noticias,
    .hashtag-display, .countdown-item,
    .lodging-services .service-card {
      border-radius: <?= BORDER_RADIUS_CARD ?> !important;
      overflow: hidden;
    }

    .btn, .btn-cal, .btn-vote, .btn-service, .btn-panel-download,
    .btn-detail, .btn-hotel-detail, .btn-gift-detail,
    .btn-rsvp, .program-tab, .tag-btn, .gifts-tab,
    .social-btn, .hashtag-actions .btn-hashtag,
    .faq-search .btn-search {
      border-radius: <?= BORDER_RADIUS_BTN ?> !important;
    }

    #rsvp .form-group input,
    #rsvp .form-group select,
    #rsvp .form-group textarea,
    .firma-form .form-group input,
    .firma-form .form-group textarea {
      border-radius: <?= BORDER_RADIUS_INPUT ?> !important;
    }

    .badge, .card-badge, .gift-badge, .noticia-new-badge,
    .noticias-badge, .event-dresscode .badge, .dresscode-badge,
    .program-panel .panel-header .panel-badge,
    .dresscode-card .card-visual .card-badge,
    #mainNav .nav-links a .badge,
    .program-tabs .tab-slider {
      border-radius: <?= BORDER_RADIUS_BADGE ?> !important;
    }

    .faq-tags .tag-btn, .gifts-tab {
      border-radius: <?= BORDER_RADIUS_TAG ?> !important;
    }

    .hotel-modal .modal-content,
    .gift-modal .modal-content,
    .dresscode-modal .modal-content {
      border-radius: <?= BORDER_RADIUS_MODAL ?> !important;
    }

    .timeline-map iframe {
      border-radius: <?= BORDER_RADIUS_IMAGE ?> !important;
    }
  </style>
</head>
<body>

  <!-- ===== NAV PREMIUM ===== -->
  <nav id="mainNav" role="navigation" aria-label="<?= htmlspecialchars($NAV_ARIA_NAV, ENT_QUOTES, 'UTF-8') ?>">
    <a href="#hero" class="logo" aria-label="<?= htmlspecialchars($NAV_ARIA_LOGO, ENT_QUOTES, 'UTF-8') ?>">
      <span class="monograma"><?= htmlspecialchars(substr($NOVIA,0,1), ENT_QUOTES, 'UTF-8') ?><?= htmlspecialchars(substr($NOVIO,0,1), ENT_QUOTES, 'UTF-8') ?></span>
      <span class="sep">·</span>
      <span class="nombre"><?= htmlspecialchars($NOVIA, ENT_QUOTES, 'UTF-8') ?> &amp; <?= htmlspecialchars($NOVIO, ENT_QUOTES, 'UTF-8') ?></span>
      <span class="year"><?= htmlspecialchars($ANIO, ENT_QUOTES, 'UTF-8') ?></span>
    </a>
    <ul class="nav-links" id="navLinks" role="menubar">
      <li role="none"><a href="#hero" role="menuitem" class="active"><?= htmlspecialchars($NAV_INICIO, ENT_QUOTES, 'UTF-8') ?></a></li>
      <li role="none"><a href="#bienvenida" role="menuitem"><?= htmlspecialchars($NAV_BIENVENIDA, ENT_QUOTES, 'UTF-8') ?></a></li>
      <li role="none"><a href="#fechas" role="menuitem"><?= htmlspecialchars($NAV_FECHAS, ENT_QUOTES, 'UTF-8') ?></a></li>
      <li role="none"><a href="#rsvp" role="menuitem" class="highlight">
        <?= htmlspecialchars($NAV_RSVP, ENT_QUOTES, 'UTF-8') ?>
        <span class="badge" id="daysBadge"><?= $initialBadgeText ?></span>
      </a></li>
      <li role="none"><a href="#programa" role="menuitem"><?= htmlspecialchars($NAV_PROGRAMA, ENT_QUOTES, 'UTF-8') ?></a></li>
      <li role="none"><a href="#faq" role="menuitem"><?= htmlspecialchars($NAV_GUIA, ENT_QUOTES, 'UTF-8') ?></a></li>
      <li role="none"><a href="#hashtag" role="menuitem"><?= htmlspecialchars($NAV_HASHTAG, ENT_QUOTES, 'UTF-8') ?></a></li>
    </ul>
    <button class="nav-toggle" id="navToggle" aria-label="<?= htmlspecialchars($NAV_ARIA_TOGGLE, ENT_QUOTES, 'UTF-8') ?>" aria-expanded="false">
      <i class="fas fa-bars"></i>
    </button>
    <div class="progress-bar" id="progressBar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
  </nav>

  <!-- ============================================================
       SECCIONES DE LA INVITACIÓN (orden dinámico desde BD)
       ============================================================ -->

  <?php
  // Mapeo de claves de sección a archivos
  $seccion_archivos = [
      'hero'        => 'includes/_hero.php',
      'bienvenida'  => 'includes/_bienvenida.php',
      'fechas'      => 'includes/_fechas.php',
      'rsvp'        => 'includes/_rsvp.php',
      'dresscode'   => 'includes/_dresscode.php',
      'regalos'     => 'includes/_regalos.php',
      'historia'    => 'includes/_historia.php',
      'rincon'      => 'includes/_rincon.php',
      'programa'    => 'includes/_programa.php',
      'musica'      => 'includes/_musica.php',
      'alojamiento' => 'includes/_alojamiento.php',
      'faq'         => 'includes/_faq.php',
      'firmas'      => 'includes/_firmas.php',
      'hashtag'     => 'includes/_hashtag.php',
      'thanks'      => 'includes/_thanks.php'
  ];

  // Recorrer las secciones activas en el orden de la BD
  foreach ($SECCIONES_ACTIVAS as $clave) {
      if (isset($seccion_archivos[$clave])) {
          include $seccion_archivos[$clave];
      }
  }
  ?>

  <!-- ============================================================
       FOOTER (siempre visible)
       ============================================================ -->
  <footer id="mainFooter" role="contentinfo">
    <div class="footer-container">
      <div class="footer-ornament">
        <span class="line"></span>
        <span class="diamond">◆</span>
        <span class="line"></span>
      </div>
      
      <div class="footer-content">
        <div class="footer-brand">
          <span class="footer-monograma"><?= htmlspecialchars(substr($NOVIA,0,1), ENT_QUOTES, 'UTF-8') ?><?= htmlspecialchars(substr($NOVIO,0,1), ENT_QUOTES, 'UTF-8') ?></span>
          <span class="footer-names"><?= htmlspecialchars($NOVIA, ENT_QUOTES, 'UTF-8') ?> &amp; <?= htmlspecialchars($NOVIO, ENT_QUOTES, 'UTF-8') ?></span>
          <span class="footer-year"><?= htmlspecialchars($ANIO, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        
        <div class="footer-social">
          <a href="<?= SOCIAL_INSTAGRAM ?>" class="social-link" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
          <a href="<?= SOCIAL_FACEBOOK ?>" class="social-link" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
          <a href="<?= SOCIAL_PINTEREST ?>" class="social-link" aria-label="Pinterest" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest-p"></i></a>
          <a href="<?= SOCIAL_YOUTUBE ?>" class="social-link" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
        </div>
        
        <div class="footer-copy">
          <p class="footer-text">© <?= htmlspecialchars($ANIO, ENT_QUOTES, 'UTF-8') ?> <span class="gold"><?= htmlspecialchars($NOVIA, ENT_QUOTES, 'UTF-8') ?> &amp; <?= htmlspecialchars($NOVIO, ENT_QUOTES, 'UTF-8') ?></span> · Experiencia premium multidía</p>
          <p class="footer-credits">Diseño cinematográfico · Tipografía de alto contraste · Acabados foil digital</p>
        </div>
        
        <a href="#hero" class="footer-backtop" aria-label="Volver arriba">
          <i class="fas fa-chevron-up"></i>
          <span>Volver arriba</span>
        </a>
      </div>
    </div>
  </footer>

  <!-- ===== INYECCIÓN DE VARIABLES PHP A JAVASCRIPT ===== -->
  <script>
    window.WEDDING_DATE = '<?= $WEDDING_DATE_ISO ?>';
    window.BADGE_CLOSED = '<?= htmlspecialchars($BADGE_CLOSED, ENT_QUOTES, 'UTF-8') ?>';
    window.BADGE_TODAY  = '<?= htmlspecialchars($BADGE_TODAY, ENT_QUOTES, 'UTF-8') ?>';
    window.BADGE_PAST   = '<?= htmlspecialchars($BADGE_PAST, ENT_QUOTES, 'UTF-8') ?>';
    window.NOVIA        = '<?= htmlspecialchars($NOVIA, ENT_QUOTES, 'UTF-8') ?>';
    window.NOVIO        = '<?= htmlspecialchars($NOVIO, ENT_QUOTES, 'UTF-8') ?>';
    window.CIUDAD       = '<?= htmlspecialchars($CIUDAD, ENT_QUOTES, 'UTF-8') ?>';
    window.TEXTO_COMPARTIR = '<?= htmlspecialchars($TEXTO_COMPARTIR, ENT_QUOTES, 'UTF-8') ?>';
  </script>

  <!-- ===== JAVASCRIPT MINIFICADO ===== -->
  <script src="assets/js/main.min.js"></script>
</body>
</html>
<?php
// header.php - Cabecera y sidebar del panel (Versión 3.0 - con componentes)
if (!isset($page_title)) $page_title = 'Panel de Administración';
$admin_user = $_SESSION['admin_user'] ?? 'Admin';
$admin_initial = strtoupper(substr($admin_user, 0, 1));

// Cargar configuración global
require_once 'config/global.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> · Boda Admin</title>
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Admin CSS -->
    <link rel="stylesheet" href="assets/css/admin.css">
    
    <!-- Componentes CSS (reutilizables) -->
    <link rel="stylesheet" href="assets/css/components.css">
    
    <!-- ===== QUILL.JS (Editor WYSIWYG) ===== -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    
    <!-- ===== SORTABLEJS (Drag & Drop) ===== -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    
    <style>
        /* Ajustes mínimos de Tailwind para no romper el layout */
        .sidebar { width: 260px; flex-shrink: 0; }
        .sidebar-collapsed { width: 72px; }
        .sidebar-collapsed .nav-label { display: none; }
        .sidebar-collapsed .brand .logo-text { display: none; }
        .sidebar-collapsed .profile .user-info { display: none; }
        .sidebar-collapsed .profile .logout-btn { display: none; }
        .sidebar-collapsed .nav-section-title { display: none; }
        .sidebar-collapsed .nav-badge { display: none; }
        
        .sidebar, .sidebar .brand, .sidebar .nav-item, .sidebar .profile {
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* ===== ESTILOS BASE PARA QUILL (Fondo oscuro) ===== */
        .ql-toolbar.ql-snow {
            background: #1e1e24;
            border-color: rgba(212, 175, 55, 0.15);
            border-radius: 8px 8px 0 0;
            border-bottom: none;
        }
        .ql-toolbar.ql-snow .ql-stroke {
            stroke: #c8c2bc;
        }
        .ql-toolbar.ql-snow .ql-fill {
            fill: #c8c2bc;
        }
        .ql-toolbar.ql-snow .ql-picker {
            color: #c8c2bc;
        }
        .ql-toolbar.ql-snow .ql-picker-options {
            background: #1e1e24;
            border-color: rgba(212, 175, 55, 0.15);
        }
        .ql-toolbar.ql-snow .ql-picker-item:hover {
            color: #d4af37;
        }
        .ql-container.ql-snow {
            border-color: rgba(212, 175, 55, 0.15);
            border-radius: 0 0 8px 8px;
            background: rgba(255, 255, 255, 0.03);
            min-height: 120px;
            font-family: 'Inter', sans-serif;
            color: #f5f0eb;
        }
        .ql-container.ql-snow .ql-editor {
            min-height: 120px;
            color: #f5f0eb;
        }
        .ql-container.ql-snow .ql-editor strong {
            color: #d4af37;
        }
        .ql-container.ql-snow .ql-editor .gold {
            color: #d4af37;
            font-weight: 600;
        }
        .ql-container.ql-snow .ql-editor a {
            color: #d4af37;
            text-decoration: underline;
        }
        .ql-container.ql-snow .ql-editor ul, 
        .ql-container.ql-snow .ql-editor ol {
            padding-left: 1.5rem;
        }
        .ql-container.ql-snow .ql-editor blockquote {
            border-left: 3px solid #d4af37;
            padding-left: 1rem;
            color: #c8c2bc;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="flex h-screen">
    
    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <div class="brand">
            <span class="logo-icon">◆</span>
            <span class="logo-text">Boda <span>Admin</span></span>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Principal</div>
                <a href="dashboard.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span class="nav-label">Dashboard</span>
                </a>
                <a href="sections.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'sections.php' ? 'active' : '' ?>">
                    <i class="fas fa-layer-group"></i>
                    <span class="nav-label">Secciones</span>
                    <span class="nav-badge">15</span>
                </a>
                <a href="config-general.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'config-general.php' ? 'active' : '' ?>">
                    <i class="fas fa-sliders-h"></i>
                    <span class="nav-label">Configuración</span>
                </a>
            </div>
            
            <div class="nav-section">
                <div class="nav-section-title">Contenido</div>
                <a href="hotels.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'hotels.php' ? 'active' : '' ?>">
                    <i class="fas fa-hotel"></i>
                    <span class="nav-label">Hoteles</span>
                </a>
                <a href="gifts.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'gifts.php' ? 'active' : '' ?>">
                    <i class="fas fa-gift"></i>
                    <span class="nav-label">Regalos</span>
                </a>
                <a href="faq.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'faq.php' ? 'active' : '' ?>">
                    <i class="fas fa-question-circle"></i>
                    <span class="nav-label">FAQ</span>
                </a>
                <a href="program.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'program.php' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="nav-label">Programa</span>
                </a>
                <a href="menu.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : '' ?>">
                    <i class="fas fa-utensils"></i>
                    <span class="nav-label">Menú</span>
                </a>
                <a href="music.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'music.php' ? 'active' : '' ?>">
                    <i class="fas fa-music"></i>
                    <span class="nav-label">Música</span>
                </a>
                <a href="dresscode.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'dresscode.php' ? 'active' : '' ?>">
                    <i class="fas fa-tshirt"></i>
                    <span class="nav-label">Dress Code</span>
                </a>
                <a href="story.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'story.php' ? 'active' : '' ?>">
                    <i class="fas fa-history"></i>
                    <span class="nav-label">Historia</span>
                </a>
                <a href="news.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : '' ?>">
                    <i class="fas fa-newspaper"></i>
                    <span class="nav-label">Noticias</span>
                </a>
                <a href="curiosidades.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'curiosidades.php' ? 'active' : '' ?>">
                    <i class="fas fa-star"></i>
                    <span class="nav-label">Curiosidades</span>
                </a>
            </div>
        </nav>
        
        <div class="sidebar-footer">
            <div class="profile">
                <div class="avatar"><?= $admin_initial ?></div>
                <div class="user-info">
                    <div class="name"><?= htmlspecialchars($admin_user) ?></div>
                    <div class="role">Administrador</div>
                </div>
                <a href="logout.php" class="logout-btn" title="Cerrar sesión">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </aside>
    
    <!-- ===== CONTENIDO PRINCIPAL ===== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- ===== TOPBAR ===== -->
        <header class="topbar">
            <div class="left">
                <button class="hamburger" id="hamburger" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="greeting">
                    <?php
                    $hour = date('H');
                    if ($hour < 12) $saludo = 'Buenos días';
                    elseif ($hour < 18) $saludo = 'Buenas tardes';
                    else $saludo = 'Buenas noches';
                    ?>
                    <?= $saludo ?>, <strong><?= htmlspecialchars($admin_user) ?></strong> <span style="font-size:1.1rem;">👋</span>
                </span>
            </div>
            <div class="right">
                <button class="search-toggle" aria-label="Buscar">
                    <i class="fas fa-search"></i>
                </button>
                <button class="notification-bell" aria-label="Notificaciones">
                    <i class="fas fa-bell"></i>
                    <span class="dot"></span>
                </button>
            </div>
        </header>
        
        <!-- ===== MAIN CONTENT ===== -->
        <main class="flex-1 overflow-y-auto p-4 md:p-6">
            
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="mb-4 p-3 rounded-lg <?= $_SESSION['flash_type'] == 'success' ? 'bg-green-900/30 border border-green-800/30 text-green-300' : 'bg-red-900/30 border border-red-800/30 text-red-300' ?>">
                    <?= htmlspecialchars($_SESSION['flash']) ?>
                </div>
                <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
            <?php endif; ?>
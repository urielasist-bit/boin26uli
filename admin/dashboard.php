<?php
// dashboard.php - Panel principal (Versión 2.0)
$page_title = 'Dashboard';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// ============================================================
// ESTADÍSTICAS
// ============================================================
$stats = [
    'hoteles' => $pdo->query("SELECT COUNT(*) FROM hoteles")->fetchColumn(),
    'regalos' => $pdo->query("SELECT COUNT(*) FROM regalos")->fetchColumn(),
    'faq' => $pdo->query("SELECT COUNT(*) FROM faq_items")->fetchColumn(),
    'canciones' => $pdo->query("SELECT COUNT(*) FROM canciones")->fetchColumn(),
    'noticias' => $pdo->query("SELECT COUNT(*) FROM noticias")->fetchColumn(),
    'curiosidades' => $pdo->query("SELECT COUNT(*) FROM curiosidades")->fetchColumn(),
    'secciones_activas' => $pdo->query("SELECT COUNT(*) FROM secciones WHERE activa = 1")->fetchColumn(),
    'total_secciones' => $pdo->query("SELECT COUNT(*) FROM secciones")->fetchColumn(),
];

// Votos totales de música
$total_votos = $pdo->query("SELECT SUM(votos) FROM canciones")->fetchColumn() ?: 0;

// Últimas noticias (para actividad reciente)
$stmt = $pdo->query("SELECT texto, fecha FROM noticias ORDER BY fecha DESC LIMIT 3");
$noticias_recientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<!-- ============================================================ -->
<!-- FILA DE WIDGETS -->
<!-- ============================================================ -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="widget">
        <div class="icon"><i class="fas fa-hotel"></i></div>
        <div class="value"><?= $stats['hoteles'] ?></div>
        <div class="label">Hoteles</div>
        <span class="trend up"><i class="fas fa-arrow-up"></i> <?= $stats['hoteles'] > 0 ? 'Disponibles' : 'Sin hoteles' ?></span>
    </div>
    <div class="widget">
        <div class="icon"><i class="fas fa-gift"></i></div>
        <div class="value"><?= $stats['regalos'] ?></div>
        <div class="label">Regalos</div>
        <span class="trend up"><i class="fas fa-arrow-up"></i> <?= $stats['regalos'] ?> opciones</span>
    </div>
    <div class="widget">
        <div class="icon"><i class="fas fa-music"></i></div>
        <div class="value"><?= $total_votos ?></div>
        <div class="label">Votos en música</div>
        <span class="trend neutral"><i class="fas fa-circle"></i> <?= $stats['canciones'] ?> canciones</span>
    </div>
    <div class="widget">
        <div class="icon"><i class="fas fa-layer-group"></i></div>
        <div class="value"><?= $stats['secciones_activas'] ?>/<?= $stats['total_secciones'] ?></div>
        <div class="label">Secciones activas</div>
        <span class="trend <?= $stats['secciones_activas'] == $stats['total_secciones'] ? 'up' : ($stats['secciones_activas'] > 0 ? 'neutral' : 'down') ?>">
            <?php if ($stats['secciones_activas'] == $stats['total_secciones']): ?>
                <i class="fas fa-check-circle"></i> Todas activas
            <?php elseif ($stats['secciones_activas'] > 0): ?>
                <i class="fas fa-circle"></i> <?= $stats['secciones_activas'] ?> activas
            <?php else: ?>
                <i class="fas fa-exclamation-circle"></i> Ninguna activa
            <?php endif; ?>
        </span>
    </div>
</div>

<!-- ============================================================ -->
<!-- FILA DE ACCESOS RÁPIDOS Y ACTIVIDAD RECIENTE -->
<!-- ============================================================ -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Columna 1: Accesos rápidos -->
    <div class="lg:col-span-2">
        <div class="card-glass">
            <h3 class="text-lg font-semibold text-white mb-4">
                <i class="fas fa-bolt text-[#d4af37] mr-2"></i> Accesos rápidos
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <a href="hotels.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-hotel text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Hoteles</span>
                </a>
                <a href="gifts.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-gift text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Regalos</span>
                </a>
                <a href="faq.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-question-circle text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">FAQ</span>
                </a>
                <a href="program.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-calendar-alt text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Programa</span>
                </a>
                <a href="menu.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-utensils text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Menú</span>
                </a>
                <a href="sections.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-layer-group text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Secciones</span>
                </a>
                <a href="config-general.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-sliders-h text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Configuración</span>
                </a>
                <a href="news.php" class="flex items-center gap-3 p-3 rounded-lg bg-[rgba(255,255,255,0.02)] hover:bg-[rgba(212,175,55,0.06)] border border-[rgba(212,175,55,0.04)] hover:border-[rgba(212,175,55,0.15)] transition-all group">
                    <i class="fas fa-newspaper text-[#d4af37] text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm text-gray-300 group-hover:text-white">Noticias</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Columna 2: Actividad reciente -->
    <div class="lg:col-span-1">
        <div class="card-glass">
            <h3 class="text-lg font-semibold text-white mb-4">
                <i class="fas fa-clock text-[#d4af37] mr-2"></i> Novedades
            </h3>
            <?php if (empty($noticias_recientes)): ?>
                <div class="text-center py-6 text-gray-400 text-sm">
                    <i class="fas fa-inbox text-2xl block mb-2 opacity-30"></i>
                    No hay novedades recientes
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($noticias_recientes as $noticia): ?>
                        <div class="flex items-start gap-3 p-2 rounded-lg hover:bg-[rgba(255,255,255,0.02)] transition">
                            <span class="text-[#d4af37] text-xs mt-1"><i class="fas fa-circle"></i></span>
                            <div>
                                <p class="text-sm text-gray-300 line-clamp-2"><?= htmlspecialchars($noticia['texto']) ?></p>
                                <span class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($noticia['fecha'])) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <a href="news.php" class="block text-center text-xs text-[#d4af37] hover:text-[#e8c84a] transition mt-3">
                Ver todas las noticias <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- RESTO DE SECCIONES (si hay algo extra) -->
<!-- ============================================================ -->
<div class="mt-6 text-center">
    <p class="text-xs text-gray-600">
        <i class="fas fa-gem text-[#d4af37]"></i>
        Panel de administración · Gestión completa del contenido de la boda
    </p>
</div>

<?php include 'includes/footer.php'; ?>
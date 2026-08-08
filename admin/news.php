<?php
// news.php - Gestión de noticias (Versión Premium Ultra Amigable)
$page_title = 'Noticias';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// Obtener noticias ordenadas por fecha descendente
$stmt = $pdo->query("SELECT * FROM noticias ORDER BY fecha DESC, id DESC");
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS
// ============================================================
$total_noticias = count($noticias);
$recientes = 0;
$fecha_mas_antigua = null;
$fecha_hoy = date('Y-m-d');

foreach ($noticias as $n) {
    $fecha = $n['fecha'];
    if (strtotime($fecha) > strtotime('-7 days')) {
        $recientes++;
    }
    if ($fecha_mas_antigua === null || $fecha < $fecha_mas_antigua) {
        $fecha_mas_antigua = $fecha;
    }
}

// Promedio de noticias por mes (solo si hay noticias)
$promedio_mensual = 0;
if ($total_noticias > 0) {
    // Obtener el primer y último mes
    $stmt2 = $pdo->query("SELECT MIN(fecha) as min_fecha, MAX(fecha) as max_fecha FROM noticias");
    $row = $stmt2->fetch(PDO::FETCH_ASSOC);
    if ($row['min_fecha'] && $row['max_fecha']) {
        $min = new DateTime($row['min_fecha']);
        $max = new DateTime($row['max_fecha']);
        $diff = $min->diff($max);
        $meses = ($diff->y * 12) + $diff->m + 1; // +1 para incluir el mes actual
        $promedio_mensual = $meses > 0 ? round($total_noticias / $meses, 1) : $total_noticias;
    } else {
        $promedio_mensual = $total_noticias;
    }
}

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA NOTICIAS (Ultra Amigable)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-news {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-news {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-news:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-news .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-news .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-news .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-news .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-news .stat-sub .gold { color: #d4af37; }
.stat-card-news .stat-sub .success { color: #27ae60; }

/* --- Tarjetas de noticias --- */
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}
.news-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.news-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.news-card .news-card-header {
    padding: 0.8rem 1.5rem 0.5rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255,255,255,0.03);
}
.news-card .news-card-header .news-date {
    font-size: 0.85rem;
    color: #8a8580;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}
.news-card .news-card-header .news-date i {
    color: rgba(212,175,55,0.3);
    font-size: 0.7rem;
}
.news-card .news-card-header .news-badge {
    font-size: 0.55rem;
    padding: 0.15rem 0.7rem;
    border-radius: 50px;
    background: #d4af37;
    color: #0a0a0a;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.news-card .news-card-header .news-badge.reciente {
    background: #27ae60;
    color: #fff;
}
.news-card .news-card-body {
    padding: 0.8rem 1.5rem 1rem 1.5rem;
    flex: 1;
}
.news-card .news-card-body .news-texto {
    font-size: 0.95rem;
    color: #c8c2bc;
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.news-card .news-card-body .news-texto strong {
    color: #d4af37;
}
.news-card .news-card-body .news-texto a {
    color: #d4af37;
    text-decoration: underline;
}
.news-card .news-card-actions {
    display: flex;
    gap: 0.3rem;
    justify-content: flex-end;
    padding: 0.6rem 1.2rem 1rem 1.2rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.news-card:hover .news-card-actions {
    opacity: 1;
}
.news-card .news-card-actions .btn-action {
    padding: 0.3rem 0.8rem;
    font-size: 0.65rem;
    border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.06);
    background: rgba(255,255,255,0.02);
    color: #8a8580;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-family: 'Inter', sans-serif;
}
.news-card .news-card-actions .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.news-card .news-card-actions .btn-action.danger:hover {
    border-color: rgba(231,76,60,0.2);
    color: #e74c3c;
    background: rgba(231,76,60,0.04);
}

/* ===== TABLA PREMIUM ===== */
.table-wrap {
    background: #1a1a1a;
    border: 1px solid rgba(212, 175, 55, 0.06);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}
.table-premium { width:100%; border-collapse:separate; border-spacing:0; }
.table-premium thead th { background:rgba(212,175,55,0.04); color:#d4af37; font-weight:500; font-size:0.65rem; text-transform:uppercase; letter-spacing:0.08em; padding:0.75rem 1rem; text-align:left; border-bottom:2px solid rgba(212,175,55,0.08); }
.table-premium tbody tr { background:rgba(255,255,255,0.01); border-radius:12px; transition:all 0.3s cubic-bezier(0.22,1,0.36,1); }
.table-premium tbody tr:hover { background:rgba(255,255,255,0.03); box-shadow:0 4px 20px rgba(0,0,0,0.2); transform:scale(1.002); }
.table-premium tbody td { padding:0.8rem 1rem; border-bottom:1px solid rgba(255,255,255,0.03); font-size:0.85rem; color:#c8c2bc; vertical-align:middle; }
.table-premium tbody td:first-child { border-radius:12px 0 0 12px; }
.table-premium tbody td:last-child { border-radius:0 12px 12px 0; }
.table-premium .badge-status { display:inline-flex; align-items:center; gap:0.3rem; padding:0.15rem 0.7rem; border-radius:50px; font-size:0.6rem; font-weight:500; text-transform:uppercase; letter-spacing:0.04em; border:1px solid; }
.table-premium .badge-status .dot { width:6px; height:6px; border-radius:50%; display:inline-block; }
.table-premium .badge-status.gold { border-color:rgba(212,175,55,0.2); color:#d4af37; background:rgba(212,175,55,0.08); }
.table-premium .badge-status.success { border-color:rgba(39,174,96,0.2); color:#27ae60; background:rgba(39,174,96,0.08); }

/* ============================================================
   MODAL ULTRA AMIGABLE (SIN PESTAÑAS)
   ============================================================ */
#newsModal .modal-content {
    max-width: 900px;
    padding: 0;
    overflow: hidden;
    border-radius: 20px;
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    background: #1a1a1a;
}
.modal-header-premium {
    padding: 1rem 2rem;
    border-bottom: 1px solid rgba(212, 175, 55, 0.06);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
    background: #1a1a1a;
}
.modal-header-premium h3 {
    font-size: 1.2rem;
    font-weight: 600;
    color: #f5f0eb;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.modal-header-premium h3 i { color: #d4af37; }
.modal-header-premium .header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.modal-header-premium .status-badge {
    font-size: 0.6rem;
    padding: 0.2rem 0.8rem;
    border-radius: 50px;
    background: rgba(39,174,96,0.12);
    color: #27ae60;
    border: 1px solid rgba(39,174,96,0.15);
    display: flex;
    align-items: center;
    gap: 0.3rem;
}
.modal-body-flex {
    display: flex;
    flex: 1;
    overflow: hidden;
    background: #0f0f13;
}
.modal-form-col {
    flex: 1.5;
    padding: 1.5rem 2rem;
    overflow-y: auto;
    background: #1a1a1a;
    min-width: 320px;
}
.modal-preview-col {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
    background: #0f0f13;
    display: flex;
    align-items: center;
    justify-content: center;
    border-left: 1px solid rgba(212, 175, 55, 0.04);
    min-width: 280px;
}
.modal-footer-premium {
    padding: 0.8rem 2rem;
    border-top: 1px solid rgba(212, 175, 55, 0.06);
    display: flex;
    justify-content: flex-end;
    gap: 0.8rem;
    flex-shrink: 0;
    background: #1a1a1a;
    flex-wrap: wrap;
}

/* --- Campos de formulario --- */
.form-group { margin-bottom: 1.2rem; }
.form-group label {
    display: block;
    font-size: 0.75rem;
    font-weight: 500;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.3rem;
}
.form-group .required { color: #e74c3c; margin-left: 0.2rem; }
.form-control {
    width: 100%;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(212,175,55,0.08);
    color: #f5f0eb;
    border-radius: 8px;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    font-family: inherit;
}
.form-control:focus {
    outline: none;
    border-color: #d4af37;
    box-shadow: 0 0 0 4px rgba(212,175,55,0.06);
    background: rgba(255,255,255,0.05);
}
.form-control.is-valid { border-color: #27ae60; }
.form-control.is-invalid { border-color: #e74c3c; }

/* --- Editor Quill --- */
.quill-wrapper .ql-toolbar.ql-snow {
    background: rgba(255,255,255,0.02);
    border-color: rgba(212,175,55,0.08);
    border-radius: 8px 8px 0 0;
    border-bottom: none;
}
.quill-wrapper .ql-container.ql-snow {
    border-color: rgba(212,175,55,0.08);
    border-radius: 0 0 8px 8px;
    background: rgba(255,255,255,0.02);
    min-height: 120px;
    font-family: 'Inter', sans-serif;
    color: #f5f0eb;
}
.quill-wrapper .ql-container.ql-snow .ql-editor {
    min-height: 120px;
    color: #f5f0eb;
}
.quill-wrapper .ql-container.ql-snow .ql-editor strong {
    color: #d4af37;
}
.quill-wrapper .ql-container.ql-snow .ql-editor a {
    color: #d4af37;
    text-decoration: underline;
}
.quill-wrapper .ql-container.ql-snow .ql-editor ul,
.quill-wrapper .ql-container.ql-snow .ql-editor ol {
    padding-left: 1.5rem;
}
.quill-wrapper .ql-container.ql-snow .ql-editor blockquote {
    border-left: 3px solid #d4af37;
    padding-left: 1rem;
    color: #8a8580;
    font-style: italic;
}

/* --- Preview en vivo --- */
.preview-wrapper { width:100%; max-width:400px; }
.preview-news-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s ease;
}
.preview-news-card .preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}
.preview-news-card .preview-header .preview-date {
    font-size: 0.8rem;
    color: #8a8580;
}
.preview-news-card .preview-header .preview-date i {
    color: rgba(212,175,55,0.3);
    margin-right: 0.3rem;
}
.preview-news-card .preview-header .preview-badge {
    font-size: 0.55rem;
    padding: 0.1rem 0.6rem;
    border-radius: 50px;
    background: #d4af37;
    color: #0a0a0a;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.preview-news-card .preview-header .preview-badge.reciente {
    background: #27ae60;
    color: #fff;
}
.preview-news-card .preview-texto {
    font-size: 0.95rem;
    color: #c8c2bc;
    line-height: 1.6;
}
.preview-news-card .preview-texto strong {
    color: #d4af37;
}
.preview-news-card .preview-texto a {
    color: #d4af37;
    text-decoration: underline;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .modal-body-flex { flex-direction:column-reverse; overflow-y:auto; max-height:70vh; }
    .modal-form-col { border-right:none; border-top:1px solid rgba(212,175,55,0.04); padding:1.2rem; max-height:60vh; overflow-y:auto; }
    .modal-preview-col { padding:1.2rem; border-left:none; border-bottom:1px solid rgba(212,175,55,0.04); min-height:200px; }
    .preview-wrapper { max-width:100%; }
    .stats-grid-news { grid-template-columns:1fr 1fr; }
    .news-grid { grid-template-columns:1fr; }
    .news-card .news-card-actions { opacity:1; }
}
@media (max-width: 480px) {
    .stats-grid-news { grid-template-columns:1fr; }
    .modal-header-premium .status-badge { display:none; }
    .modal-form-col { padding:1rem; }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA Y ESTADÍSTICAS -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-newspaper text-[#d4af37]"></i> Noticias
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona las actualizaciones y novedades de la boda.</p>
    </div>
    <button onclick="openNewsModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nueva noticia
    </button>
</div>

<!-- ===== ESTADÍSTICAS (4 tarjetas) ===== -->
<div class="stats-grid-news">
    <div class="stat-card-news">
        <span class="stat-icon"><i class="fas fa-newspaper"></i></span>
        <div class="stat-number"><?= $total_noticias ?></div>
        <div class="stat-label">Total noticias</div>
        <div class="stat-sub"><?= $total_noticias > 0 ? 'Publicadas' : 'Sin noticias aún' ?></div>
    </div>
    <div class="stat-card-news">
        <span class="stat-icon"><i class="fas fa-clock"></i></span>
        <div class="stat-number"><?= $recientes ?></div>
        <div class="stat-label">Noticias recientes</div>
        <div class="stat-sub"><?= $recientes > 0 ? 'Últimos 7 días' : 'Ninguna reciente' ?></div>
    </div>
    <div class="stat-card-news">
        <span class="stat-icon"><i class="fas fa-calendar-alt"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $fecha_mas_antigua ? date('d/m/Y', strtotime($fecha_mas_antigua)) : '—' ?>
        </div>
        <div class="stat-label">Noticia más antigua</div>
        <div class="stat-sub">
            <?= $fecha_mas_antigua ? 'Primera noticia' : 'Sin noticias' ?>
        </div>
    </div>
    <div class="stat-card-news">
        <span class="stat-icon"><i class="fas fa-chart-line"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $promedio_mensual ?>
        </div>
        <div class="stat-label">Promedio mensual</div>
        <div class="stat-sub">
            <?= $total_noticias > 0 ? 'Noticias por mes' : 'Sin datos' ?>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- BARRA DE HERRAMIENTAS (buscador + filtro) -->
<!-- ============================================================ -->
<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">
    <div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">
        <i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>
        <input type="text" id="searchInput" placeholder="Buscar en las noticias..." oninput="filterNews()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="filter-wrapper" style="display:flex; align-items:center; gap:0.5rem;">
        <i class="fas fa-filter text-gray-500 text-xs"></i>
        <select id="filterType" onchange="filterNews()" style="background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.45rem 0.8rem; color:#c8c2bc; font-size:0.75rem; cursor:pointer; font-family:inherit;">
            <option value="all">Todas</option>
            <option value="recientes">Solo recientes</option>
            <option value="antiguas">Solo antiguas</option>
        </select>
    </div>
    <div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">
        <button class="active" id="viewCards" onclick="setView('cards')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-th-large"></i> Tarjetas
        </button>
        <button id="viewTable" onclick="setView('table')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-list"></i> Tabla
        </button>
    </div>
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_noticias ?> noticias</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS -->
<!-- ============================================================ -->
<div id="newsContainer">
    <div class="news-grid" id="newsGrid">
        <?php if (empty($noticias)): ?>
            <div class="text-center py-12 text-gray-400" style="grid-column: 1 / -1;">
                <i class="fas fa-newspaper text-4xl block mb-3 opacity-20"></i>
                No hay noticias aún. <button onclick="openNewsModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
            </div>
        <?php else: ?>
            <?php foreach ($noticias as $n): 
                $esReciente = (strtotime($n['fecha']) > strtotime('-7 days'));
                $fechaFormateada = date('d/m/Y', strtotime($n['fecha']));
            ?>
            <div class="news-card" data-id="<?= $n['id'] ?>" data-texto="<?= strtolower(htmlspecialchars(strip_tags($n['texto']))) ?>" data-fecha="<?= $n['fecha'] ?>" data-reciente="<?= $esReciente ? '1' : '0' ?>">
                <div class="news-card-header">
                    <span class="news-date"><i class="fas fa-calendar-alt"></i> <?= $fechaFormateada ?></span>
                    <?php if ($esReciente): ?>
                        <span class="news-badge reciente">¡Nuevo!</span>
                    <?php endif; ?>
                </div>
                <div class="news-card-body">
                    <div class="news-texto"><?= strip_tags($n['texto']) ?></div>
                </div>
                <div class="news-card-actions">
                    <button class="btn-action" onclick="editNews(<?= $n['id'] ?>)"><i class="fas fa-edit"></i> Editar</button>
                    <button class="btn-action danger" onclick="deleteNews(<?= $n['id'] ?>)"><i class="fas fa-trash"></i> Eliminar</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA (mejorada) -->
<!-- ============================================================ -->
<div id="newsTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Fecha</th>
                    <th>Texto</th>
                    <th style="text-align:center;">Reciente</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($noticias)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-400">
                            <i class="fas fa-newspaper text-4xl block mb-3 opacity-20"></i>
                            No hay noticias aún. <button onclick="openNewsModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($noticias as $n): 
                        $esReciente = (strtotime($n['fecha']) > strtotime('-7 days'));
                        $fechaFormateada = date('d/m/Y', strtotime($n['fecha']));
                    ?>
                    <tr id="row-<?= $n['id'] ?>" class="group" data-id="<?= $n['id'] ?>" data-texto="<?= strtolower(htmlspecialchars(strip_tags($n['texto']))) ?>" data-fecha="<?= $n['fecha'] ?>" data-reciente="<?= $esReciente ? '1' : '0' ?>">
                        <td class="text-gray-500 text-sm"><?= $n['id'] ?></td>
                        <td><span class="text-white"><?= $fechaFormateada ?></span></td>
                        <td class="text-gray-300"><?= htmlspecialchars(strip_tags($n['texto'])) ?></td>
                        <td style="text-align:center;">
                            <?php if ($esReciente): ?>
                                <span class="badge-status success"><span class="dot"></span> Nuevo</span>
                            <?php else: ?>
                                <span class="text-gray-500 text-xs">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition">
                                <button onclick="editNews(<?= $n['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteNews(<?= $n['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL ULTRA AMIGABLE (SIN PESTAÑAS) -->
<!-- ============================================================ -->
<div id="newsModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-newspaper"></i> Nueva noticia</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('newsModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_news.php" id="newsForm" novalidate>
                    <input type="hidden" name="id" id="newsId" value="0">
                    
                    <!-- FECHA -->
                    <div class="form-group">
                        <label for="fecha">Fecha <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Selecciona la fecha de publicación. Las noticias con menos de 7 días se marcarán como "Nuevo".</span>
                            </span>
                        </label>
                        <input type="date" id="fecha" name="fecha" class="form-control" required value="<?= date('Y-m-d') ?>" oninput="updatePreview(); validateField(this);">
                    </div>
                    
                    <!-- TEXTO (Quill) -->
                    <div class="form-group quill-wrapper">
                        <label for="editor_texto">Texto <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Escribe el contenido de la noticia. Puedes darle formato con negrita, cursiva, enlaces o listas. Ej: "¡Ya tenemos el menú definitivo! Pronto lo publicaremos."</span>
                            </span>
                        </label>
                        <div id="editor_texto" class="quill-editor" data-placeholder="Escribe la noticia..."></div>
                        <input type="hidden" id="editor_texto_hidden" name="texto" value="">
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-news-card" id="previewCard">
                        <div class="preview-header">
                            <span class="preview-date" id="previewFecha"><i class="fas fa-calendar-alt"></i> <?= date('d/m/Y') ?></span>
                            <span class="preview-badge" id="previewBadge">¡Nuevo!</span>
                        </div>
                        <div class="preview-texto" id="previewTexto">El texto de la noticia aparecerá aquí.</div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en la sección de noticias
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('newsModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitNewsAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitNews()" class="btn btn-gold" id="saveBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ news.php cargado (versión ultra amigable)');

// ============================================================
// PREVIEW EN VIVO
// ============================================================
function updatePreview() {
    var fecha = document.getElementById('fecha').value || '<?= date('Y-m-d') ?>';
    var texto = document.getElementById('editor_texto_hidden').value || 'El texto de la noticia aparecerá aquí.';
    
    // Formatear fecha
    var fechaObj = new Date(fecha + 'T00:00:00');
    var fechaFormateada = fechaObj.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
    
    document.getElementById('previewFecha').innerHTML = '<i class="fas fa-calendar-alt"></i> ' + fechaFormateada;
    document.getElementById('previewTexto').innerHTML = texto;
    
    // Badge "Nuevo" si es reciente (menos de 7 días desde hoy)
    var hoy = new Date();
    hoy.setHours(0,0,0,0);
    var diffDays = Math.floor((hoy - fechaObj) / (1000 * 60 * 60 * 24));
    var badge = document.getElementById('previewBadge');
    if (diffDays >= 0 && diffDays <= 7) {
        badge.style.display = 'inline-block';
        badge.textContent = '¡Nuevo!';
        badge.className = 'preview-badge reciente';
    } else {
        badge.style.display = 'none';
    }
}

// ============================================================
// VALIDACIÓN
// ============================================================
function validateField(input) {
    if (input.value.trim() === '') {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        return false;
    } else {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        return true;
    }
}

// ============================================================
// MODAL - ABRIR / EDITAR
// ============================================================
function openNewsModal(id) {
    var modal = document.getElementById('newsModal');
    if (id) {
        editNews(id);
        return;
    }
    document.getElementById('newsForm').reset();
    document.getElementById('newsId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-newspaper"></i> Nueva noticia';
    document.getElementById('fecha').value = '<?= date('Y-m-d') ?>';
    var quill = document.querySelector('#editor_texto')._quill;
    if (quill) quill.root.innerHTML = '';
    document.getElementById('editor_texto_hidden').value = '';
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-valid', 'is-invalid'));
    updatePreview();
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('open');
            document.body.style.overflow = '';
        }
    });
});

function editNews(id) {
    fetch('actions/get_news.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var n = data.data;
                document.getElementById('newsId').value = n.id;
                document.getElementById('fecha').value = n.fecha;
                var hiddenInput = document.getElementById('editor_texto_hidden');
                var quill = document.querySelector('#editor_texto')._quill;
                if (quill && hiddenInput) {
                    hiddenInput.value = n.texto || '';
                    quill.root.innerHTML = n.texto || '';
                }
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar noticia';
                updatePreview();
                document.getElementById('newsModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar la noticia', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// GUARDAR
// ============================================================
function submitNews() {
    var fecha = document.getElementById('fecha').value.trim();
    var texto = document.getElementById('editor_texto_hidden').value.trim();
    if (!fecha || !texto) {
        if (!fecha) { document.getElementById('fecha').focus(); document.getElementById('fecha').classList.add('is-invalid'); }
        if (!texto) { showToast('El texto de la noticia es obligatorio', 'error'); }
        else showToast('Fecha y texto son obligatorios', 'error');
        return;
    }
    document.getElementById('newsForm').submit();
}

function submitNewsAndStay() {
    var fecha = document.getElementById('fecha').value.trim();
    var texto = document.getElementById('editor_texto_hidden').value.trim();
    if (!fecha || !texto) {
        if (!fecha) { document.getElementById('fecha').focus(); document.getElementById('fecha').classList.add('is-invalid'); }
        if (!texto) { showToast('El texto de la noticia es obligatorio', 'error'); }
        else showToast('Fecha y texto son obligatorios', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('newsForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitNewsAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('newsForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('newsId').value = nuevoId;
            if (document.getElementById('newsId').value === '0' || !document.getElementById('newsId').value) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar noticia';
            }
            editNews(nuevoId);
        } else {
            showToast('❌ ' + (data.message || 'Error al guardar'), 'error');
        }
    })
    .catch(function(err) {
        console.error('Error en fetch:', err);
        showToast('❌ Error de conexión', 'error');
    })
    .finally(function() {
        stayBtn.innerHTML = '<i class="fas fa-save"></i> Guardar y continuar';
        stayBtn.disabled = false;
        saveBtn.disabled = false;
    });
}

// ============================================================
// ELIMINAR
// ============================================================
async function deleteNews(id) {
    if (!await confirmDelete('¿Eliminar esta noticia?')) return;
    fetch('actions/delete_news.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.news-card[data-id="' + id + '"]');
            if (card) {
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            filterNews();
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// FILTROS Y VISTAS
// ============================================================
function filterNews() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var filterType = document.getElementById('filterType').value;
    var totalVisibles = 0;
    
    document.querySelectorAll('.news-card').forEach(function(card) {
        var texto = card.dataset.texto || '';
        var reciente = card.dataset.reciente || '0';
        var matchQuery = texto.includes(query);
        var matchFilter = filterType === 'all' || 
                          (filterType === 'recientes' && reciente === '1') ||
                          (filterType === 'antiguas' && reciente === '0');
        var show = matchQuery && matchFilter;
        card.style.display = show ? '' : 'none';
        if (show) totalVisibles++;
    });
    
    document.querySelectorAll('#tableBody tr').forEach(function(row) {
        var texto = row.dataset.texto || '';
        var reciente = row.dataset.reciente || '0';
        var matchQuery = texto.includes(query);
        var matchFilter = filterType === 'all' || 
                          (filterType === 'recientes' && reciente === '1') ||
                          (filterType === 'antiguas' && reciente === '0');
        var show = matchQuery && matchFilter;
        row.style.display = show ? '' : 'none';
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' noticias';
}

function setView(view) {
    var grid = document.getElementById('newsGrid');
    var table = document.getElementById('newsTable');
    var btnCards = document.getElementById('viewCards');
    var btnTable = document.getElementById('viewTable');
    if (view === 'cards') {
        grid.style.display = 'grid';
        table.style.display = 'none';
        btnCards.classList.add('active');
        btnTable.classList.remove('active');
        btnCards.style.borderColor = '#d4af37';
        btnCards.style.color = '#d4af37';
        btnCards.style.background = 'rgba(212,175,55,0.08)';
        btnTable.style.borderColor = 'rgba(255,255,255,0.06)';
        btnTable.style.color = '#5a554f';
        btnTable.style.background = 'rgba(255,255,255,0.02)';
    } else {
        grid.style.display = 'none';
        table.style.display = 'block';
        btnTable.classList.add('active');
        btnCards.classList.remove('active');
        btnTable.style.borderColor = '#d4af37';
        btnTable.style.color = '#d4af37';
        btnTable.style.background = 'rgba(212,175,55,0.08)';
        btnCards.style.borderColor = 'rgba(255,255,255,0.06)';
        btnCards.style.color = '#5a554f';
        btnCards.style.background = 'rgba(255,255,255,0.02)';
    }
}

// ============================================================
// INICIALIZACIÓN (Quill)
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    var quillEditor = document.querySelector('#editor_texto');
    if (quillEditor) {
        var quill = quillEditor._quill;
        if (quill) {
            quill.on('text-change', function() {
                var hiddenInput = document.getElementById('editor_texto_hidden');
                if (hiddenInput) {
                    hiddenInput.value = quill.root.innerHTML;
                }
                updatePreview();
            });
        }
    }
    
    updatePreview();
    filterNews();
    
    document.querySelectorAll('input, textarea, select').forEach(function(input) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                var form = this.closest('form');
                var inputs = Array.from(form.querySelectorAll('input, textarea, select'));
                var idx = inputs.indexOf(this);
                if (idx < inputs.length - 1) inputs[idx + 1].focus();
            }
        });
    });
});

// ============================================================
// TOAST Y CONFIRM
// ============================================================
if (typeof showToast !== 'function') {
    function showToast(message, type, duration) {
        type = type || 'info';
        duration = duration || 4000;
        var container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        var toast = document.createElement('div');
        toast.className = 'toast ' + type;
        var icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
        toast.innerHTML = '<span class="icon">' + (icons[type] || 'ℹ️') + '</span><span class="message">' + message + '</span><button class="close">&times;</button>';
        container.appendChild(toast);
        var closeBtn = toast.querySelector('.close');
        closeBtn.addEventListener('click', function() {
            if (toast.classList.contains('hiding')) return;
            toast.classList.add('hiding');
            setTimeout(function() { toast.remove(); if (container.children.length === 0) container.remove(); }, 300);
        });
        var timer = setTimeout(function() {
            if (toast.classList.contains('hiding')) return;
            toast.classList.add('hiding');
            setTimeout(function() { toast.remove(); if (container.children.length === 0) container.remove(); }, 300);
        }, duration);
        toast.addEventListener('mouseenter', function() { clearTimeout(timer); });
        toast.addEventListener('mouseleave', function() {
            timer = setTimeout(function() {
                if (toast.classList.contains('hiding')) return;
                toast.classList.add('hiding');
                setTimeout(function() { toast.remove(); if (container.children.length === 0) container.remove(); }, 300);
            }, duration);
        });
    }
}

if (typeof confirmDelete !== 'function') {
    function confirmDelete(message) {
        return new Promise(function(resolve) {
            var overlay = document.createElement('div');
            overlay.className = 'modal-overlay open';
            overlay.style.display = 'flex';
            overlay.innerHTML = `
                <div class="modal-content" style="max-width: 420px;">
                    <button class="modal-close" id="confirmCloseBtn">&times;</button>
                    <h3><i class="fas fa-exclamation-triangle" style="color: #e74c3c;"></i> Confirmar</h3>
                    <p style="color: #c8c2bc; margin-bottom: 1.5rem;">${message}</p>
                    <div style="display: flex; gap: 0.8rem; justify-content: flex-end;">
                        <button class="btn btn-ghost" id="confirmCancelBtn">Cancelar</button>
                        <button class="btn btn-danger" id="confirmDeleteBtn">Eliminar</button>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);
            var closeBtn = overlay.querySelector('#confirmCloseBtn');
            var cancelBtn = overlay.querySelector('#confirmCancelBtn');
            var deleteBtn = overlay.querySelector('#confirmDeleteBtn');
            function closeModal(result) {
                overlay.remove();
                resolve(result);
            }
            closeBtn.addEventListener('click', function() { closeModal(false); });
            cancelBtn.addEventListener('click', function() { closeModal(false); });
            deleteBtn.addEventListener('click', function() { closeModal(true); });
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(false);
                }
            });
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
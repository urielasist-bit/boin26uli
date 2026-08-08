<?php
// story.php - Gestión de momentos de la historia (Versión Premium Ultra Amigable)
$page_title = 'Historia';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

$stmt = $pdo->query("SELECT * FROM momentos_historia ORDER BY orden ASC");
$momentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS
// ============================================================
$total_momentos = count($momentos);
$min_year = null;
$max_year = null;
$ultimo_momento = null;
$icon_count = [];

foreach ($momentos as $m) {
    $year = (int)$m['año'];
    if ($min_year === null || $year < $min_year) $min_year = $year;
    if ($max_year === null || $year > $max_year) $max_year = $year;
    
    $icon = $m['icono'] ?? 'fa-heart';
    if (!isset($icon_count[$icon])) $icon_count[$icon] = 0;
    $icon_count[$icon]++;
}

// Último momento (el de mayor ID o mayor año)
if (!empty($momentos)) {
    $ultimo = $momentos;
    usort($ultimo, function($a, $b) {
        return $b['id'] - $a['id'];
    });
    $ultimo_momento = $ultimo[0];
}

$icono_mas_usado = null;
$max_icon_count = 0;
foreach ($icon_count as $icon => $count) {
    if ($count > $max_icon_count) {
        $max_icon_count = $count;
        $icono_mas_usado = $icon;
    }
}

// Mapeo de iconos para mostrar nombres
$iconos = [
    'fa-handshake' => 'Apretón',
    'fa-heart' => 'Corazón',
    'fa-ring' => 'Anillo',
    'fa-church' => 'Iglesia',
    'fa-star' => 'Estrella',
    'fa-camera' => 'Cámara',
    'fa-plane' => 'Avión',
    'fa-music' => 'Música',
    'fa-glass-cheers' => 'Brindis',
    'fa-sun' => 'Sol'
];

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA HISTORIA (Ultra Amigable)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-story {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-story {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-story:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-story .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-story .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-story .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-story .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-story .stat-sub .gold { color: #d4af37; }

/* --- Tarjetas de momentos --- */
.story-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}
.story-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.story-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.story-card .story-card-header {
    padding: 0.8rem 1.5rem 0.5rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255,255,255,0.03);
}
.story-card .story-card-header .story-year {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 600;
    color: #d4af37;
    letter-spacing: 0.05em;
}
.story-card .story-card-header .story-icon {
    font-size: 1.6rem;
    color: rgba(212,175,55,0.15);
}
.story-card .story-card-body {
    padding: 0.8rem 1.5rem 1rem 1.5rem;
    flex: 1;
}
.story-card .story-card-body .story-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #f5f0eb;
    margin-bottom: 0.2rem;
}
.story-card .story-card-body .story-desc {
    font-size: 0.85rem;
    color: #8a8580;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.story-card .story-card-body .story-tooltip {
    font-size: 0.7rem;
    color: #5a554f;
    margin-top: 0.3rem;
    font-style: italic;
}
.story-card .story-card-body .story-tooltip i {
    color: #d4af37;
    margin-right: 0.2rem;
    font-size: 0.6rem;
}
.story-card .story-card-actions {
    display: flex;
    gap: 0.3rem;
    justify-content: flex-end;
    padding: 0.6rem 1.2rem 1rem 1.2rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.story-card:hover .story-card-actions {
    opacity: 1;
}
.story-card .story-card-actions .btn-action {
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
.story-card .story-card-actions .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.story-card .story-card-actions .btn-action.danger:hover {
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

/* ============================================================
   MODAL ULTRA AMIGABLE (SIN PESTAÑAS)
   ============================================================ */
#storyModal .modal-content {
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

/* --- Input de año con botones + y - --- */
.year-input-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.year-input-group .btn-year-adjust {
    padding: 0.3rem 0.8rem;
    border-radius: 6px;
    border: 1px solid rgba(212,175,55,0.15);
    background: rgba(212,175,55,0.04);
    color: #d4af37;
    cursor: pointer;
    font-size: 1.2rem;
    transition: all 0.2s ease;
    line-height: 1;
}
.year-input-group .btn-year-adjust:hover {
    background: #d4af37;
    color: #0a0a0a;
}
.year-input-group .btn-year-adjust:active {
    transform: scale(0.92);
}
.year-input-group input[type="number"] {
    width: 100px;
    text-align: center;
    -moz-appearance: textfield;
}
.year-input-group input[type="number"]::-webkit-outer-spin-button,
.year-input-group input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* --- Selector visual de iconos --- */
.visual-selector {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.3rem;
}
.visual-selector .option {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.3rem 0.8rem;
    border-radius: 50px;
    border: 2px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
    background: rgba(255,255,255,0.02);
    color: #8a8580;
    font-size: 0.85rem;
}
.visual-selector .option:hover {
    background: rgba(255,255,255,0.05);
    border-color: rgba(212,175,55,0.2);
}
.visual-selector .option.active {
    border-color: #d4af37;
    background: rgba(212,175,55,0.08);
    color: #f5f0eb;
}
.visual-selector .option .icon-preview {
    font-size: 1.2rem;
    width: 28px;
    text-align: center;
}

/* --- Editor Quill (para descripción) --- */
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
    min-height: 100px;
    font-family: 'Inter', sans-serif;
    color: #f5f0eb;
}
.quill-wrapper .ql-container.ql-snow .ql-editor {
    min-height: 100px;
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
.preview-story-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s ease;
}
.preview-story-card .preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.3rem;
}
.preview-story-card .preview-header .preview-year {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 600;
    color: #d4af37;
}
.preview-story-card .preview-header .preview-icon {
    font-size: 1.6rem;
    color: rgba(212,175,55,0.2);
}
.preview-story-card .preview-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #f5f0eb;
    margin-bottom: 0.2rem;
}
.preview-story-card .preview-desc {
    font-size: 0.85rem;
    color: #8a8580;
    line-height: 1.5;
}
.preview-story-card .preview-tooltip {
    font-size: 0.7rem;
    color: #5a554f;
    margin-top: 0.3rem;
    font-style: italic;
}
.preview-story-card .preview-tooltip i {
    color: #d4af37;
    margin-right: 0.2rem;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .modal-body-flex { flex-direction:column-reverse; overflow-y:auto; max-height:70vh; }
    .modal-form-col { border-right:none; border-top:1px solid rgba(212,175,55,0.04); padding:1.2rem; max-height:60vh; overflow-y:auto; }
    .modal-preview-col { padding:1.2rem; border-left:none; border-bottom:1px solid rgba(212,175,55,0.04); min-height:200px; }
    .preview-wrapper { max-width:100%; }
    .stats-grid-story { grid-template-columns:1fr 1fr; }
    .story-grid { grid-template-columns:1fr; }
    .story-card .story-card-actions { opacity:1; }
}
@media (max-width: 480px) {
    .stats-grid-story { grid-template-columns:1fr; }
    .modal-header-premium .status-badge { display:none; }
    .modal-form-col { padding:1rem; }
    .visual-selector .option { font-size:0.7rem; padding:0.2rem 0.6rem; }
    .year-input-group input[type="number"] { width:70px; }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA Y ESTADÍSTICAS -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-history text-[#d4af37]"></i> Momentos de la Historia
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona los momentos clave de la historia de la pareja.</p>
    </div>
    <button onclick="openStoryModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nuevo momento
    </button>
</div>

<!-- ===== ESTADÍSTICAS (4 tarjetas) ===== -->
<div class="stats-grid-story">
    <div class="stat-card-story">
        <span class="stat-icon"><i class="fas fa-history"></i></span>
        <div class="stat-number"><?= $total_momentos ?></div>
        <div class="stat-label">Total momentos</div>
        <div class="stat-sub"><?= $total_momentos > 0 ? 'En la historia' : 'Sin momentos aún' ?></div>
    </div>
    <div class="stat-card-story">
        <span class="stat-icon"><i class="fas fa-calendar-alt"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $min_year && $max_year ? $min_year . ' → ' . $max_year : '—' ?>
        </div>
        <div class="stat-label">Rango de años</div>
        <div class="stat-sub">
            <?= $total_momentos > 0 ? 'Desde el ' . $min_year . ' hasta el ' . $max_year : 'Sin datos' ?>
        </div>
    </div>
    <div class="stat-card-story">
        <span class="stat-icon"><i class="fas fa-clock"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $ultimo_momento ? htmlspecialchars($ultimo_momento['titulo']) : '—' ?>
        </div>
        <div class="stat-label">Último momento añadido</div>
        <div class="stat-sub">
            <?php if ($ultimo_momento): ?>
                Año <?= $ultimo_momento['año'] ?> · <?= htmlspecialchars($ultimo_momento['titulo']) ?>
            <?php else: ?>
                Sin momentos
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-story">
        <span class="stat-icon"><i class="fas fa-icons"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $icono_mas_usado ? $iconos[$icono_mas_usado] ?? '—' : '—' ?>
        </div>
        <div class="stat-label">Icono más usado</div>
        <div class="stat-sub">
            <?php if ($icono_mas_usado): ?>
                <?= $max_icon_count ?> veces · <i class="fas <?= $icono_mas_usado ?> gold"></i>
            <?php else: ?>
                Sin iconos
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- BARRA DE HERRAMIENTAS (buscador) -->
<!-- ============================================================ -->
<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">
    <div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">
        <i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>
        <input type="text" id="searchInput" placeholder="Buscar por título, año o descripción..." oninput="filterStory()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">
        <button class="active" id="viewCards" onclick="setView('cards')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-th-large"></i> Tarjetas
        </button>
        <button id="viewTable" onclick="setView('table')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-list"></i> Tabla
        </button>
    </div>
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_momentos ?> momentos</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS -->
<!-- ============================================================ -->
<div id="storyContainer">
    <div class="story-grid" id="storyGrid">
        <?php if (empty($momentos)): ?>
            <div class="text-center py-12 text-gray-400" style="grid-column: 1 / -1;">
                <i class="fas fa-history text-4xl block mb-3 opacity-20"></i>
                No hay momentos aún. <button onclick="openStoryModal()" class="text-[#d4af37] hover:underline">Crea el primero</button>
            </div>
        <?php else: ?>
            <?php foreach ($momentos as $m): 
                $icon_label = $iconos[$m['icono']] ?? 'Corazón';
            ?>
            <div class="story-card" data-id="<?= $m['id'] ?>" data-titulo="<?= strtolower(htmlspecialchars($m['titulo'])) ?>" data-desc="<?= strtolower(htmlspecialchars(strip_tags($m['descripcion']))) ?>" data-year="<?= (int)$m['año'] ?>">
                <div class="story-card-header">
                    <span class="story-year"><?= htmlspecialchars($m['año']) ?></span>
                    <span class="story-icon" title="<?= $icon_label ?>"><i class="fas <?= htmlspecialchars($m['icono']) ?>"></i></span>
                </div>
                <div class="story-card-body">
                    <div class="story-title"><?= htmlspecialchars($m['titulo']) ?></div>
                    <div class="story-desc"><?= htmlspecialchars(strip_tags($m['descripcion'])) ?></div>
                    <?php if (!empty($m['tooltip'])): ?>
                        <div class="story-tooltip"><i class="fas fa-info-circle"></i> <?= htmlspecialchars($m['tooltip']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="story-card-actions">
                    <button class="btn-action" onclick="editStory(<?= $m['id'] ?>)"><i class="fas fa-edit"></i> Editar</button>
                    <button class="btn-action danger" onclick="deleteStory(<?= $m['id'] ?>)"><i class="fas fa-trash"></i> Eliminar</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA (mejorada) -->
<!-- ============================================================ -->
<div id="storyTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Año</th>
                    <th>Título</th>
                    <th>Icono</th>
                    <th>Tooltip</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($momentos)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-12 text-gray-400">
                            <i class="fas fa-history text-4xl block mb-3 opacity-20"></i>
                            No hay momentos aún. <button onclick="openStoryModal()" class="text-[#d4af37] hover:underline">Crea el primero</button>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($momentos as $m): ?>
                    <tr id="row-<?= $m['id'] ?>" class="group" data-id="<?= $m['id'] ?>" data-titulo="<?= strtolower(htmlspecialchars($m['titulo'])) ?>" data-desc="<?= strtolower(htmlspecialchars(strip_tags($m['descripcion']))) ?>" data-year="<?= (int)$m['año'] ?>">
                        <td class="text-gray-500 text-sm"><?= $m['orden'] ?></td>
                        <td><span class="text-[#d4af37] font-bold"><?= htmlspecialchars($m['año']) ?></span></td>
                        <td><span class="font-medium text-white"><?= htmlspecialchars($m['titulo']) ?></span></td>
                        <td><span class="text-gray-400"><i class="fas <?= htmlspecialchars($m['icono']) ?>"></i></span></td>
                        <td class="text-gray-400 text-sm"><?= htmlspecialchars($m['tooltip'] ?? '—') ?></td>
                        <td style="text-align:center;">
                            <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition">
                                <button onclick="editStory(<?= $m['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteStory(<?= $m['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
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
<div id="storyModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-history"></i> Nuevo momento</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('storyModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_story.php" id="storyForm" novalidate>
                    <input type="hidden" name="id" id="storyId" value="0">
                    
                    <!-- AÑO (con botones + y -) -->
                    <div class="form-group">
                        <label for="año">Año <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: 2018, 2020, 2022...</span>
                            </span>
                        </label>
                        <div class="year-input-group">
                            <button type="button" class="btn-year-adjust" onclick="adjustYear(-1)">−</button>
                            <input type="number" id="año" name="año" class="form-control" required placeholder="2018" min="1900" max="2100" value="<?= date('Y') ?>" oninput="updatePreview(); validateField(this);">
                            <button type="button" class="btn-year-adjust" onclick="adjustYear(1)">+</button>
                        </div>
                    </div>
                    
                    <!-- TÍTULO -->
                    <div class="form-group">
                        <label for="titulo">Título <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: El primer encuentro, El compromiso, El gran día...</span>
                            </span>
                        </label>
                        <input type="text" id="titulo" name="titulo" class="form-control" required placeholder="Ej: El primer encuentro" oninput="updatePreview(); validateField(this);">
                    </div>
                    
                    <!-- DESCRIPCIÓN (Quill) -->
                    <div class="form-group quill-wrapper">
                        <label for="editor_descripcion">Descripción <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Puedes dar formato al texto con negrita, cursiva, enlaces o listas. Ej: "Un café en [ciudad] que cambió nuestras vidas para siempre."</span>
                            </span>
                        </label>
                        <div id="editor_descripcion" class="quill-editor" data-placeholder="Describe el momento..."></div>
                        <input type="hidden" id="editor_descripcion_hidden" name="descripcion" value="">
                    </div>
                    
                    <!-- TOOLTIP -->
                    <div class="form-group">
                        <label for="tooltip">Tooltip (opcional)
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Texto que aparece al hacer hover sobre el momento. Ej: 📍 Café Central · 15:00</span>
                            </span>
                        </label>
                        <input type="text" id="tooltip" name="tooltip" class="form-control" placeholder="📍 Café Central · 15:00" oninput="updatePreview()">
                    </div>
                    
                    <!-- ICONO (selector visual) -->
                    <div class="form-group">
                        <label>Icono <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Icono que representará el momento en la línea de tiempo.</span>
                            </span>
                        </label>
                        <div class="visual-selector" id="iconSelector">
                            <?php foreach ($iconos as $clase => $label): ?>
                                <div class="option <?= $clase === 'fa-heart' ? 'active' : '' ?>" data-value="<?= $clase ?>" onclick="selectIconoStory('<?= $clase ?>')">
                                    <span class="icon-preview"><i class="fas <?= $clase ?>"></i></span>
                                    <?= $label ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="icono" name="icono" value="fa-heart">
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-story-card" id="previewCard">
                        <div class="preview-header">
                            <span class="preview-year" id="previewYear"><?= date('Y') ?></span>
                            <span class="preview-icon" id="previewIcon"><i class="fas fa-heart"></i></span>
                        </div>
                        <div class="preview-title" id="previewTitulo">Título del momento</div>
                        <div class="preview-desc" id="previewDesc">Descripción del momento</div>
                        <div class="preview-tooltip" id="previewTooltip"><i class="fas fa-info-circle"></i> Tooltip del momento</div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en la línea de tiempo
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('storyModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitStoryAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitStory()" class="btn btn-gold" id="saveBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ story.php cargado (versión ultra amigable)');

// ============================================================
// AJUSTE DE AÑO (+ y -)
// ============================================================
function adjustYear(delta) {
    var input = document.getElementById('año');
    var current = parseInt(input.value) || 2026;
    var newVal = current + delta;
    if (newVal >= 1900 && newVal <= 2100) {
        input.value = newVal;
        updatePreview();
        validateField(input);
    }
}

// ============================================================
// SELECTOR DE ICONO
// ============================================================
function selectIconoStory(clase) {
    document.querySelectorAll('#iconSelector .option').forEach(el => el.classList.remove('active'));
    document.querySelector('#iconSelector .option[data-value="' + clase + '"]').classList.add('active');
    document.getElementById('icono').value = clase;
    updatePreview();
}

// ============================================================
// PREVIEW EN VIVO
// ============================================================
function updatePreview() {
    var year = document.getElementById('año').value || '2026';
    var titulo = document.getElementById('titulo').value || 'Título del momento';
    var desc = document.getElementById('editor_descripcion_hidden').value || 'Descripción del momento';
    var tooltip = document.getElementById('tooltip').value || '';
    var icono = document.getElementById('icono').value || 'fa-heart';
    
    document.getElementById('previewYear').textContent = year;
    document.getElementById('previewTitulo').textContent = titulo;
    document.getElementById('previewDesc').innerHTML = desc;
    document.getElementById('previewIcon').innerHTML = '<i class="fas ' + icono + '"></i>';
    
    var tooltipEl = document.getElementById('previewTooltip');
    if (tooltip) {
        tooltipEl.innerHTML = '<i class="fas fa-info-circle"></i> ' + tooltip;
        tooltipEl.style.display = 'block';
    } else {
        tooltipEl.style.display = 'none';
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
function openStoryModal(id) {
    var modal = document.getElementById('storyModal');
    if (id) {
        editStory(id);
        return;
    }
    document.getElementById('storyForm').reset();
    document.getElementById('storyId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-history"></i> Nuevo momento';
    document.getElementById('año').value = '<?= date('Y') ?>';
    document.getElementById('titulo').value = '';
    document.getElementById('tooltip').value = '';
    selectIconoStory('fa-heart');
    var quill = document.querySelector('#editor_descripcion')._quill;
    if (quill) quill.root.innerHTML = '';
    document.getElementById('editor_descripcion_hidden').value = '';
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

function editStory(id) {
    fetch('actions/get_story.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var s = data.data;
                document.getElementById('storyId').value = s.id;
                document.getElementById('año').value = s.año;
                document.getElementById('titulo').value = s.titulo;
                document.getElementById('tooltip').value = s.tooltip || '';
                selectIconoStory(s.icono || 'fa-heart');
                var hiddenInput = document.getElementById('editor_descripcion_hidden');
                var quill = document.querySelector('#editor_descripcion')._quill;
                if (quill && hiddenInput) {
                    hiddenInput.value = s.descripcion || '';
                    quill.root.innerHTML = s.descripcion || '';
                }
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + s.titulo;
                updatePreview();
                document.getElementById('storyModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar el momento', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// GUARDAR
// ============================================================
function submitStory() {
    var año = document.getElementById('año').value.trim();
    var titulo = document.getElementById('titulo').value.trim();
    var desc = document.getElementById('editor_descripcion_hidden').value.trim();
    if (!año || !titulo || !desc) {
        if (!año) { document.getElementById('año').focus(); document.getElementById('año').classList.add('is-invalid'); }
        if (!titulo) { document.getElementById('titulo').focus(); document.getElementById('titulo').classList.add('is-invalid'); }
        if (!desc) { showToast('La descripción es obligatoria', 'error'); }
        else showToast('Año, título y descripción son obligatorios', 'error');
        return;
    }
    document.getElementById('storyForm').submit();
}

function submitStoryAndStay() {
    var año = document.getElementById('año').value.trim();
    var titulo = document.getElementById('titulo').value.trim();
    var desc = document.getElementById('editor_descripcion_hidden').value.trim();
    if (!año || !titulo || !desc) {
        if (!año) { document.getElementById('año').focus(); document.getElementById('año').classList.add('is-invalid'); }
        if (!titulo) { document.getElementById('titulo').focus(); document.getElementById('titulo').classList.add('is-invalid'); }
        if (!desc) { showToast('La descripción es obligatoria', 'error'); }
        else showToast('Año, título y descripción son obligatorios', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('storyForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitStoryAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('storyForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('storyId').value = nuevoId;
            if (document.getElementById('storyId').value === '0' || !document.getElementById('storyId').value) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + titulo;
            }
            editStory(nuevoId);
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
async function deleteStory(id) {
    if (!await confirmDelete('¿Eliminar este momento?')) return;
    fetch('actions/delete_story.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.story-card[data-id="' + id + '"]');
            if (card) {
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            filterStory();
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// FILTROS Y VISTAS
// ============================================================
function filterStory() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var totalVisibles = 0;
    
    document.querySelectorAll('.story-card').forEach(function(card) {
        var titulo = card.dataset.titulo || '';
        var desc = card.dataset.desc || '';
        var year = card.dataset.year || '';
        var match = titulo.includes(query) || desc.includes(query) || String(year).includes(query);
        card.style.display = match ? '' : 'none';
        if (match) totalVisibles++;
    });
    
    document.querySelectorAll('#tableBody tr').forEach(function(row) {
        var titulo = row.dataset.titulo || '';
        var desc = row.dataset.desc || '';
        var year = row.dataset.year || '';
        var match = titulo.includes(query) || desc.includes(query) || String(year).includes(query);
        row.style.display = match ? '' : 'none';
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' momentos';
}

function setView(view) {
    var grid = document.getElementById('storyGrid');
    var table = document.getElementById('storyTable');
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
    // Quill se inicializa automáticamente desde admin.js
    // Solo actualizamos el preview cuando cambia el contenido
    var quillEditor = document.querySelector('#editor_descripcion');
    if (quillEditor) {
        var quill = quillEditor._quill;
        if (quill) {
            quill.on('text-change', function() {
                var hiddenInput = document.getElementById('editor_descripcion_hidden');
                if (hiddenInput) {
                    hiddenInput.value = quill.root.innerHTML;
                }
                updatePreview();
            });
        }
    }
    
    updatePreview();
    filterStory();
    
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
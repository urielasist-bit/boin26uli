<?php
// dresscode.php - Gestión de looks (Versión Premium Ultra Amigable)
$page_title = 'Dress Code';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

$stmt = $pdo->query("SELECT * FROM dress_looks ORDER BY id ASC");
$looks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS
// ============================================================
$total_looks = count($looks);
$formalidad_total = 0;
$look_mas_formal = null;
$max_formalidad = 0;
$con_paleta = 0;

foreach ($looks as $look) {
    $formalidad_total += (int)($look['formality_width'] ?? 0);
    $w = (int)($look['formality_width'] ?? 0);
    if ($w > $max_formalidad) {
        $max_formalidad = $w;
        $look_mas_formal = $look;
    }
    if (!empty($look['paleta_colores']) && $look['paleta_colores'] !== '[]' && $look['paleta_colores'] !== 'null') {
        $con_paleta++;
    }
}
$formalidad_promedio = $total_looks > 0 ? round($formalidad_total / $total_looks, 1) : 0;

// Gradientes, iconos, badges (para el selector visual)
$gradientes = [
    'card_1' => ['label' => 'Azul profundo', 'colors' => ['#1a2a3a', '#2a4a5a']],
    'card_2' => ['label' => 'Burdeos', 'colors' => ['#2a1a2a', '#4a2a3a']],
    'card_3' => ['label' => 'Verde bosque', 'colors' => ['#1a2a2a', '#2a4a4a']],
    'card_4' => ['label' => 'Caoba', 'colors' => ['#2a1a1a', '#3a2a2a']],
];
$iconos = [
    'fa-umbrella-beach' => '☂️ Playa',
    'fa-tuxedo' => '🤵 Esmoquin',
    'fa-tshirt' => '👕 Camiseta',
    'fa-feather' => '🪶 Pluma',
];

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA DRESS CODE (Ultra Amigable)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-dresscode {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-dresscode {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-dresscode:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-dresscode .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-dresscode .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-dresscode .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-dresscode .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-dresscode .stat-sub .gold { color: #d4af37; }

/* --- Tarjetas de looks --- */
.dresscode-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}
.dresscode-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.dresscode-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.dresscode-card .dresscode-card-visual {
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.dresscode-card .dresscode-card-visual .card-icon {
    font-size: 2.5rem;
    color: rgba(255,255,255,0.1);
    z-index: 1;
}
.dresscode-card .dresscode-card-visual .card-badge {
    position: absolute;
    top: 0.8rem;
    right: 0.8rem;
    font-size: 0.55rem;
    padding: 0.15rem 0.8rem;
    border-radius: 50px;
    background: rgba(212,175,55,0.15);
    color: #d4af37;
    border: 1px solid rgba(212,175,55,0.15);
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.dresscode-card .dresscode-card-body {
    padding: 1rem 1.5rem 1rem 1.5rem;
    flex: 1;
}
.dresscode-card .dresscode-card-body .dresscode-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: #f5f0eb;
    margin-bottom: 0.2rem;
}
.dresscode-card .dresscode-card-body .dresscode-desc {
    font-size: 0.85rem;
    color: #8a8580;
    margin-bottom: 0.5rem;
    line-height: 1.4;
}
.dresscode-card .dresscode-card-body .dresscode-palette {
    display: flex;
    gap: 0.4rem;
    margin-bottom: 0.5rem;
}
.dresscode-card .dresscode-card-body .dresscode-palette .color-dot {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.06);
}
.dresscode-card .dresscode-card-body .dresscode-formality {
    margin-bottom: 0.3rem;
}
.dresscode-card .dresscode-card-body .dresscode-formality .formality-label {
    font-size: 0.6rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.dresscode-card .dresscode-card-body .dresscode-formality .formality-bar {
    width: 100%;
    height: 3px;
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    overflow: hidden;
    margin-top: 0.2rem;
}
.dresscode-card .dresscode-card-body .dresscode-formality .formality-bar .bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #d4af37, #f0ece6);
    border-radius: 4px;
    transition: width 0.6s ease;
}
.dresscode-card .dresscode-card-actions {
    display: flex;
    gap: 0.3rem;
    justify-content: flex-end;
    padding: 0.6rem 1.2rem 1rem 1.2rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.dresscode-card:hover .dresscode-card-actions {
    opacity: 1;
}
.dresscode-card .dresscode-card-actions .btn-action {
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
.dresscode-card .dresscode-card-actions .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.dresscode-card .dresscode-card-actions .btn-action.danger:hover {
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
.table-premium .badge-status.muted { border-color:rgba(138,133,128,0.2); color:#8a8580; background:rgba(138,133,128,0.08); }
.table-premium .palette-preview { display:flex; gap:0.3rem; }
.table-premium .palette-preview .dot { width:16px; height:16px; border-radius:50%; border:1px solid rgba(255,255,255,0.06); }

/* ============================================================
   MODAL ULTRA AMIGABLE (SIN PESTAÑAS)
   ============================================================ */
#dresscodeModal .modal-content {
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

/* --- Selectores visuales (iconos y gradientes) --- */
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
.visual-selector .option .gradient-preview {
    width: 40px;
    height: 28px;
    border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.05);
}

/* --- Slider de formalidad --- */
.range-slider {
    width: 100%;
    margin: 0.3rem 0;
}
.range-slider input[type="range"] {
    width: 100%;
    height: 4px;
    -webkit-appearance: none;
    appearance: none;
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    outline: none;
}
.range-slider input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #d4af37;
    cursor: pointer;
    box-shadow: 0 0 10px rgba(212,175,55,0.2);
}
.range-slider input[type="range"]::-moz-range-thumb {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #d4af37;
    cursor: pointer;
    border: none;
}
.range-slider .range-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.6rem;
    color: #5a554f;
    margin-top: 0.1rem;
}

/* --- Preview de paleta de colores --- */
.color-palette-preview {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-top: 0.3rem;
}
.color-palette-preview .color-chip {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.06);
}

/* --- Preview del look en el modal --- */
.preview-wrapper { width:100%; max-width:400px; }
.preview-look-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    overflow: hidden;
    transition: all 0.3s ease;
}
.preview-look-card .preview-visual {
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.preview-look-card .preview-visual .preview-icon {
    font-size: 2.5rem;
    color: rgba(255,255,255,0.1);
}
.preview-look-card .preview-visual .preview-badge {
    position: absolute;
    top: 0.5rem;
    right: 0.8rem;
    font-size: 0.5rem;
    padding: 0.1rem 0.6rem;
    border-radius: 50px;
    background: rgba(212,175,55,0.15);
    color: #d4af37;
    border: 1px solid rgba(212,175,55,0.15);
}
.preview-look-card .preview-body {
    padding: 0.8rem 1.2rem 1rem 1.2rem;
}
.preview-look-card .preview-body .preview-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #f5f0eb;
}
.preview-look-card .preview-body .preview-desc {
    font-size: 0.8rem;
    color: #8a8580;
    margin: 0.2rem 0 0.5rem 0;
}
.preview-look-card .preview-body .preview-palette {
    display: flex;
    gap: 0.3rem;
    margin-bottom: 0.3rem;
}
.preview-look-card .preview-body .preview-palette .dot {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.06);
}
.preview-look-card .preview-body .preview-formality .formality-label {
    font-size: 0.55rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.preview-look-card .preview-body .preview-formality .formality-bar {
    width: 100%;
    height: 3px;
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    overflow: hidden;
    margin-top: 0.15rem;
}
.preview-look-card .preview-body .preview-formality .formality-bar .bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #d4af37, #f0ece6);
    border-radius: 4px;
    transition: width 0.4s ease;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .modal-body-flex { flex-direction:column-reverse; overflow-y:auto; max-height:70vh; }
    .modal-form-col { border-right:none; border-top:1px solid rgba(212,175,55,0.04); padding:1.2rem; max-height:60vh; overflow-y:auto; }
    .modal-preview-col { padding:1.2rem; border-left:none; border-bottom:1px solid rgba(212,175,55,0.04); min-height:200px; }
    .preview-wrapper { max-width:100%; }
    .stats-grid-dresscode { grid-template-columns:1fr 1fr; }
    .dresscode-grid { grid-template-columns:1fr; }
    .dresscode-card .dresscode-card-actions { opacity:1; }
}
@media (max-width: 480px) {
    .stats-grid-dresscode { grid-template-columns:1fr; }
    .modal-header-premium .status-badge { display:none; }
    .modal-form-col { padding:1rem; }
    .visual-selector .option { font-size:0.7rem; padding:0.2rem 0.6rem; }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA Y ESTADÍSTICAS -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-tshirt text-[#d4af37]"></i> Dress Code
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona los looks de vestimenta para los invitados.</p>
    </div>
    <button onclick="openDresscodeModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nuevo look
    </button>
</div>

<!-- ===== ESTADÍSTICAS (4 tarjetas) ===== -->
<div class="stats-grid-dresscode">
    <div class="stat-card-dresscode">
        <span class="stat-icon"><i class="fas fa-tshirt"></i></span>
        <div class="stat-number"><?= $total_looks ?></div>
        <div class="stat-label">Total looks</div>
        <div class="stat-sub"><?= $total_looks > 0 ? 'Estilos disponibles' : 'Sin looks aún' ?></div>
    </div>
    <div class="stat-card-dresscode">
        <span class="stat-icon"><i class="fas fa-chart-line"></i></span>
        <div class="stat-number"><?= $formalidad_promedio ?>%</div>
        <div class="stat-label">Formalidad media</div>
        <div class="stat-sub">Promedio de todos los looks</div>
    </div>
    <div class="stat-card-dresscode">
        <span class="stat-icon"><i class="fas fa-crown"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $look_mas_formal ? htmlspecialchars($look_mas_formal['titulo']) : '—' ?>
        </div>
        <div class="stat-label">Look más formal</div>
        <div class="stat-sub">
            <?php if ($look_mas_formal): ?>
                <?= $max_formalidad ?>% · <?= htmlspecialchars($look_mas_formal['formalidad']) ?>
            <?php else: ?>
                Sin looks
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-dresscode">
        <span class="stat-icon"><i class="fas fa-palette"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $con_paleta ?> / <?= $total_looks ?>
        </div>
        <div class="stat-label">Con paleta de colores</div>
        <div class="stat-sub">
            <?php if ($con_paleta == $total_looks && $total_looks > 0): ?>
                <span class="gold">✅ Todos tienen paleta</span>
            <?php elseif ($total_looks > 0): ?>
                <?= $total_looks - $con_paleta ?> sin paleta definida
            <?php else: ?>
                Sin datos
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
        <input type="text" id="searchInput" placeholder="Buscar por título, descripción o formalidad..." oninput="filterDresscode()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">
        <button class="active" id="viewCards" onclick="setView('cards')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-th-large"></i> Tarjetas
        </button>
        <button id="viewTable" onclick="setView('table')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-list"></i> Tabla
        </button>
    </div>
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_looks ?> looks</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS -->
<!-- ============================================================ -->
<div id="dresscodeContainer">
    <div class="dresscode-grid" id="dresscodeGrid">
        <?php if (empty($looks)): ?>
            <div class="text-center py-12 text-gray-400" style="grid-column: 1 / -1;">
                <i class="fas fa-tshirt text-4xl block mb-3 opacity-20"></i>
                No hay looks aún. <button onclick="openDresscodeModal()" class="text-[#d4af37] hover:underline">Crea el primero</button>
            </div>
        <?php else: ?>
            <?php foreach ($looks as $look): 
                $paleta = json_decode($look['paleta_colores'], true);
                if (!is_array($paleta)) $paleta = [];
                $grad = $gradientes[$look['gradiente_clave']] ?? $gradientes['card_1'];
            ?>
            <div class="dresscode-card" data-id="<?= $look['id'] ?>" data-titulo="<?= strtolower(htmlspecialchars($look['titulo'])) ?>" data-desc="<?= strtolower(htmlspecialchars($look['descripcion'])) ?>" data-formalidad="<?= strtolower(htmlspecialchars($look['formalidad'])) ?>">
                <div class="dresscode-card-visual" style="background: linear-gradient(135deg, <?= $grad['colors'][0] ?>, <?= $grad['colors'][1] ?>);">
                    <span class="card-icon"><i class="fas <?= htmlspecialchars($look['icono']) ?>"></i></span>
                    <?php if ($look['badge']): ?>
                        <span class="card-badge"><?= htmlspecialchars($look['badge']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="dresscode-card-body">
                    <div class="dresscode-title"><?= htmlspecialchars($look['titulo']) ?></div>
                    <div class="dresscode-desc"><?= htmlspecialchars($look['descripcion']) ?></div>
                    <?php if (!empty($paleta)): ?>
                        <div class="dresscode-palette">
                            <?php foreach ($paleta as $color): ?>
                                <span class="color-dot" style="background: <?= htmlspecialchars($color) ?>;"></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="dresscode-formality">
                        <span class="formality-label"><?= htmlspecialchars($look['formalidad']) ?></span>
                        <div class="formality-bar">
                            <div class="bar-fill" style="width: <?= (int)$look['formality_width'] ?>%;"></div>
                        </div>
                    </div>
                </div>
                <div class="dresscode-card-actions">
                    <button class="btn-action" onclick="editDresscode(<?= $look['id'] ?>)"><i class="fas fa-edit"></i> Editar</button>
                    <button class="btn-action danger" onclick="deleteDresscode(<?= $look['id'] ?>)"><i class="fas fa-trash"></i> Eliminar</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA (mejorada) -->
<!-- ============================================================ -->
<div id="dresscodeTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Look</th>
                    <th>Badge</th>
                    <th>Formalidad</th>
                    <th>Paleta</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($looks)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-12 text-gray-400">
                            <i class="fas fa-tshirt text-4xl block mb-3 opacity-20"></i>
                            No hay looks aún. <button onclick="openDresscodeModal()" class="text-[#d4af37] hover:underline">Crea el primero</button>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($looks as $look): 
                        $paleta = json_decode($look['paleta_colores'], true);
                        if (!is_array($paleta)) $paleta = [];
                    ?>
                    <tr id="row-<?= $look['id'] ?>" class="group" data-id="<?= $look['id'] ?>" data-titulo="<?= strtolower(htmlspecialchars($look['titulo'])) ?>" data-desc="<?= strtolower(htmlspecialchars($look['descripcion'])) ?>" data-formalidad="<?= strtolower(htmlspecialchars($look['formalidad'])) ?>">
                        <td class="text-gray-500 text-sm"><?= $look['id'] ?></td>
                        <td><span class="font-medium text-white"><?= htmlspecialchars($look['titulo']) ?></span></td>
                        <td>
                            <?php if ($look['badge']): ?>
                                <span class="badge-status gold"><?= htmlspecialchars($look['badge']) ?></span>
                            <?php else: ?>
                                <span class="text-gray-500 text-xs">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="text-gray-300"><?= htmlspecialchars($look['formalidad']) ?></span>
                                <span class="text-xs text-gray-500">(<?= (int)$look['formality_width'] ?>%)</span>
                            </div>
                        </td>
                        <td>
                            <?php if (!empty($paleta)): ?>
                                <div class="palette-preview">
                                    <?php foreach ($paleta as $color): ?>
                                        <span class="dot" style="background: <?= htmlspecialchars($color) ?>;"></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-gray-500 text-xs">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition">
                                <button onclick="editDresscode(<?= $look['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteDresscode(<?= $look['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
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
<div id="dresscodeModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-tshirt"></i> Nuevo look</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('dresscodeModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_dresscode.php" id="dresscodeForm" novalidate>
                    <input type="hidden" name="id" id="dresscodeId" value="0">
                    
                    <!-- TÍTULO -->
                    <div class="form-group">
                        <label for="titulo">Título <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Chic Playero, Black Tie Opcional, Blanco Total...</span>
                            </span>
                        </label>
                        <input type="text" id="titulo" name="titulo" class="form-control" required placeholder="Ej: Chic Playero" oninput="updatePreview(); validateField(this);">
                    </div>
                    
                    <!-- BADGE -->
                    <div class="form-group">
                        <label for="badge">Badge (etiqueta)
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Recomendado, Ceremonia, Brunch, Recepción...</span>
                            </span>
                        </label>
                        <input type="text" id="badge" name="badge" class="form-control" placeholder="Ej: Recomendado" oninput="updatePreview()">
                    </div>
                    
                    <!-- DESCRIPCIÓN -->
                    <div class="form-group">
                        <label for="descripcion">Descripción
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Descripción breve del look que verán los invitados.</span>
                            </span>
                        </label>
                        <textarea id="descripcion" name="descripcion" class="form-control" rows="2" placeholder="Ej: Elegancia relajada para la bienvenida junto al mar." oninput="updatePreview()"></textarea>
                    </div>
                    
                    <!-- FORMALIDAD -->
                    <div class="form-group">
                        <label for="formalidad">Formalidad
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Informal elegante, Formal, Semi-formal...</span>
                            </span>
                        </label>
                        <input type="text" id="formalidad" name="formalidad" class="form-control" placeholder="Ej: Informal elegante" oninput="updatePreview()">
                    </div>
                    
                    <!-- SLIDER DE FORMALIDAD (ancho) -->
                    <div class="form-group">
                        <label for="formality_width">Nivel de formalidad <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Arrastra el slider para ajustar el nivel: 0% = informal, 100% = muy formal.</span>
                            </span>
                        </label>
                        <div class="range-slider">
                            <input type="range" id="formality_width" name="formality_width" min="0" max="100" value="50" oninput="updatePreview(); document.getElementById('formality_width_label').textContent=this.value+'%'">
                            <div class="range-labels">
                                <span>Informal</span>
                                <span id="formality_width_label">50%</span>
                                <span>Formal</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ICONO (selector visual) -->
                    <div class="form-group">
                        <label>Icono
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Icono que representará el look en la tarjeta.</span>
                            </span>
                        </label>
                        <div class="visual-selector" id="iconSelector">
                            <?php foreach ($iconos as $clase => $label): ?>
                                <div class="option <?= $clase === 'fa-umbrella-beach' ? 'active' : '' ?>" data-value="<?= $clase ?>" onclick="selectIcono('<?= $clase ?>')">
                                    <span class="icon-preview"><i class="fas <?= $clase ?>"></i></span>
                                    <?= $label ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="icono" name="icono" value="fa-umbrella-beach">
                    </div>
                    
                    <!-- GRADIENTE (selector visual) -->
                    <div class="form-group">
                        <label>Gradiente de fondo
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">El degradado de color que aparecerá en la tarjeta del look.</span>
                            </span>
                        </label>
                        <div class="visual-selector" id="gradientSelector">
                            <?php foreach ($gradientes as $key => $grad): ?>
                                <div class="option <?= $key === 'card_1' ? 'active' : '' ?>" data-value="<?= $key ?>" onclick="selectGradiente('<?= $key ?>')">
                                    <span class="gradient-preview" style="background: linear-gradient(135deg, <?= $grad['colors'][0] ?>, <?= $grad['colors'][1] ?>);"></span>
                                    <?= $grad['label'] ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="gradiente_clave" name="gradiente_clave" value="card_1">
                    </div>
                    
                    <!-- PALETA DE COLORES -->
                    <div class="form-group">
                        <label for="paleta_colores">Paleta de colores
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Colores separados por comas. Ej: #f5e6d0, #c4b5a0, #8a7a6a, #d4af37</span>
                            </span>
                        </label>
                        <input type="text" id="paleta_colores_input" class="form-control" placeholder="#f5e6d0, #c4b5a0, #8a7a6a, #d4af37" oninput="updatePalettePreview()">
                        <div class="color-palette-preview" id="palettePreview"></div>
                        <input type="hidden" id="paleta_colores" name="paleta_colores" value="">
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-look-card" id="previewCard">
                        <div class="preview-visual" id="previewVisual" style="background: linear-gradient(135deg, <?= $gradientes['card_1']['colors'][0] ?>, <?= $gradientes['card_1']['colors'][1] ?>);">
                            <span class="preview-icon" id="previewIcon"><i class="fas fa-umbrella-beach"></i></span>
                            <span class="preview-badge" id="previewBadge">Recomendado</span>
                        </div>
                        <div class="preview-body">
                            <div class="preview-title" id="previewTitulo">Título del look</div>
                            <div class="preview-desc" id="previewDesc">Descripción del look</div>
                            <div class="preview-palette" id="previewPalette">
                                <span class="dot" style="background:#f5e6d0;"></span>
                                <span class="dot" style="background:#c4b5a0;"></span>
                                <span class="dot" style="background:#8a7a6a;"></span>
                                <span class="dot" style="background:#d4af37;"></span>
                            </div>
                            <div class="preview-formality">
                                <span class="formality-label" id="previewFormalidadLabel">Informal elegante</span>
                                <div class="formality-bar">
                                    <div class="bar-fill" id="previewBar" style="width: 50%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en la invitación
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('dresscodeModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitDresscodeAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitDresscode()" class="btn btn-gold" id="saveBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ dresscode.php cargado (versión ultra amigable)');

// ============================================================
// SELECTORES VISUALES (ICONO Y GRADIENTE)
// ============================================================
function selectIcono(clase) {
    document.querySelectorAll('#iconSelector .option').forEach(el => el.classList.remove('active'));
    document.querySelector('#iconSelector .option[data-value="' + clase + '"]').classList.add('active');
    document.getElementById('icono').value = clase;
    updatePreview();
}

function selectGradiente(clave) {
    document.querySelectorAll('#gradientSelector .option').forEach(el => el.classList.remove('active'));
    document.querySelector('#gradientSelector .option[data-value="' + clave + '"]').classList.add('active');
    document.getElementById('gradiente_clave').value = clave;
    updatePreview();
}

// ============================================================
// PREVIEW DE PALETA DE COLORES
// ============================================================
function updatePalettePreview() {
    var input = document.getElementById('paleta_colores_input');
    var preview = document.getElementById('palettePreview');
    var hidden = document.getElementById('paleta_colores');
    var colors = input.value.split(',').map(function(c) { return c.trim(); }).filter(function(c) { return c !== ''; });
    
    hidden.value = JSON.stringify(colors);
    
    if (colors.length === 0) {
        preview.innerHTML = '<span style="font-size:0.7rem; color:#5a554f;">Añade colores separados por comas</span>';
        return;
    }
    
    var html = '';
    colors.forEach(function(color) {
        html += '<span class="color-chip" style="background: ' + color + ';"></span>';
    });
    preview.innerHTML = html;
    updatePreview();
}

// ============================================================
// PREVIEW EN VIVO
// ============================================================
function updatePreview() {
    var titulo = document.getElementById('titulo').value || 'Título del look';
    var desc = document.getElementById('descripcion').value || 'Descripción del look';
    var badge = document.getElementById('badge').value || 'Recomendado';
    var formalidad = document.getElementById('formalidad').value || 'Informal elegante';
    var width = document.getElementById('formality_width').value || 50;
    var icono = document.getElementById('icono').value || 'fa-umbrella-beach';
    var gradiente = document.getElementById('gradiente_clave').value || 'card_1';
    
    var gradientes = <?= json_encode($gradientes) ?>;
    var colors = gradientes[gradiente]?.colors || ['#1a2a3a', '#2a4a5a'];
    
    document.getElementById('previewTitulo').textContent = titulo;
    document.getElementById('previewDesc').textContent = desc;
    document.getElementById('previewBadge').textContent = badge;
    document.getElementById('previewFormalidadLabel').textContent = formalidad;
    document.getElementById('previewBar').style.width = width + '%';
    document.getElementById('previewIcon').innerHTML = '<i class="fas ' + icono + '"></i>';
    document.getElementById('previewVisual').style.background = 'linear-gradient(135deg, ' + colors[0] + ', ' + colors[1] + ')';
    
    // Paleta
    var paletteInput = document.getElementById('paleta_colores_input');
    var colorsArray = paletteInput.value.split(',').map(function(c) { return c.trim(); }).filter(function(c) { return c !== ''; });
    var paletteContainer = document.getElementById('previewPalette');
    if (colorsArray.length > 0) {
        var html = '';
        colorsArray.forEach(function(color) {
            html += '<span class="dot" style="background: ' + color + ';"></span>';
        });
        paletteContainer.innerHTML = html;
    } else {
        paletteContainer.innerHTML = '<span style="font-size:0.7rem; color:#5a554f;">Sin colores</span>';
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
function openDresscodeModal(id) {
    var modal = document.getElementById('dresscodeModal');
    if (id) {
        editDresscode(id);
        return;
    }
    document.getElementById('dresscodeForm').reset();
    document.getElementById('dresscodeId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-tshirt"></i> Nuevo look';
    document.getElementById('titulo').value = '';
    document.getElementById('badge').value = '';
    document.getElementById('descripcion').value = '';
    document.getElementById('formalidad').value = '';
    document.getElementById('formality_width').value = 50;
    document.getElementById('formality_width_label').textContent = '50%';
    document.getElementById('paleta_colores_input').value = '';
    document.getElementById('paleta_colores').value = '';
    document.getElementById('palettePreview').innerHTML = '<span style="font-size:0.7rem; color:#5a554f;">Añade colores separados por comas</span>';
    selectIcono('fa-umbrella-beach');
    selectGradiente('card_1');
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-valid', 'is-invalid'));
    updatePalettePreview();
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

function editDresscode(id) {
    fetch('actions/get_dresscode.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var d = data.data;
                document.getElementById('dresscodeId').value = d.id;
                document.getElementById('titulo').value = d.titulo;
                document.getElementById('badge').value = d.badge || '';
                document.getElementById('descripcion').value = d.descripcion || '';
                document.getElementById('formalidad').value = d.formalidad || '';
                document.getElementById('formality_width').value = d.formality_width || 50;
                document.getElementById('formality_width_label').textContent = (d.formality_width || 50) + '%';
                try {
                    var paleta = JSON.parse(d.paleta_colores);
                    if (Array.isArray(paleta)) {
                        document.getElementById('paleta_colores_input').value = paleta.join(', ');
                    }
                } catch(e) {
                    document.getElementById('paleta_colores_input').value = d.paleta_colores || '';
                }
                selectIcono(d.icono || 'fa-umbrella-beach');
                selectGradiente(d.gradiente_clave || 'card_1');
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + d.titulo;
                updatePalettePreview();
                updatePreview();
                document.getElementById('dresscodeModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar el look', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// GUARDAR
// ============================================================
function submitDresscode() {
    var titulo = document.getElementById('titulo').value.trim();
    if (!titulo) {
        document.getElementById('titulo').focus();
        document.getElementById('titulo').classList.add('is-invalid');
        showToast('El título es obligatorio', 'error');
        return;
    }
    // Sincronizar paleta
    updatePalettePreview();
    document.getElementById('dresscodeForm').submit();
}

function submitDresscodeAndStay() {
    var titulo = document.getElementById('titulo').value.trim();
    if (!titulo) {
        document.getElementById('titulo').focus();
        document.getElementById('titulo').classList.add('is-invalid');
        showToast('El título es obligatorio', 'error');
        return;
    }
    // Sincronizar paleta
    updatePalettePreview();
    
    var formData = new FormData(document.getElementById('dresscodeForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitDresscodeAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('dresscodeForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('dresscodeId').value = nuevoId;
            if (document.getElementById('dresscodeId').value === '0' || !document.getElementById('dresscodeId').value) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + titulo;
            }
            editDresscode(nuevoId);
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
async function deleteDresscode(id) {
    if (!await confirmDelete('¿Eliminar este look?')) return;
    fetch('actions/delete_dresscode.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.dresscode-card[data-id="' + id + '"]');
            if (card) {
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            filterDresscode();
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// FILTROS Y VISTAS
// ============================================================
function filterDresscode() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var totalVisibles = 0;
    
    document.querySelectorAll('.dresscode-card').forEach(function(card) {
        var titulo = card.dataset.titulo || '';
        var desc = card.dataset.desc || '';
        var formalidad = card.dataset.formalidad || '';
        var match = titulo.includes(query) || desc.includes(query) || formalidad.includes(query);
        card.style.display = match ? '' : 'none';
        if (match) totalVisibles++;
    });
    
    document.querySelectorAll('#tableBody tr').forEach(function(row) {
        var titulo = row.dataset.titulo || '';
        var desc = row.dataset.desc || '';
        var formalidad = row.dataset.formalidad || '';
        var match = titulo.includes(query) || desc.includes(query) || formalidad.includes(query);
        row.style.display = match ? '' : 'none';
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' looks';
}

function setView(view) {
    var grid = document.getElementById('dresscodeGrid');
    var table = document.getElementById('dresscodeTable');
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
// INICIALIZACIÓN
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
    filterDresscode();
    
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
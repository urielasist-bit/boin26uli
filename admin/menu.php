<?php
// menu.php - Gestión del menú (Versión Ultra Amigable)
$page_title = 'Menú';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// Obtener categorías y platos
$stmt = $pdo->query("SELECT * FROM menu_categorias ORDER BY orden ASC");
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categorias as &$cat) {
    $stmt2 = $pdo->prepare("SELECT * FROM menu_platos WHERE categoria_id = ? ORDER BY orden ASC");
    $stmt2->execute([$cat['id']]);
    $cat['platos'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}
unset($cat);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS
// ============================================================
$total_categorias = count($categorias);
$total_platos = 0;
$categoria_con_mas_platos = null;
$max_platos = 0;
$plato_mas_largo = null;
$max_caracteres = 0;

foreach ($categorias as $cat) {
    $count = count($cat['platos']);
    $total_platos += $count;
    if ($count > $max_platos) {
        $max_platos = $count;
        $categoria_con_mas_platos = $cat;
    }
    foreach ($cat['platos'] as $plato) {
        $len = strlen($plato['nombre']);
        if ($len > $max_caracteres) {
            $max_caracteres = $len;
            $plato_mas_largo = $plato;
        }
    }
}

// Colores predefinidos para categorías (amigables)
$colores_disponibles = [
    '#d4af37' => 'Dorado',
    '#e74c3c' => 'Rojo',
    '#2980b9' => 'Azul',
    '#27ae60' => 'Verde',
    '#8e44ad' => 'Púrpura',
    '#f39c12' => 'Naranja',
];

// Iconos predefinidos para categorías
$iconos_disponibles = [
    'fa-utensils' => '🍽️ Utensilios',
    'fa-pizza-slice' => '🍕 Pizza',
    'fa-fish' => '🐟 Pescado',
    'fa-drumstick-bite' => '🍗 Pollo',
    'fa-carrot' => '🥕 Vegetales',
    'fa-wine-bottle' => '🍷 Vino',
    'fa-cocktail' => '🍹 Cóctel',
    'fa-ice-cream' => '🍦 Helado',
    'fa-bread' => '🍞 Pan',
    'fa-cheese' => '🧀 Queso',
];

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA MENÚ (Ultra Amigable)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-menu {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-menu:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-menu .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-menu .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-menu .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-menu .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-menu .stat-sub .gold { color: #d4af37; }

/* --- Tarjetas de categorías (estilo Hoteles) --- */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1.8rem;
}
.menu-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.menu-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.menu-card .menu-card-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    background: rgba(212, 175, 55, 0.02);
}
.menu-card .menu-card-header .menu-category-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: #f5f0eb;
    letter-spacing: 0.02em;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.menu-card .menu-card-header .menu-category-name .cat-icon {
    font-size: 1.2rem;
}
.menu-card .menu-card-header .menu-category-badge {
    font-size: 0.6rem;
    padding: 0.15rem 0.8rem;
    border-radius: 50px;
    background: rgba(212,175,55,0.12);
    color: #d4af37;
    border: 1px solid rgba(212,175,55,0.15);
    font-weight: 400;
}
.menu-card .menu-card-header .menu-category-actions {
    display: flex;
    gap: 0.3rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.menu-card:hover .menu-card-header .menu-category-actions {
    opacity: 1;
}
.menu-card .menu-card-header .menu-category-actions .btn-icon {
    background: none;
    border: none;
    padding: 0.15rem 0.4rem;
    color: #8a8580;
    cursor: pointer;
    font-size: 0.8rem;
    border-radius: 4px;
    transition: all 0.2s ease;
}
.menu-card .menu-card-header .menu-category-actions .btn-icon:hover {
    background: rgba(255,255,255,0.05);
}
.menu-card .menu-card-header .menu-category-actions .btn-edit:hover {
    color: #d4af37;
}
.menu-card .menu-card-header .menu-category-actions .btn-delete:hover {
    color: #e74c3c;
}
.menu-card .menu-card-header .menu-category-actions .btn-add:hover {
    color: #27ae60;
}

.menu-card .menu-card-body {
    padding: 0.5rem 1.5rem 1rem 1.5rem;
    flex: 1;
}
.menu-card .menu-card-body .plato-list {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
}
.menu-card .menu-card-body .plato-item {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
    padding: 0.3rem 0.5rem;
    border-radius: 6px;
    transition: background 0.2s ease;
    gap: 0.5rem;
}
.menu-card .menu-card-body .plato-item:hover {
    background: rgba(255,255,255,0.02);
}
.menu-card .menu-card-body .plato-item .plato-nombre {
    font-size: 0.9rem;
    color: #c8c2bc;
    font-weight: 300;
}
.menu-card .menu-card-body .plato-item .plato-actions {
    display: flex;
    gap: 0.2rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.menu-card .menu-card-body .plato-item:hover .plato-actions {
    opacity: 1;
}
.menu-card .menu-card-body .plato-item .plato-actions .btn-icon {
    background: none;
    border: none;
    padding: 0.1rem 0.3rem;
    color: #8a8580;
    cursor: pointer;
    font-size: 0.7rem;
    border-radius: 4px;
    transition: all 0.2s ease;
}
.menu-card .menu-card-body .plato-item .plato-actions .btn-icon:hover {
    background: rgba(255,255,255,0.03);
}
.menu-card .menu-card-body .plato-item .plato-actions .btn-edit:hover {
    color: #d4af37;
}
.menu-card .menu-card-body .plato-item .plato-actions .btn-delete:hover {
    color: #e74c3c;
}
.menu-card .menu-card-body .plato-empty {
    color: #5a554f;
    font-size: 0.85rem;
    font-style: italic;
    padding: 0.5rem 0;
    text-align: center;
}

/* ===== TABLA (mejorada) ===== */
.table-wrap {
    background: #1a1a1a;
    border: 1px solid rgba(212, 175, 55, 0.06);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    margin-bottom: 2rem;
}
.table-wrap .category-header {
    padding: 1rem 1.5rem;
    background: rgba(212, 175, 55, 0.04);
    border-bottom: 1px solid rgba(212, 175, 55, 0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.8rem;
}
.table-wrap .category-header .category-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 600;
    color: #f5f0eb;
    letter-spacing: 0.02em;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.table-wrap .category-header .category-actions {
    display: flex;
    gap: 0.4rem;
}
.table-wrap .category-header .category-actions .btn-icon {
    background: none;
    border: none;
    padding: 0.3rem 0.6rem;
    color: #8a8580;
    cursor: pointer;
    font-size: 0.9rem;
    border-radius: 4px;
    transition: all 0.2s ease;
}
.table-wrap .category-header .category-actions .btn-icon:hover {
    background: rgba(255,255,255,0.03);
}
.table-wrap .category-header .category-actions .btn-edit:hover {
    color: #d4af37;
}
.table-wrap .category-header .category-actions .btn-delete:hover {
    color: #e74c3c;
}
.table-wrap .category-header .category-actions .btn-add:hover {
    color: #27ae60;
}
.plato-list {
    padding: 0.5rem 0;
}
.plato-item {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
    padding: 0.5rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.02);
    transition: background 0.2s ease;
    gap: 1rem;
}
.plato-item:hover {
    background: rgba(255,255,255,0.02);
}
.plato-item .plato-nombre {
    font-size: 0.95rem;
    color: #c8c2bc;
    font-weight: 300;
}
.plato-item .plato-actions {
    display: flex;
    gap: 0.3rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.plato-item:hover .plato-actions {
    opacity: 1;
}
.plato-item .plato-actions .btn-icon {
    background: none;
    border: none;
    padding: 0.15rem 0.4rem;
    color: #8a8580;
    cursor: pointer;
    font-size: 0.8rem;
    border-radius: 4px;
    transition: all 0.2s ease;
}
.plato-item .plato-actions .btn-icon:hover {
    background: rgba(255,255,255,0.03);
}
.plato-item .plato-actions .btn-edit:hover {
    color: #d4af37;
}
.plato-item .plato-actions .btn-delete:hover {
    color: #e74c3c;
}
.plato-empty {
    padding: 1rem 1.5rem;
    color: #5a554f;
    font-style: italic;
    font-size: 0.9rem;
}

/* ============================================================
   MODALES ULTRA AMIGABLES (SIN PESTAÑAS)
   ============================================================ */
#categoriaModal .modal-content, #platoModal .modal-content {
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
    align-items: flex-start;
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

/* --- Selectores visuales (colores e iconos) --- */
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
.visual-selector .option .color-box {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.1);
}
.visual-selector .option .icon-preview {
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
}

/* --- Preview en vivo --- */
.preview-wrapper { width:100%; max-width:400px; }
.preview-categoria-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s ease;
}
.preview-categoria-card .preview-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.preview-categoria-card .preview-meta {
    font-size: 0.8rem;
    color: #8a8580;
    margin-top: 0.3rem;
}
.preview-categoria-card .preview-platos {
    margin-top: 0.8rem;
    border-top: 1px solid rgba(255,255,255,0.04);
    padding-top: 0.8rem;
}
.preview-categoria-card .preview-platos .preview-plato {
    font-size: 0.85rem;
    color: #c8c2bc;
    padding: 0.15rem 0;
}

.preview-plato-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s ease;
}
.preview-plato-card .preview-nombre {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 500;
    color: #f5f0eb;
}
.preview-plato-card .preview-categoria {
    font-size: 0.8rem;
    color: #d4af37;
    margin-top: 0.2rem;
}
.preview-plato-card .preview-desc {
    font-size: 0.85rem;
    color: #8a8580;
    margin-top: 0.5rem;
    line-height: 1.5;
}
.preview-plato-card .preview-precio {
    display: inline-block;
    margin-top: 0.5rem;
    padding: 0.1rem 0.8rem;
    border: 1px solid rgba(212,175,55,0.15);
    border-radius: 50px;
    color: #d4af37;
    font-size: 0.8rem;
}
.preview-plato-card .preview-dieta {
    font-size: 0.7rem;
    color: #5a554f;
    margin-top: 0.3rem;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .modal-body-flex { flex-direction:column-reverse; overflow-y:auto; max-height:70vh; }
    .modal-form-col { border-right:none; border-top:1px solid rgba(212,175,55,0.04); padding:1.2rem; max-height:60vh; overflow-y:auto; }
    .modal-preview-col { padding:1.2rem; border-left:none; border-bottom:1px solid rgba(212,175,55,0.04); min-height:200px; }
    .preview-wrapper { max-width:100%; }
    .stats-grid-menu { grid-template-columns:1fr 1fr; }
    .menu-grid { grid-template-columns:1fr; }
    .menu-card .menu-card-header .menu-category-actions { opacity:1; }
    .menu-card .menu-card-body .plato-item .plato-actions { opacity:1; }
    .visual-selector .option { font-size:0.7rem; padding:0.2rem 0.6rem; }
}
@media (max-width: 480px) {
    .stats-grid-menu { grid-template-columns:1fr; }
    .modal-header-premium .status-badge { display:none; }
    .modal-form-col { padding:1rem; }
    .menu-card .menu-card-header .menu-category-name { font-size:1.1rem; }
    .visual-selector .option .color-box { width:16px; height:16px; }
    .visual-selector .option .icon-preview { font-size:1rem; width:20px; }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA Y ESTADÍSTICAS -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-utensils text-[#d4af37]"></i> Menú
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona las categorías y platos del menú de la boda.</p>
    </div>
    <button onclick="openCategoriaModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nueva categoría
    </button>
</div>

<div class="stats-grid-menu">
    <div class="stat-card-menu">
        <span class="stat-icon"><i class="fas fa-tag"></i></span>
        <div class="stat-number"><?= $total_categorias ?></div>
        <div class="stat-label">Categorías</div>
        <div class="stat-sub"><?= $total_categorias > 0 ? 'Activas' : 'Sin categorías' ?></div>
    </div>
    <div class="stat-card-menu">
        <span class="stat-icon"><i class="fas fa-utensil-spoon"></i></span>
        <div class="stat-number"><?= $total_platos ?></div>
        <div class="stat-label">Platos totales</div>
        <div class="stat-sub">
            <?php if ($total_platos > 0): ?>
                Promedio: <?= round($total_platos / max(1, $total_categorias), 1) ?> por categoría
            <?php else: ?>
                Sin platos aún
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-menu">
        <span class="stat-icon"><i class="fas fa-crown"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $categoria_con_mas_platos ? htmlspecialchars($categoria_con_mas_platos['nombre']) : '—' ?>
        </div>
        <div class="stat-label">Categoría con más platos</div>
        <div class="stat-sub">
            <?php if ($categoria_con_mas_platos): ?>
                <?= $max_platos ?> platos
            <?php else: ?>
                Sin categorías
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-menu">
        <span class="stat-icon"><i class="fas fa-arrow-right"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $plato_mas_largo ? htmlspecialchars($plato_mas_largo['nombre']) : '—' ?>
        </div>
        <div class="stat-label">Plato más largo</div>
        <div class="stat-sub">
            <?php if ($plato_mas_largo): ?>
                <?= $max_caracteres ?> caracteres
            <?php else: ?>
                Sin platos
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- BARRA DE HERRAMIENTAS -->
<!-- ============================================================ -->
<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">
    <div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">
        <i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>
        <input type="text" id="searchInput" placeholder="Buscar plato o categoría..." oninput="filterMenu()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">
        <button class="active" id="viewCards" onclick="setView('cards')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-th-large"></i> Tarjetas
        </button>
        <button id="viewTable" onclick="setView('table')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-list"></i> Tabla
        </button>
    </div>
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_platos ?> platos</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS -->
<!-- ============================================================ -->
<div id="menuContainer">
    <div class="menu-grid" id="menuGrid">
        <?php if (empty($categorias)): ?>
            <div class="text-center py-12 text-gray-400" style="grid-column: 1 / -1;">
                <i class="fas fa-utensils text-4xl block mb-3 opacity-20"></i>
                No hay categorías. <button onclick="openCategoriaModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
            </div>
        <?php else: ?>
            <?php foreach ($categorias as $cat): ?>
            <div class="menu-card" data-categoria="<?= strtolower(htmlspecialchars($cat['nombre'])) ?>">
                <div class="menu-card-header">
                    <div>
                        <span class="menu-category-name">
                            <?php if (!empty($cat['icono'])): ?>
                                <span class="cat-icon" style="color:<?= $cat['color'] ?? '#d4af37' ?>;">
                                    <i class="fas <?= htmlspecialchars($cat['icono']) ?>"></i>
                                </span>
                            <?php endif; ?>
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </span>
                        <span class="menu-category-badge"><?= count($cat['platos']) ?> platos</span>
                    </div>
                    <div class="menu-category-actions">
                        <button class="btn-icon btn-add" onclick="openPlatoModal(<?= $cat['id'] ?>)" title="Añadir plato">
                            <i class="fas fa-plus-circle"></i>
                        </button>
                        <button class="btn-icon btn-edit" onclick="editCategoria(<?= $cat['id'] ?>)" title="Editar categoría">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-delete" onclick="deleteCategoria(<?= $cat['id'] ?>)" title="Eliminar categoría">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="menu-card-body">
                    <div class="plato-list">
                        <?php if (empty($cat['platos'])): ?>
                            <div class="plato-empty">No hay platos en esta categoría.</div>
                        <?php else: ?>
                            <?php foreach ($cat['platos'] as $plato): ?>
                            <div class="plato-item" data-plato="<?= strtolower(htmlspecialchars($plato['nombre'])) ?>">
                                <span class="plato-nombre"><?= htmlspecialchars($plato['nombre']) ?></span>
                                <div class="plato-actions">
                                    <button class="btn-icon btn-edit" onclick="editPlato(<?= $plato['id'] ?>)" title="Editar plato">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" onclick="deletePlato(<?= $plato['id'] ?>)" title="Eliminar plato">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA -->
<!-- ============================================================ -->
<div id="menuTable" style="display:none;" class="table-wrap mt-4">
    <?php if (empty($categorias)): ?>
        <div class="text-center py-12 text-gray-400">
            <i class="fas fa-utensils text-4xl block mb-3 opacity-20"></i>
            No hay categorías. <button onclick="openCategoriaModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
        </div>
    <?php else: ?>
        <?php foreach ($categorias as $cat): ?>
        <div data-categoria="<?= strtolower(htmlspecialchars($cat['nombre'])) ?>">
            <div class="category-header">
                <span class="category-title">
                    <?php if (!empty($cat['icono'])): ?>
                        <span style="color:<?= $cat['color'] ?? '#d4af37' ?>;">
                            <i class="fas <?= htmlspecialchars($cat['icono']) ?>"></i>
                        </span>
                    <?php endif; ?>
                    <?= htmlspecialchars($cat['nombre']) ?>
                </span>
                <div class="category-actions">
                    <button class="btn-icon btn-add" onclick="openPlatoModal(<?= $cat['id'] ?>)" title="Añadir plato">
                        <i class="fas fa-plus-circle"></i>
                    </button>
                    <button class="btn-icon btn-edit" onclick="editCategoria(<?= $cat['id'] ?>)" title="Editar categoría">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-icon btn-delete" onclick="deleteCategoria(<?= $cat['id'] ?>)" title="Eliminar categoría">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="plato-list">
                <?php if (empty($cat['platos'])): ?>
                    <div class="plato-empty">No hay platos en esta categoría.</div>
                <?php else: ?>
                    <?php foreach ($cat['platos'] as $plato): ?>
                    <div class="plato-item" data-plato="<?= strtolower(htmlspecialchars($plato['nombre'])) ?>">
                        <span class="plato-nombre"><?= htmlspecialchars($plato['nombre']) ?></span>
                        <div class="plato-actions">
                            <button class="btn-icon btn-edit" onclick="editPlato(<?= $plato['id'] ?>)" title="Editar plato">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <button class="btn-icon btn-delete" onclick="deletePlato(<?= $plato['id'] ?>)" title="Eliminar plato">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ============================================================ -->
<!-- MODAL: CATEGORÍA (ULTRA AMIGABLE, SIN PESTAÑAS) -->
<!-- ============================================================ -->
<div id="categoriaModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="categoriaModalTitle"><i class="fas fa-tag"></i> Nueva categoría</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('categoriaModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_categoria.php" id="categoriaForm" novalidate>
                    <input type="hidden" name="id" id="categoriaId" value="0">
                    <input type="hidden" name="color" id="categoriaColorHidden" value="#d4af37">
                    <input type="hidden" name="icono" id="categoriaIconoHidden" value="fa-utensils">
                    
                    <!-- INFORMACIÓN BÁSICA -->
                    <div class="form-group">
                        <label for="cat_nombre">Nombre de la categoría <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Entrantes, Platos principales, Postres, Bebidas...</span>
                            </span>
                        </label>
                        <input type="text" id="cat_nombre" name="nombre" class="form-control" required placeholder="Ej: Entrantes" oninput="updateCategoriaPreview(); validateField(this);">
                    </div>
                    
                    <!-- COLOR -->
                    <div class="form-group">
                        <label>Color de la categoría
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Elige el color que identificará a esta categoría en el menú.</span>
                            </span>
                        </label>
                        <div class="visual-selector" id="colorSelector">
                            <?php foreach ($colores_disponibles as $hex => $nombre): ?>
                                <div class="option <?= $hex === '#d4af37' ? 'active' : '' ?>" 
                                     data-value="<?= $hex ?>" 
                                     onclick="selectColor('<?= $hex ?>')">
                                    <span class="color-box" style="background:<?= $hex ?>;"></span>
                                    <?= $nombre ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- ICONO -->
                    <div class="form-group">
                        <label>Icono de la categoría
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Elige un icono que represente a esta categoría.</span>
                            </span>
                        </label>
                        <div class="visual-selector" id="iconSelector">
                            <?php foreach ($iconos_disponibles as $clase => $label): ?>
                                <div class="option <?= $clase === 'fa-utensils' ? 'active' : '' ?>" 
                                     data-value="<?= $clase ?>" 
                                     onclick="selectIcono('<?= $clase ?>')">
                                    <span class="icon-preview"><i class="fas <?= $clase ?>"></i></span>
                                    <?= $label ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- DESCRIPCIÓN -->
                    <div class="form-group">
                        <label for="cat_descripcion">Descripción (opcional)
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Breve descripción que aparecerá debajo del nombre de la categoría.</span>
                            </span>
                        </label>
                        <input type="text" id="cat_descripcion" class="form-control" placeholder="Ej: Platos fríos para comenzar la velada" oninput="updateCategoriaPreview()">
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-categoria-card" id="categoriaPreviewCard">
                        <div class="preview-title" id="previewCategoriaNombre">
                            <span id="previewCategoriaIcono" style="color:#d4af37;"><i class="fas fa-utensils"></i></span>
                            Nombre de la categoría
                        </div>
                        <div class="preview-meta" id="previewCategoriaDesc">Descripción de la categoría</div>
                        <div class="preview-platos">
                            <div style="color:#5a554f; font-size:0.75rem;">Los platos se mostrarán aquí al guardar</div>
                        </div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en la invitación
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('categoriaModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitCategoriaAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitCategoria()" class="btn btn-gold" id="saveCategoriaBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: PLATO (ULTRA AMIGABLE, SIN PESTAÑAS) -->
<!-- ============================================================ -->
<div id="platoModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="platoModalTitle"><i class="fas fa-utensil-spoon"></i> Nuevo plato</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('platoModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_plato.php" id="platoForm" novalidate>
                    <input type="hidden" name="id" id="platoId" value="0">
                    <input type="hidden" name="descripcion" id="platoDescripcionHidden" value="">
                    <input type="hidden" name="precio" id="platoPrecioHidden" value="">
                    <input type="hidden" name="dieta" id="platoDietaHidden" value="">
                    
                    <!-- CATEGORÍA -->
                    <div class="form-group">
                        <label for="plato_categoria_select">Categoría <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Selecciona a qué categoría pertenece este plato.</span>
                            </span>
                        </label>
                        <select id="plato_categoria_select" name="categoria_id" class="form-control" required onchange="updatePlatoPreview()">
                            <option value="">Seleccionar categoría</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- NOMBRE -->
                    <div class="form-group">
                        <label for="plato_nombre">Nombre del plato <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Carpaccio de salmón, Solomillo de ternera...</span>
                            </span>
                        </label>
                        <input type="text" id="plato_nombre" name="nombre" class="form-control" required placeholder="Ej: Carpaccio de salmón" oninput="updatePlatoPreview(); validateField(this);">
                    </div>
                    
                    <!-- DESCRIPCIÓN -->
                    <div class="form-group">
                        <label for="plato_descripcion_input">Descripción (opcional)
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Describe el plato para que los invitados sepan qué contiene.</span>
                            </span>
                        </label>
                        <textarea id="plato_descripcion_input" class="form-control" rows="3" placeholder="Ej: Carpaccio de salmón marinado con cítricos y aguacate" oninput="updatePlatoPreview(); document.getElementById('platoDescripcionHidden').value=this.value;"></textarea>
                    </div>
                    
                    <!-- PRECIO -->
                    <div class="form-group">
                        <label for="plato_precio_input">Precio (opcional)
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: $12.50</span>
                            </span>
                        </label>
                        <input type="text" id="plato_precio_input" class="form-control" placeholder="Ej: $12.50" oninput="updatePlatoPreview(); document.getElementById('platoPrecioHidden').value=this.value;">
                    </div>
                    
                    <!-- DIETA -->
                    <div class="form-group">
                        <label for="plato_dieta_select">Información dietética (opcional)
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Indica si el plato es apto para personas con restricciones alimentarias.</span>
                            </span>
                        </label>
                        <select id="plato_dieta_select" class="form-control" onchange="updatePlatoPreview(); document.getElementById('platoDietaHidden').value=this.value;">
                            <option value="">Sin información</option>
                            <option value="Sin gluten">Sin gluten</option>
                            <option value="Vegetariano">Vegetariano</option>
                            <option value="Vegano">Vegano</option>
                            <option value="Apto para celíacos">Apto para celíacos</option>
                            <option value="Sin lactosa">Sin lactosa</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-plato-card" id="platoPreviewCard">
                        <div class="preview-nombre" id="previewPlatoNombre">Nombre del plato</div>
                        <div class="preview-categoria" id="previewPlatoCategoria">📍 Categoría</div>
                        <div class="preview-desc" id="previewPlatoDesc">Descripción del plato</div>
                        <div class="preview-precio" id="previewPlatoPrecio">Sin precio</div>
                        <div class="preview-dieta" id="previewPlatoDieta">Sin información dietética</div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en la invitación
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('platoModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitPlatoAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitPlato()" class="btn btn-gold" id="savePlatoBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ menu.php cargado (versión ultra amigable)');

// ============================================================
// SELECTORES VISUALES (COLOR E ICONO)
// ============================================================
function selectColor(hex) {
    document.querySelectorAll('#colorSelector .option').forEach(el => el.classList.remove('active'));
    document.querySelector(`#colorSelector .option[data-value="${hex}"]`).classList.add('active');
    document.getElementById('categoriaColorHidden').value = hex;
    updateCategoriaPreview();
}

function selectIcono(clase) {
    document.querySelectorAll('#iconSelector .option').forEach(el => el.classList.remove('active'));
    document.querySelector(`#iconSelector .option[data-value="${clase}"]`).classList.add('active');
    document.getElementById('categoriaIconoHidden').value = clase;
    updateCategoriaPreview();
}

// ============================================================
// PREVIEW CATEGORÍA
// ============================================================
function updateCategoriaPreview() {
    var nombre = document.getElementById('cat_nombre').value || 'Nombre de la categoría';
    var desc = document.getElementById('cat_descripcion').value || 'Descripción de la categoría';
    var color = document.getElementById('categoriaColorHidden').value || '#d4af37';
    var icono = document.getElementById('categoriaIconoHidden').value || 'fa-utensils';
    
    document.getElementById('previewCategoriaNombre').innerHTML = 
        '<span id="previewCategoriaIcono" style="color:' + color + ';"><i class="fas ' + icono + '"></i></span> ' + nombre;
    document.getElementById('previewCategoriaDesc').textContent = desc;
}

// ============================================================
// PREVIEW PLATO
// ============================================================
function updatePlatoPreview() {
    var nombre = document.getElementById('plato_nombre').value || 'Nombre del plato';
    var select = document.getElementById('plato_categoria_select');
    var categoriaText = select.options[select.selectedIndex]?.text || 'Categoría';
    var desc = document.getElementById('plato_descripcion_input').value || 'Descripción del plato';
    var precio = document.getElementById('plato_precio_input').value || '';
    var dieta = document.getElementById('plato_dieta_select').value || '';
    
    document.getElementById('platoDescripcionHidden').value = desc;
    document.getElementById('platoPrecioHidden').value = precio;
    document.getElementById('platoDietaHidden').value = dieta;
    
    document.getElementById('previewPlatoNombre').textContent = nombre;
    document.getElementById('previewPlatoCategoria').textContent = '📍 ' + categoriaText;
    document.getElementById('previewPlatoDesc').textContent = desc;
    document.getElementById('previewPlatoPrecio').textContent = precio || 'Sin precio';
    document.getElementById('previewPlatoDieta').textContent = dieta || 'Sin información dietética';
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
// MODAL CATEGORÍA
// ============================================================
function openCategoriaModal(id) {
    var modal = document.getElementById('categoriaModal');
    if (id) {
        editCategoria(id);
        return;
    }
    document.getElementById('categoriaForm').reset();
    document.getElementById('categoriaId').value = '0';
    document.getElementById('categoriaModalTitle').innerHTML = '<i class="fas fa-tag"></i> Nueva categoría';
    document.getElementById('cat_nombre').value = '';
    document.getElementById('cat_descripcion').value = '';
    selectColor('#d4af37');
    selectIcono('fa-utensils');
    updateCategoriaPreview();
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function editCategoria(id) {
    fetch('actions/get_categoria.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('categoriaId').value = data.data.id;
                document.getElementById('cat_nombre').value = data.data.nombre;
                document.getElementById('cat_descripcion').value = data.data.descripcion || '';
                // Seleccionar color e icono guardados
                if (data.data.color) selectColor(data.data.color);
                if (data.data.icono) selectIcono(data.data.icono);
                document.getElementById('categoriaModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar categoría';
                updateCategoriaPreview();
                document.getElementById('categoriaModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar la categoría', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

async function deleteCategoria(id) {
    if (!await confirmDelete('¿Eliminar esta categoría y todos sus platos?')) return;
    fetch('actions/delete_categoria.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.menu-card[data-categoria]')?.closest('.menu-card');
            if (card) {
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            setTimeout(function() { location.reload(); }, 500);
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

function submitCategoria() {
    var nombre = document.getElementById('cat_nombre').value.trim();
    if (!nombre) {
        document.getElementById('cat_nombre').focus();
        document.getElementById('cat_nombre').classList.add('is-invalid');
        showToast('El nombre de la categoría es obligatorio', 'error');
        return;
    }
    // Asegurar que los campos ocultos tengan valores
    document.getElementById('categoriaForm').submit();
}

function submitCategoriaAndStay() {
    var nombre = document.getElementById('cat_nombre').value.trim();
    if (!nombre) {
        document.getElementById('cat_nombre').focus();
        document.getElementById('cat_nombre').classList.add('is-invalid');
        showToast('El nombre de la categoría es obligatorio', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('categoriaForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitCategoriaAndStay"]');
    var saveBtn = document.getElementById('saveCategoriaBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('categoriaForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('categoriaId').value = nuevoId;
            if (document.getElementById('categoriaId').value === '0' || !document.getElementById('categoriaId').value) {
                document.getElementById('categoriaModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + nombre;
            }
            editCategoria(nuevoId);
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
// MODAL PLATO
// ============================================================
function openPlatoModal(categoriaId) {
    var modal = document.getElementById('platoModal');
    document.getElementById('platoForm').reset();
    document.getElementById('platoId').value = '0';
    document.getElementById('platoModalTitle').innerHTML = '<i class="fas fa-utensil-spoon"></i> Nuevo plato';
    document.getElementById('plato_categoria_select').value = categoriaId || '';
    document.getElementById('plato_nombre').value = '';
    document.getElementById('plato_descripcion_input').value = '';
    document.getElementById('plato_precio_input').value = '';
    document.getElementById('plato_dieta_select').value = '';
    document.getElementById('platoDescripcionHidden').value = '';
    document.getElementById('platoPrecioHidden').value = '';
    document.getElementById('platoDietaHidden').value = '';
    updatePlatoPreview();
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function editPlato(id) {
    fetch('actions/get_plato.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('platoId').value = data.data.id;
                document.getElementById('plato_categoria_select').value = data.data.categoria_id;
                document.getElementById('plato_nombre').value = data.data.nombre;
                document.getElementById('plato_descripcion_input').value = data.data.descripcion || '';
                document.getElementById('plato_precio_input').value = data.data.precio || '';
                document.getElementById('plato_dieta_select').value = data.data.dieta || '';
                document.getElementById('platoModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar plato';
                updatePlatoPreview();
                document.getElementById('platoModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar el plato', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

async function deletePlato(id) {
    if (!await confirmDelete('¿Eliminar este plato?')) return;
    fetch('actions/delete_plato.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            // Eliminar de la tarjeta
            var row = document.querySelector(`.plato-item button[onclick*="editPlato(${id})"]`)?.closest('.plato-item');
            if (row) {
                row.style.transition = 'all 0.3s';
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                setTimeout(function() { row.remove(); }, 300);
            }
            // Si no quedan platos en la categoría
            var container = row?.closest('.plato-list');
            if (container && container.querySelectorAll('.plato-item').length === 0) {
                container.innerHTML = '<div class="plato-empty">No hay platos en esta categoría.</div>';
            }
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

function submitPlato() {
    var nombre = document.getElementById('plato_nombre').value.trim();
    var categoria = document.getElementById('plato_categoria_select').value;
    if (!nombre) {
        document.getElementById('plato_nombre').focus();
        document.getElementById('plato_nombre').classList.add('is-invalid');
        showToast('El nombre del plato es obligatorio', 'error');
        return;
    }
    if (!categoria) {
        document.getElementById('plato_categoria_select').focus();
        document.getElementById('plato_categoria_select').classList.add('is-invalid');
        showToast('Selecciona una categoría', 'error');
        return;
    }
    // Asegurar que los campos ocultos tengan valores
    document.getElementById('platoDescripcionHidden').value = document.getElementById('plato_descripcion_input').value;
    document.getElementById('platoPrecioHidden').value = document.getElementById('plato_precio_input').value;
    document.getElementById('platoDietaHidden').value = document.getElementById('plato_dieta_select').value;
    document.getElementById('platoForm').submit();
}

function submitPlatoAndStay() {
    var nombre = document.getElementById('plato_nombre').value.trim();
    var categoria = document.getElementById('plato_categoria_select').value;
    if (!nombre) {
        document.getElementById('plato_nombre').focus();
        document.getElementById('plato_nombre').classList.add('is-invalid');
        showToast('El nombre del plato es obligatorio', 'error');
        return;
    }
    if (!categoria) {
        document.getElementById('plato_categoria_select').focus();
        document.getElementById('plato_categoria_select').classList.add('is-invalid');
        showToast('Selecciona una categoría', 'error');
        return;
    }
    
    // Sincronizar campos ocultos
    document.getElementById('platoDescripcionHidden').value = document.getElementById('plato_descripcion_input').value;
    document.getElementById('platoPrecioHidden').value = document.getElementById('plato_precio_input').value;
    document.getElementById('platoDietaHidden').value = document.getElementById('plato_dieta_select').value;
    
    var formData = new FormData(document.getElementById('platoForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitPlatoAndStay"]');
    var saveBtn = document.getElementById('savePlatoBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('platoForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('platoId').value = nuevoId;
            if (document.getElementById('platoId').value === '0' || !document.getElementById('platoId').value) {
                document.getElementById('platoModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + nombre;
            }
            editPlato(nuevoId);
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
// FILTROS Y VISTAS
// ============================================================
function filterMenu() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var totalVisibles = 0;
    
    document.querySelectorAll('.menu-card').forEach(function(card) {
        var categoriaNombre = card.dataset.categoria || '';
        var platos = card.querySelectorAll('.plato-item');
        var categoriaVisible = false;
        
        platos.forEach(function(plato) {
            var platoNombre = plato.dataset.plato || '';
            var match = platoNombre.includes(query) || categoriaNombre.includes(query);
            plato.style.display = match ? '' : 'none';
            if (match) categoriaVisible = true;
        });
        
        card.style.display = categoriaVisible ? '' : 'none';
        if (categoriaVisible) {
            totalVisibles += card.querySelectorAll('.plato-item:not([style*="display: none"])').length || 0;
        }
    });
    
    // Para la vista de tabla (si está visible)
    document.querySelectorAll('#menuTable > div').forEach(function(category) {
        var categoriaNombre = category.dataset.categoria || '';
        var platos = category.querySelectorAll('.plato-item');
        var categoriaVisible = false;
        
        platos.forEach(function(plato) {
            var platoNombre = plato.dataset.plato || '';
            var match = platoNombre.includes(query) || categoriaNombre.includes(query);
            plato.style.display = match ? '' : 'none';
            if (match) categoriaVisible = true;
        });
        
        category.style.display = categoriaVisible ? '' : 'none';
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' platos';
}

function setView(view) {
    var grid = document.getElementById('menuGrid');
    var table = document.getElementById('menuTable');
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
// CERRAR MODALES
// ============================================================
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

// ============================================================
// INICIALIZACIÓN
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    updateCategoriaPreview();
    updatePlatoPreview();
    filterMenu();
    
    document.querySelectorAll('input, select, textarea').forEach(function(input) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                var form = this.closest('form');
                var inputs = Array.from(form.querySelectorAll('input, select, textarea'));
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
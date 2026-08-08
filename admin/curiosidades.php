<?php
// curiosidades.php - Gestión de curiosidades del Rincón de los Novios (Versión Premium Ultra Amigable)
$page_title = 'Curiosidades';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// Obtener curiosidades ordenadas
$stmt = $pdo->query("SELECT * FROM curiosidades ORDER BY orden ASC");
$curiosidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS
// ============================================================
$total_curiosidades = count($curiosidades);
$longitudes = [];
$ultima_curiosidad = null;
$curiosidad_mas_larga = null;
$max_longitud = 0;

foreach ($curiosidades as $c) {
    $len = mb_strlen($c['texto'], 'UTF-8');
    $longitudes[] = $len;
    if ($len > $max_longitud) {
        $max_longitud = $len;
        $curiosidad_mas_larga = $c;
    }
    if ($ultima_curiosidad === null || $c['orden'] > $ultima_curiosidad['orden']) {
        $ultima_curiosidad = $c;
    }
}
$promedio_longitud = $total_curiosidades > 0 ? round(array_sum($longitudes) / $total_curiosidades, 1) : 0;

// Iconos para decorar (los mismos que en el frontend)
$iconos_disponibles = ['fa-utensils', 'fa-sun', 'fa-plane', 'fa-music', 'fa-dice', 'fa-shoe-prints', 'fa-heart', 'fa-star', 'fa-camera', 'fa-wine-bottle'];

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA CURIOSIDADES (Ultra Amigable)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-curiosidades {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-curiosidades {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-curiosidades:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-curiosidades .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-curiosidades .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-curiosidades .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-curiosidades .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-curiosidades .stat-sub .gold { color: #d4af37; }

/* --- Tarjetas de curiosidades --- */
.curiosidades-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}
.curiosidad-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.curiosidad-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.curiosidad-card .curiosidad-card-header {
    padding: 0.6rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(212, 175, 55, 0.02);
}
.curiosidad-card .curiosidad-card-header .curiosidad-orden {
    font-size: 0.7rem;
    color: #5a554f;
    font-weight: 400;
}
.curiosidad-card .curiosidad-card-header .curiosidad-icono {
    font-size: 1.2rem;
    color: rgba(212,175,55,0.2);
}
.curiosidad-card .curiosidad-card-body {
    padding: 1rem 1.5rem 1.2rem 1.5rem;
    flex: 1;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}
.curiosidad-card .curiosidad-card-body .curiosidad-icono-grande {
    font-size: 1.8rem;
    color: rgba(212,175,55,0.15);
    flex-shrink: 0;
    width: 40px;
    text-align: center;
}
.curiosidad-card .curiosidad-card-body .curiosidad-texto {
    font-size: 0.95rem;
    color: #c8c2bc;
    line-height: 1.5;
    flex: 1;
}
.curiosidad-card .curiosidad-card-body .curiosidad-texto::before {
    content: '"';
    color: #d4af37;
    opacity: 0.3;
}
.curiosidad-card .curiosidad-card-body .curiosidad-texto::after {
    content: '"';
    color: #d4af37;
    opacity: 0.3;
}
.curiosidad-card .curiosidad-card-actions {
    display: flex;
    gap: 0.3rem;
    justify-content: flex-end;
    padding: 0.6rem 1.2rem 1rem 1.2rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.curiosidad-card:hover .curiosidad-card-actions {
    opacity: 1;
}
.curiosidad-card .curiosidad-card-actions .btn-action {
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
.curiosidad-card .curiosidad-card-actions .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.curiosidad-card .curiosidad-card-actions .btn-action.danger:hover {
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

/* ============================================================
   MODAL ULTRA AMIGABLE (SIN PESTAÑAS)
   ============================================================ */
#curiosidadModal .modal-content {
    max-width: 750px;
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

/* --- Contador de caracteres --- */
.char-counter {
    display: flex;
    justify-content: flex-end;
    font-size: 0.7rem;
    color: #5a554f;
    margin-top: 0.3rem;
}
.char-counter .count {
    font-weight: 500;
}
.char-counter .count.warning {
    color: #f39c12;
}
.char-counter .count.danger {
    color: #e74c3c;
}

/* --- Preview en vivo --- */
.preview-wrapper { width:100%; max-width:400px; }
.preview-curiosidad-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s ease;
}
.preview-curiosidad-card .preview-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.5rem 0;
}
.preview-curiosidad-card .preview-item .preview-icono {
    font-size: 1.8rem;
    color: rgba(212,175,55,0.2);
    width: 40px;
    text-align: center;
    flex-shrink: 0;
}
.preview-curiosidad-card .preview-item .preview-texto {
    font-size: 1rem;
    color: #c8c2bc;
    line-height: 1.5;
}
.preview-curiosidad-card .preview-item .preview-texto::before {
    content: '"';
    color: #d4af37;
    opacity: 0.3;
}
.preview-curiosidad-card .preview-item .preview-texto::after {
    content: '"';
    color: #d4af37;
    opacity: 0.3;
}
.preview-curiosidad-card .preview-orden {
    font-size: 0.7rem;
    color: #5a554f;
    text-align: right;
    margin-top: 0.3rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    padding-top: 0.3rem;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .modal-body-flex { flex-direction:column-reverse; overflow-y:auto; max-height:70vh; }
    .modal-form-col { border-right:none; border-top:1px solid rgba(212,175,55,0.04); padding:1.2rem; max-height:60vh; overflow-y:auto; }
    .modal-preview-col { padding:1.2rem; border-left:none; border-bottom:1px solid rgba(212,175,55,0.04); min-height:200px; }
    .preview-wrapper { max-width:100%; }
    .stats-grid-curiosidades { grid-template-columns:1fr 1fr; }
    .curiosidades-grid { grid-template-columns:1fr; }
    .curiosidad-card .curiosidad-card-actions { opacity:1; }
    .curiosidad-card .curiosidad-card-body { flex-direction:column; align-items:flex-start; gap:0.3rem; }
    .curiosidad-card .curiosidad-card-body .curiosidad-icono-grande { font-size:1.4rem; }
}
@media (max-width: 480px) {
    .stats-grid-curiosidades { grid-template-columns:1fr; }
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
            <i class="fas fa-star text-[#d4af37]"></i> Curiosidades
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona las curiosidades del Rincón de los Novios.</p>
    </div>
    <button onclick="openCuriosidadModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nueva curiosidad
    </button>
</div>

<!-- ===== ESTADÍSTICAS (4 tarjetas) ===== -->
<div class="stats-grid-curiosidades">
    <div class="stat-card-curiosidades">
        <span class="stat-icon"><i class="fas fa-star"></i></span>
        <div class="stat-number"><?= $total_curiosidades ?></div>
        <div class="stat-label">Total curiosidades</div>
        <div class="stat-sub"><?= $total_curiosidades > 0 ? 'En el Rincón de los Novios' : 'Sin curiosidades aún' ?></div>
    </div>
    <div class="stat-card-curiosidades">
        <span class="stat-icon"><i class="fas fa-ruler"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $promedio_longitud ?> <span style="font-size:0.9rem; font-weight:300; color:#8a8580;">caracteres</span>
        </div>
        <div class="stat-label">Longitud promedio</div>
        <div class="stat-sub">Promedio de caracteres por curiosidad</div>
    </div>
    <div class="stat-card-curiosidades">
        <span class="stat-icon"><i class="fas fa-arrow-right"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $curiosidad_mas_larga ? mb_substr(htmlspecialchars($curiosidad_mas_larga['texto']), 0, 20, 'UTF-8') . '…' : '—' ?>
        </div>
        <div class="stat-label">Curiosidad más larga</div>
        <div class="stat-sub">
            <?php if ($curiosidad_mas_larga): ?>
                <?= $max_longitud ?> caracteres
            <?php else: ?>
                Sin curiosidades
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-curiosidades">
        <span class="stat-icon"><i class="fas fa-clock"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $ultima_curiosidad ? mb_substr(htmlspecialchars($ultima_curiosidad['texto']), 0, 18, 'UTF-8') . '…' : '—' ?>
        </div>
        <div class="stat-label">Última curiosidad</div>
        <div class="stat-sub">
            <?php if ($ultima_curiosidad): ?>
                Orden #<?= $ultima_curiosidad['orden'] ?>
            <?php else: ?>
                Sin curiosidades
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
        <input type="text" id="searchInput" placeholder="Buscar curiosidad..." oninput="filterCuriosidades()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">
        <button class="active" id="viewCards" onclick="setView('cards')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-th-large"></i> Tarjetas
        </button>
        <button id="viewTable" onclick="setView('table')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-list"></i> Tabla
        </button>
    </div>
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_curiosidades ?> curiosidades</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS -->
<!-- ============================================================ -->
<div id="curiosidadesContainer">
    <div class="curiosidades-grid" id="curiosidadesGrid">
        <?php if (empty($curiosidades)): ?>
            <div class="text-center py-12 text-gray-400" style="grid-column: 1 / -1;">
                <i class="fas fa-star text-4xl block mb-3 opacity-20"></i>
                No hay curiosidades aún. <button onclick="openCuriosidadModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
            </div>
        <?php else: ?>
            <?php 
            // Asignar un icono aleatorio a cada curiosidad (para mantener la coherencia, usamos el mismo orden que el frontend)
            $iconos = ['fa-utensils', 'fa-sun', 'fa-plane', 'fa-music', 'fa-dice', 'fa-shoe-prints', 'fa-heart', 'fa-star', 'fa-camera', 'fa-wine-bottle'];
            $idx = 0;
            foreach ($curiosidades as $c): 
                $icono = $iconos[$idx % count($iconos)];
                $idx++;
            ?>
            <div class="curiosidad-card" data-id="<?= $c['id'] ?>" data-texto="<?= strtolower(htmlspecialchars($c['texto'])) ?>">
                <div class="curiosidad-card-header">
                    <span class="curiosidad-orden">#<?= $c['orden'] ?></span>
                    <span class="curiosidad-icono"><i class="fas <?= $icono ?>"></i></span>
                </div>
                <div class="curiosidad-card-body">
                    <span class="curiosidad-icono-grande"><i class="fas <?= $icono ?>"></i></span>
                    <span class="curiosidad-texto"><?= htmlspecialchars($c['texto']) ?></span>
                </div>
                <div class="curiosidad-card-actions">
                    <button class="btn-action" onclick="editCuriosidad(<?= $c['id'] ?>)"><i class="fas fa-edit"></i> Editar</button>
                    <button class="btn-action danger" onclick="deleteCuriosidad(<?= $c['id'] ?>)"><i class="fas fa-trash"></i> Eliminar</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA (mejorada) -->
<!-- ============================================================ -->
<div id="curiosidadesTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Curiosidad</th>
                    <th style="text-align:center;">Orden</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($curiosidades)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-12 text-gray-400">
                            <i class="fas fa-star text-4xl block mb-3 opacity-20"></i>
                            No hay curiosidades aún. <button onclick="openCuriosidadModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($curiosidades as $c): ?>
                    <tr id="row-<?= $c['id'] ?>" class="group" data-id="<?= $c['id'] ?>" data-texto="<?= strtolower(htmlspecialchars($c['texto'])) ?>">
                        <td class="text-gray-500 text-sm"><?= $c['id'] ?></td>
                        <td><span class="text-gray-300"><?= htmlspecialchars($c['texto']) ?></span></td>
                        <td style="text-align:center;"><span class="text-gray-400 text-sm"><?= $c['orden'] ?></span></td>
                        <td style="text-align:center;">
                            <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition">
                                <button onclick="editCuriosidad(<?= $c['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteCuriosidad(<?= $c['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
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
<div id="curiosidadModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-star"></i> Nueva curiosidad</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('curiosidadModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_curiosidad.php" id="curiosidadForm" novalidate>
                    <input type="hidden" name="id" id="curiosidadId" value="0">
                    
                    <!-- TEXTO -->
                    <div class="form-group">
                        <label for="texto">Curiosidad <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Escribe una curiosidad sobre la pareja. Ej: "María es la que cocina mejor (y José lo confirma)"</span>
                            </span>
                        </label>
                        <textarea id="texto" name="texto" class="form-control" rows="3" maxlength="255" required placeholder="Ej: María es la que cocina mejor (y José lo confirma)" oninput="updatePreview(); validateField(this); updateCharCounter();"></textarea>
                        <div class="char-counter">
                            <span>Caracteres: <span class="count" id="charCount">0</span> / 255</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-curiosidad-card" id="previewCard">
                        <div class="preview-item">
                            <span class="preview-icono" id="previewIcono"><i class="fas fa-star"></i></span>
                            <span class="preview-texto" id="previewTexto">La curiosidad aparecerá aquí</span>
                        </div>
                        <div class="preview-orden" id="previewOrden">#0 · Nueva curiosidad</div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en el Rincón de los Novios
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('curiosidadModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitCuriosidadAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitCuriosidad()" class="btn btn-gold" id="saveBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ curiosidades.php cargado (versión ultra amigable)');

// ============================================================
// CONTADOR DE CARACTERES
// ============================================================
function updateCharCounter() {
    var input = document.getElementById('texto');
    var count = input.value.length;
    var counter = document.getElementById('charCount');
    counter.textContent = count;
    counter.classList.remove('warning', 'danger');
    if (count > 200) counter.classList.add('warning');
    if (count > 240) counter.classList.add('danger');
}

// ============================================================
// PREVIEW EN VIVO
// ============================================================
function updatePreview() {
    var texto = document.getElementById('texto').value || 'La curiosidad aparecerá aquí';
    var id = document.getElementById('curiosidadId').value;
    var orden = id > 0 ? '#' + id : '#0';
    var label = id > 0 ? 'Editando' : 'Nueva curiosidad';
    
    // Seleccionar un icono aleatorio para el preview (para darle vida)
    var iconos = ['fa-utensils', 'fa-sun', 'fa-plane', 'fa-music', 'fa-dice', 'fa-shoe-prints', 'fa-heart', 'fa-star', 'fa-camera', 'fa-wine-bottle'];
    var icono = iconos[Math.floor(Math.random() * iconos.length)];
    document.getElementById('previewIcono').innerHTML = '<i class="fas ' + icono + '"></i>';
    document.getElementById('previewTexto').textContent = texto;
    document.getElementById('previewOrden').textContent = orden + ' · ' + label;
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
function openCuriosidadModal(id) {
    var modal = document.getElementById('curiosidadModal');
    if (id) {
        editCuriosidad(id);
        return;
    }
    document.getElementById('curiosidadForm').reset();
    document.getElementById('curiosidadId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-star"></i> Nueva curiosidad';
    document.getElementById('texto').value = '';
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-valid', 'is-invalid'));
    updateCharCounter();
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

function editCuriosidad(id) {
    fetch('actions/get_curiosidad.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var c = data.data;
                document.getElementById('curiosidadId').value = c.id;
                document.getElementById('texto').value = c.texto;
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar curiosidad';
                updateCharCounter();
                updatePreview();
                document.getElementById('curiosidadModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar la curiosidad', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// GUARDAR
// ============================================================
function submitCuriosidad() {
    var texto = document.getElementById('texto').value.trim();
    if (!texto) {
        document.getElementById('texto').focus();
        document.getElementById('texto').classList.add('is-invalid');
        showToast('La curiosidad es obligatoria', 'error');
        return;
    }
    document.getElementById('curiosidadForm').submit();
}

function submitCuriosidadAndStay() {
    var texto = document.getElementById('texto').value.trim();
    if (!texto) {
        document.getElementById('texto').focus();
        document.getElementById('texto').classList.add('is-invalid');
        showToast('La curiosidad es obligatoria', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('curiosidadForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitCuriosidadAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('curiosidadForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('curiosidadId').value = nuevoId;
            if (document.getElementById('curiosidadId').value === '0' || !document.getElementById('curiosidadId').value) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar curiosidad';
            }
            editCuriosidad(nuevoId);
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
async function deleteCuriosidad(id) {
    if (!await confirmDelete('¿Eliminar esta curiosidad?')) return;
    fetch('actions/delete_curiosidad.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.curiosidad-card[data-id="' + id + '"]');
            if (card) {
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            filterCuriosidades();
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// FILTROS Y VISTAS
// ============================================================
function filterCuriosidades() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var totalVisibles = 0;
    
    document.querySelectorAll('.curiosidad-card').forEach(function(card) {
        var texto = card.dataset.texto || '';
        var match = texto.includes(query);
        card.style.display = match ? '' : 'none';
        if (match) totalVisibles++;
    });
    
    document.querySelectorAll('#tableBody tr').forEach(function(row) {
        var texto = row.dataset.texto || '';
        var match = texto.includes(query);
        row.style.display = match ? '' : 'none';
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' curiosidades';
}

function setView(view) {
    var grid = document.getElementById('curiosidadesGrid');
    var table = document.getElementById('curiosidadesTable');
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
    updateCharCounter();
    updatePreview();
    filterCuriosidades();
    
    document.querySelectorAll('textarea, input').forEach(function(input) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.tagName !== 'TEXTAREA') {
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
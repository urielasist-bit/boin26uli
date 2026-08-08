<?php
// program.php - Gestión del programa (Versión Premium al nivel de Hoteles)
$page_title = 'Programa';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// Obtener días
$stmt = $pdo->query("SELECT * FROM programa_dias ORDER BY id ASC");
$dias = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Cargar horarios para cada día
foreach ($dias as &$dia) {
    $stmt2 = $pdo->prepare("SELECT * FROM programa_horarios WHERE dia_id = ? ORDER BY orden ASC");
    $stmt2->execute([$dia['id']]);
    $dia['horarios'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}
unset($dia);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS (igual que Hoteles)
// ============================================================
$total_dias = count($dias);
$total_horarios = 0;
$horarios_por_dia = [];
$destacados = 0;
$dias_con_horarios = 0;

foreach ($dias as $d) {
    $count = count($d['horarios']);
    $total_horarios += $count;
    $horarios_por_dia[$d['id']] = $count;
    if ($count > 0) $dias_con_horarios++;
    foreach ($d['horarios'] as $h) {
        if (!empty($h['destacado'])) $destacados++;
    }
}
$max_horarios = !empty($horarios_por_dia) ? max($horarios_por_dia) : 0;
$dia_con_mas_horarios = null;
foreach ($horarios_por_dia as $id => $count) {
    if ($count == $max_horarios && $max_horarios > 0) {
        foreach ($dias as $d) {
            if ($d['id'] == $id) {
                $dia_con_mas_horarios = $d;
                break;
            }
        }
        break;
    }
}

$dot_colors = [
    'gold' => ['label' => 'Dorado', 'color' => '#d4af37'],
    'muted' => ['label' => 'Gris', 'color' => '#8a8580']
];

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA PROGRAMA (AL NIVEL DE HOTELES)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-program {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-program {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-program:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-program .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-program .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-program .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-program .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-program .stat-sub .gold { color: #d4af37; }
.stat-card-program .stat-sub .danger { color: #e74c3c; }
.stat-card-program .stat-sub .success { color: #27ae60; }

/* --- TARJETAS DE DÍAS (premium) --- */
.program-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 1.8rem;
}
.day-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.day-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.day-card .card-header {
    padding: 1.2rem 1.5rem 0.8rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.day-card .card-header .day-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 600;
    color: #f5f0eb;
    letter-spacing: 0.02em;
}
.day-card .card-header .day-date {
    font-size: 0.85rem;
    color: #8a8580;
    font-weight: 300;
}
.day-card .card-header .day-badge {
    font-size: 0.55rem;
    padding: 0.2rem 0.9rem;
    border-radius: 50px;
    background: rgba(212,175,55,0.12);
    color: #d4af37;
    border: 1px solid rgba(212,175,55,0.15);
    font-weight: 400;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.day-card .card-header .day-badge.highlight {
    background: #d4af37;
    color: #0a0a0a;
    border-color: #d4af37;
}
.day-card .card-body {
    padding: 0.8rem 1.5rem 0.5rem 1.5rem;
    flex: 1;
}
.day-card .card-body .day-theme {
    font-size: 0.9rem;
    color: #c8c2bc;
    margin-bottom: 0.4rem;
    font-weight: 300;
}
.day-card .card-body .day-dresscode {
    font-size: 0.75rem;
    color: #d4af37;
    margin-bottom: 0.8rem;
    background: rgba(212,175,55,0.06);
    display: inline-block;
    padding: 0.1rem 0.8rem;
    border-radius: 50px;
    border: 1px solid rgba(212,175,55,0.08);
}
.day-card .card-body .day-schedule {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    background: rgba(255,255,255,0.01);
    border-radius: 12px;
    padding: 0.6rem 0.2rem;
}
.day-card .card-body .schedule-item {
    display: grid;
    grid-template-columns: 12px 70px 1fr auto 70px;
    align-items: center;
    gap: 0.5rem;
    padding: 0.3rem 0.6rem;
    border-radius: 8px;
    transition: background 0.25s ease;
    font-size: 0.85rem;
    color: #c8c2bc;
    position: relative;
}
.day-card .card-body .schedule-item:hover {
    background: rgba(255,255,255,0.03);
}
.day-card .card-body .schedule-item .schedule-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
    border: 1px solid rgba(255,255,255,0.06);
}
.day-card .card-body .schedule-item .schedule-time {
    color: #d4af37;
    font-weight: 500;
    font-size: 0.9rem;
    font-family: 'Playfair Display', serif;
    letter-spacing: 0.02em;
}
.day-card .card-body .schedule-item .schedule-event {
    font-weight: 300;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.day-card .card-body .schedule-item .schedule-event .event-tag {
    color: #d4af37;
    font-size: 0.7rem;
    margin-left: 0.3rem;
}
.day-card .card-body .schedule-item .schedule-location {
    font-size: 0.7rem;
    color: #8a8580;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.day-card .card-body .schedule-item .schedule-location i {
    color: #d4af37;
    margin-right: 0.2rem;
    font-size: 0.6rem;
}
.day-card .card-body .schedule-item .schedule-actions {
    display: flex;
    gap: 0.2rem;
    opacity: 0;
    transition: opacity 0.3s ease;
    justify-self: end;
}
.day-card .card-body .schedule-item:hover .schedule-actions {
    opacity: 1;
}
.day-card .card-body .schedule-item .schedule-actions .btn-icon {
    background: none;
    border: none;
    padding: 0.15rem 0.3rem;
    color: #8a8580;
    cursor: pointer;
    font-size: 0.8rem;
    border-radius: 4px;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.day-card .card-body .schedule-item .schedule-actions .btn-icon:hover {
    background: rgba(255,255,255,0.05);
}
.day-card .card-body .schedule-item .schedule-actions .btn-edit:hover {
    color: #d4af37;
}
.day-card .card-body .schedule-item .schedule-actions .btn-delete:hover {
    color: #e74c3c;
}
.day-card .card-body .day-schedule .no-schedule {
    color: #5a554f;
    font-size: 0.8rem;
    font-style: italic;
    padding: 0.5rem 0.6rem;
    text-align: center;
}
.day-card .card-body .schedule-item.highlight {
    background: rgba(212, 175, 55, 0.04);
    border-left: 3px solid #d4af37;
    border-radius: 8px 8px 8px 8px;
    padding-left: 0.8rem;
}
.day-card .card-body .schedule-item.highlight .schedule-time {
    color: #f5f0eb;
}
.day-card .card-body .schedule-item.highlight .schedule-event {
    font-weight: 400;
}
.day-card .card-actions {
    display: flex;
    gap: 0.4rem;
    justify-content: flex-end;
    padding: 0.6rem 1.2rem 1rem 1.2rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    flex-wrap: wrap;
}
.day-card .card-actions .btn-action {
    padding: 0.3rem 0.9rem;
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
    font-weight: 400;
}
.day-card .card-actions .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.day-card .card-actions .btn-action.danger:hover {
    border-color: rgba(231,76,60,0.2);
    color: #e74c3c;
    background: rgba(231,76,60,0.04);
}
.day-card .card-actions .btn-action i {
    font-size: 0.8rem;
}

/* ===== TABLA PREMIUM ===== */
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
.table-premium .badge-status.highlight { border-color:#d4af37; color:#0a0a0a; background:#d4af37; }

/* ============================================================
   MODALES CON PESTAÑAS (igual que Hoteles)
   ============================================================ */
#diaModal .modal-content, #horarioModal .modal-content {
    max-width: 1000px;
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

/* Pestañas (tabs) */
.admin-tabs { display:flex; gap:0.2rem; border-bottom:1px solid rgba(212,175,55,0.06); margin-bottom:1.5rem; padding-bottom:0; }
.admin-tabs .tab-btn { padding:0.6rem 1.2rem; background:transparent; border:none; color:#8a8580; font-size:0.8rem; font-weight:500; cursor:pointer; transition:all 0.3s cubic-bezier(0.22,1,0.36,1); border-bottom:2px solid transparent; font-family:'Inter', sans-serif; display:flex; align-items:center; gap:0.4rem; }
.admin-tabs .tab-btn:hover { color:#c8c2bc; }
.admin-tabs .tab-btn.active { color:#d4af37; border-bottom-color:#d4af37; }
.admin-tabs .tab-btn i { font-size:0.9rem; }
.tab-pane { display:none; animation:tabFade 0.3s cubic-bezier(0.22,1,0.36,1) forwards; }
.tab-pane.active { display:block; }
@keyframes tabFade { 0% { opacity:0; transform:translateY(8px); } 100% { opacity:1; transform:translateY(0); } }

/* Preview en vivo */
.preview-wrapper { width:100%; max-width:400px; }
.preview-day-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
}
.preview-day-card .preview-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 600;
    color: #f5f0eb;
}
.preview-day-card .preview-date {
    font-size: 0.8rem;
    color: #8a8580;
}
.preview-day-card .preview-badge {
    display: inline-block;
    font-size: 0.55rem;
    padding: 0.1rem 0.8rem;
    border-radius: 50px;
    background: rgba(212,175,55,0.12);
    color: #d4af37;
    border: 1px solid rgba(212,175,55,0.15);
    margin: 0.3rem 0;
}
.preview-day-card .preview-badge.highlight { background:#d4af37; color:#0a0a0a; }
.preview-day-card .preview-theme { font-size:0.9rem; color:#c8c2bc; margin:0.3rem 0; }
.preview-day-card .preview-dresscode { font-size:0.7rem; color:#d4af37; }
.preview-day-card .preview-schedule { margin-top:0.8rem; border-top:1px solid rgba(255,255,255,0.04); padding-top:0.8rem; }
.preview-day-card .preview-schedule .preview-item { display:flex; align-items:center; gap:0.5rem; font-size:0.8rem; color:#c8c2bc; padding:0.2rem 0; }
.preview-day-card .preview-schedule .preview-item .p-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
.preview-day-card .preview-schedule .preview-item .p-time { color:#d4af37; min-width:55px; }
.preview-day-card .preview-schedule .preview-item .p-event { flex:1; }

.preview-horario-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
}
.preview-horario-card .preview-hora {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #d4af37;
}
.preview-horario-card .preview-evento {
    font-size: 1rem;
    color: #f5f0eb;
    margin: 0.2rem 0;
}
.preview-horario-card .preview-ubicacion {
    font-size: 0.8rem;
    color: #8a8580;
}
.preview-horario-card .preview-dot {
    display: inline-block;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    margin: 0.5rem 0;
    border: 2px solid rgba(255,255,255,0.1);
}
.preview-horario-card .preview-destacado {
    display: inline-block;
    font-size: 0.6rem;
    padding: 0.1rem 0.6rem;
    border-radius: 50px;
    background: #d4af37;
    color: #0a0a0a;
    margin-top: 0.3rem;
}

/* Selector de color (pills) */
.color-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.3rem;
}
.color-pills .pill {
    padding: 0.3rem 1.2rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    border: 2px solid transparent;
    user-select: none;
    opacity: 0.7;
}
.color-pills .pill:hover {
    transform: translateY(-2px);
    opacity: 1;
}
.color-pills .pill.active {
    border-color: #d4af37 !important;
    box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
    opacity: 1;
    transform: scale(1.02);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .modal-body-flex { flex-direction:column-reverse; overflow-y:auto; max-height:70vh; }
    .modal-form-col { border-right:none; border-top:1px solid rgba(212,175,55,0.04); padding:1.2rem; max-height:60vh; overflow-y:auto; }
    .modal-preview-col { padding:1.2rem; border-left:none; border-bottom:1px solid rgba(212,175,55,0.04); min-height:200px; }
    .preview-wrapper { max-width:100%; }
    .stats-grid-program { grid-template-columns:1fr 1fr; }
    .program-grid { grid-template-columns:1fr; }
    .day-card .card-body .schedule-item {
        grid-template-columns: 10px 55px 1fr auto;
        gap: 0.3rem;
        font-size: 0.75rem;
    }
    .day-card .card-body .schedule-item .schedule-location {
        display: none;
    }
    .day-card .card-body .schedule-item .schedule-actions {
        opacity: 1;
    }
    .admin-tabs .tab-btn span { display:none; }
    .admin-tabs .tab-btn i { font-size:1.2rem; margin:0; }
    .admin-tabs .tab-btn { padding:0.4rem 0.6rem; flex:1; justify-content:center; }
}
@media (max-width: 480px) {
    .stats-grid-program { grid-template-columns:1fr; }
    .modal-header-premium .status-badge { display:none; }
    .modal-form-col { padding:1rem; }
    .day-card .card-body .schedule-item {
        grid-template-columns: 8px 45px 1fr 40px;
        gap: 0.2rem;
        font-size: 0.7rem;
        padding: 0.2rem 0.3rem;
    }
    .day-card .card-body .schedule-item .schedule-time {
        font-size: 0.7rem;
        min-width: 35px;
    }
    .day-card .card-body .schedule-item .schedule-actions .btn-icon {
        font-size: 0.6rem;
        padding: 0.05rem 0.15rem;
    }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA Y ESTADÍSTICAS (4 tarjetas) -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-calendar-alt text-[#d4af37]"></i> Programa
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona los días y horarios del evento.</p>
    </div>
    <button onclick="openDiaModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nuevo día
    </button>
</div>

<!-- ===== ESTADÍSTICAS (4 tarjetas) ===== -->
<div class="stats-grid-program">
    <div class="stat-card-program">
        <span class="stat-icon"><i class="fas fa-calendar-day"></i></span>
        <div class="stat-number"><?= $total_dias ?></div>
        <div class="stat-label">Días totales</div>
        <div class="stat-sub"><?= $dias_con_horarios ?> con horarios</div>
    </div>
    <div class="stat-card-program">
        <span class="stat-icon"><i class="fas fa-clock"></i></span>
        <div class="stat-number"><?= $total_horarios ?></div>
        <div class="stat-label">Horarios totales</div>
        <div class="stat-sub">
            <?php if ($dia_con_mas_horarios): ?>
                Más: <span class="gold"><?= htmlspecialchars($dia_con_mas_horarios['nombre']) ?></span> (<?= $max_horarios ?>)
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-program">
        <span class="stat-icon"><i class="fas fa-star"></i></span>
        <div class="stat-number"><?= $destacados ?></div>
        <div class="stat-label">Horarios destacados</div>
        <div class="stat-sub">
            <?php if ($destacados > 0): ?>
                <span class="gold">⭐ <?= $destacados ?> eventos especiales</span>
            <?php else: ?>
                <span class="text-gray-500">Ninguno destacado</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-program">
        <span class="stat-icon"><i class="fas fa-tag"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?php 
            $badges_count = 0;
            foreach ($dias as $d) {
                if (!empty($d['badge'])) $badges_count++;
            }
            echo $badges_count . '/' . $total_dias;
            ?>
        </div>
        <div class="stat-label">Días con badge</div>
        <div class="stat-sub">
            <?php if ($badges_count == $total_dias && $total_dias > 0): ?>
                <span class="success">✅ Todos tienen badge</span>
            <?php elseif ($badges_count > 0): ?>
                <span class="gold">⚠️ <?= $total_dias - $badges_count ?> sin badge</span>
            <?php else: ?>
                <span class="text-gray-500">Sin badges</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- BARRA DE HERRAMIENTAS (buscador + filtros + vista) -->
<!-- ============================================================ -->
<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">
    <div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">
        <i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>
        <input type="text" id="searchInput" placeholder="Buscar día..." oninput="filterProgram()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="filter-wrapper" style="display:flex; align-items:center; gap:0.5rem;">
        <i class="fas fa-filter text-gray-500 text-xs"></i>
        <select id="filterDestacados" onchange="filterProgram()" style="background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.45rem 0.8rem; color:#c8c2bc; font-size:0.75rem; cursor:pointer; font-family:inherit;">
            <option value="all">Todos los horarios</option>
            <option value="destacados">Solo destacados</option>
            <option value="no-destacados">Sin destacar</option>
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
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_horarios ?> horarios</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS (premium) -->
<!-- ============================================================ -->
<div id="programContainer">
    <div class="program-grid" id="programGrid">
        <?php foreach ($dias as $dia): ?>
        <div class="day-card" data-id="<?= $dia['id'] ?>" data-nombre="<?= strtolower(htmlspecialchars($dia['nombre'])) ?>" data-badge="<?= htmlspecialchars($dia['badge'] ?? '') ?>">
            <div class="card-header">
                <div>
                    <span class="day-name"><?= htmlspecialchars($dia['nombre']) ?></span>
                    <span class="day-date"><?= htmlspecialchars($dia['fecha'] ?? '') ?></span>
                </div>
                <?php if (!empty($dia['badge'])): ?>
                    <span class="day-badge <?= isset($dia['badge_class']) && $dia['badge_class'] === 'highlight' ? 'highlight' : '' ?>"><?= htmlspecialchars($dia['badge']) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="day-theme"><?= htmlspecialchars($dia['tema'] ?? 'Sin tema') ?></div>
                <div class="day-dresscode">👔 <?= htmlspecialchars($dia['dresscode'] ?? 'Sin dress code') ?></div>
                <div class="day-schedule">
                    <?php if (empty($dia['horarios'])): ?>
                        <span class="no-schedule">Sin horarios</span>
                    <?php else: ?>
                        <?php foreach ($dia['horarios'] as $h): ?>
                            <div class="schedule-item <?= !empty($h['destacado']) ? 'highlight' : '' ?>">
                                <span class="schedule-dot" style="background:<?= $h['dot_color'] === 'gold' ? '#d4af37' : '#8a8580' ?>;"></span>
                                <span class="schedule-time"><?= htmlspecialchars($h['hora']) ?></span>
                                <span class="schedule-event">
                                    <?= htmlspecialchars($h['evento']) ?>
                                    <?php if (!empty($h['destacado'])): ?>
                                        <span class="event-tag">★</span>
                                    <?php endif; ?>
                                </span>
                                <span class="schedule-location">
                                    <i class="fas fa-map-pin"></i> <?= htmlspecialchars($h['ubicacion']) ?>
                                </span>
                                <div class="schedule-actions">
                                    <button class="btn-icon btn-edit edit-horario-btn" data-id="<?= $h['id'] ?>" title="Editar horario">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <button class="btn-icon btn-delete delete-horario-btn" data-id="<?= $h['id'] ?>" title="Eliminar horario">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-actions">
                <button class="btn-action" onclick="openHorarioModal(<?= $dia['id'] ?>)"><i class="fas fa-plus-circle"></i> Añadir horario</button>
                <button class="btn-action" onclick="editDia(<?= $dia['id'] ?>)"><i class="fas fa-edit"></i> Editar día</button>
                <button class="btn-action danger" onclick="deleteDia(<?= $dia['id'] ?>)"><i class="fas fa-trash"></i> Eliminar</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA (mejorada) -->
<!-- ============================================================ -->
<div id="programTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Día</th>
                    <th>Hora</th>
                    <th>Evento</th>
                    <th>Ubicación</th>
                    <th>Destacado</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php foreach ($dias as $dia): ?>
                    <?php foreach ($dia['horarios'] as $h): ?>
                    <tr id="row-<?= $h['id'] ?>" class="group" data-id="<?= $h['id'] ?>" data-dia="<?= strtolower(htmlspecialchars($dia['nombre'])) ?>" data-destacado="<?= !empty($h['destacado']) ? '1' : '0' ?>">
                        <td class="text-gray-500 text-sm"><?= $h['orden'] ?></td>
                        <td><span class="text-white"><?= htmlspecialchars($dia['nombre']) ?></span></td>
                        <td class="text-[#d4af37] font-medium"><?= htmlspecialchars($h['hora']) ?></td>
                        <td><?= htmlspecialchars($h['evento']) ?></td>
                        <td class="text-gray-400"><?= htmlspecialchars($h['ubicacion'] ?? '') ?></td>
                        <td>
                            <?php if (!empty($h['destacado'])): ?>
                                <span class="badge-status highlight">★ Destacado</span>
                            <?php else: ?>
                                <span class="text-gray-500 text-xs">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition">
                                <button onclick="editHorario(<?= $h['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteHorario(<?= $h['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: DÍA (CON PESTAÑAS Y PREVIEW) -->
<!-- ============================================================ -->
<div id="diaModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="diaModalTitle"><i class="fas fa-calendar-plus"></i> Nuevo día</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Preview en vivo</span>
                <button class="modal-close" onclick="closeModal('diaModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_dia.php" id="diaForm" novalidate>
                    <input type="hidden" name="id" id="diaId" value="0">
                    
                    <!-- PESTAÑAS -->
                    <div class="admin-tabs" role="tablist">
                        <button type="button" class="tab-btn active" data-tab="1" onclick="switchDiaTab(1)">
                            <i class="fas fa-info-circle"></i> <span>Información</span>
                        </button>
                        <button type="button" class="tab-btn" data-tab="2" onclick="switchDiaTab(2)">
                            <i class="fas fa-palette"></i> <span>Estilo</span>
                        </button>
                    </div>
                    
                    <!-- TAB 1: INFORMACIÓN -->
                    <div class="tab-pane active" id="diaTab1">
                        <div class="form-group">
                            <label for="clave_dia">Clave <span class="required">*</span>
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Identificador único para el día (ej: dia1). No se muestra en la invitación.</span>
                                </span>
                            </label>
                            <input type="text" id="clave_dia" name="clave_dia" class="form-control" required placeholder="dia1" oninput="updateDiaPreview(); validateField(this);">
                        </div>
                        <div class="form-group">
                            <label for="nombre_dia">Nombre <span class="required">*</span>
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">El nombre del día que verán los invitados (ej: Viernes).</span>
                                </span>
                            </label>
                            <input type="text" id="nombre_dia" name="nombre" class="form-control" required placeholder="Viernes" oninput="updateDiaPreview(); validateField(this);">
                        </div>
                        <div class="form-group">
                            <label for="fecha_dia">Fecha
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Ej: 12 de junio</span>
                                </span>
                            </label>
                            <input type="text" id="fecha_dia" name="fecha" class="form-control" placeholder="12 de junio" oninput="updateDiaPreview()">
                        </div>
                        <div class="form-group">
                            <label for="tema_dia">Tema
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Ej: Cóctel de bienvenida</span>
                                </span>
                            </label>
                            <input type="text" id="tema_dia" name="tema" class="form-control" placeholder="Cóctel de bienvenida" oninput="updateDiaPreview()">
                        </div>
                    </div>
                    
                    <!-- TAB 2: ESTILO -->
                    <div class="tab-pane" id="diaTab2">
                        <div class="form-group">
                            <label for="badge_dia">Badge
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Etiqueta que aparece en la tarjeta del día (ej: Bienvenida).</span>
                                </span>
                            </label>
                            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                <select id="badge_dia_select" class="form-control" style="flex:2; min-width:150px;" onchange="toggleBadgeOtro(this)">
                                    <option value="">Sin badge</option>
                                    <option value="Bienvenida">Bienvenida</option>
                                    <option value="Principal">Principal</option>
                                    <option value="Despedida">Despedida</option>
                                    <option value="Ceremonia">Ceremonia</option>
                                    <option value="Recepción">Recepción</option>
                                    <option value="Cóctel">Cóctel</option>
                                    <option value="Brunch">Brunch</option>
                                    <option value="__otro__">Otro (especificar)</option>
                                </select>
                                <input type="text" id="badge_dia_otro" class="form-control" style="flex:1; min-width:120px; display:none;" placeholder="Escribe el badge...">
                                <input type="hidden" id="badge_dia_hidden" name="badge" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="badge_class_dia">Clase del badge
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">'Destacado' hace que el badge se muestre en dorado sólido.</span>
                                </span>
                            </label>
                            <select id="badge_class_dia" name="badge_class" class="form-control" onchange="updateDiaPreview()">
                                <option value="">Normal</option>
                                <option value="highlight">Destacado</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dresscode_dia">Dress Code
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Código de vestimenta recomendado para el día.</span>
                                </span>
                            </label>
                            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                <select id="dresscode_dia_select" class="form-control" style="flex:2; min-width:150px;" onchange="toggleDresscodeOtro(this)">
                                    <option value="">Sin dress code</option>
                                    <option value="Chic playero">Chic playero</option>
                                    <option value="Black tie opcional">Black tie opcional</option>
                                    <option value="Blanco total">Blanco total</option>
                                    <option value="Cocktail elegante">Cocktail elegante</option>
                                    <option value="Formal">Formal</option>
                                    <option value="Informal">Informal</option>
                                    <option value="Casual">Casual</option>
                                    <option value="Elegante">Elegante</option>
                                    <option value="__otro__">Otro (especificar)</option>
                                </select>
                                <input type="text" id="dresscode_dia_otro" class="form-control" style="flex:1; min-width:120px; display:none;" placeholder="Escribe el dress code...">
                                <input type="hidden" id="dresscode_dia_hidden" name="dresscode" value="">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-day-card" id="diaPreview">
                        <div class="preview-name" id="previewDiaNombre">Nombre del día</div>
                        <div class="preview-date" id="previewDiaFecha">Fecha</div>
                        <span class="preview-badge" id="previewDiaBadge">Badge</span>
                        <div class="preview-theme" id="previewDiaTema">Tema</div>
                        <div class="preview-dresscode" id="previewDiaDresscode">Dress code</div>
                        <div class="preview-schedule" id="previewDiaSchedule">
                            <div style="color:#5a554f; font-size:0.75rem;">Los horarios se muestran al guardar</div>
                        </div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Vista previa del día
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('diaModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitDiaAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitDia()" class="btn btn-gold" id="saveDiaBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: HORARIO (CON PESTAÑAS Y PREVIEW) -->
<!-- ============================================================ -->
<div id="horarioModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="horarioModalTitle"><i class="fas fa-clock"></i> Nuevo horario</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Preview en vivo</span>
                <button class="modal-close" onclick="closeModal('horarioModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_horario.php" id="horarioForm" novalidate>
                    <input type="hidden" name="id" id="horarioId" value="0">
                    <input type="hidden" name="dia_id" id="horarioDiaId" value="0">
                    
                    <!-- PESTAÑAS -->
                    <div class="admin-tabs" role="tablist">
                        <button type="button" class="tab-btn active" data-tab="1" onclick="switchHorarioTab(1)">
                            <i class="fas fa-info-circle"></i> <span>Información</span>
                        </button>
                        <button type="button" class="tab-btn" data-tab="2" onclick="switchHorarioTab(2)">
                            <i class="fas fa-cog"></i> <span>Configuración</span>
                        </button>
                    </div>
                    
                    <!-- TAB 1: INFORMACIÓN -->
                    <div class="tab-pane active" id="horarioTab1">
                        <div class="form-group">
                            <label for="hora">Hora <span class="required">*</span>
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Selecciona la hora de inicio del evento. Usa el formato HH:MM (24h).</span>
                                </span>
                            </label>
                            <input type="time" id="hora" name="hora" class="form-control" required step="60" oninput="updateHorarioPreview(); validateField(this);">
                        </div>
                        <div class="form-group">
                            <label for="evento">Evento <span class="required">*</span>
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">El nombre del evento. Puedes usar el botón ★ para insertar una estrella destacada.</span>
                                </span>
                            </label>
                            <div style="display:flex; gap:0.5rem;">
                                <input type="text" id="evento" name="evento" class="form-control" required placeholder="Cóctel de bienvenida" oninput="updateHorarioPreview(); validateField(this);" style="flex:1;">
                                <button type="button" onclick="insertStar()" class="btn btn-gold btn-sm" style="flex-shrink:0; padding:0.3rem 0.8rem;">★</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- TAB 2: CONFIGURACIÓN -->
                    <div class="tab-pane" id="horarioTab2">
                        <div class="form-group">
                            <label for="ubicacion">Ubicación
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Lugar donde se realiza el evento.</span>
                                </span>
                            </label>
                            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                <select id="ubicacion_select" class="form-control" style="flex:2; min-width:150px;" onchange="toggleUbicacionOtro(this)">
                                    <option value="">Seleccionar ubicación</option>
                                    <option value="Terraza del Resort">Terraza del Resort</option>
                                    <option value="Jardín del Resort">Jardín del Resort</option>
                                    <option value="Salón de Fiestas">Salón de Fiestas</option>
                                    <option value="Playa">Playa</option>
                                    <option value="Iglesia">Iglesia</option>
                                    <option value="Restaurante">Restaurante</option>
                                    <option value="Hotel">Hotel</option>
                                    <option value="__otro__">Otro (especificar)</option>
                                </select>
                                <input type="text" id="ubicacion_otro" class="form-control" style="flex:1; min-width:120px; display:none;" placeholder="Escribe la ubicación...">
                                <input type="hidden" id="ubicacion_hidden" name="ubicacion" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Color del punto
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Color del punto que aparece al lado del horario en el programa. Dorado para eventos principales, gris para los secundarios.</span>
                                </span>
                            </label>
                            <div class="color-pills" id="dotColorSelector">
                                <?php foreach ($dot_colors as $value => $info): ?>
                                    <span class="pill <?= $value === 'gold' ? 'active' : '' ?>" 
                                          data-value="<?= $value ?>" 
                                          style="background:<?= $info['color'] ?>20; color:<?= $info['color'] ?>; border-color:<?= $info['color'] ?>40;"
                                          onclick="selectDotColor('<?= $value ?>')">
                                        <span class="dot" style="display:inline-block; width:10px; height:10px; border-radius:50%; background:<?= $info['color'] ?>; margin-right:0.3rem;"></span>
                                        <?= $info['label'] ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="dot_color" name="dot_color" value="gold">
                        </div>
                        <div class="form-group">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" id="destacado" name="destacado" value="1" class="form-checkbox" onchange="updateHorarioPreview()">
                                <span class="text-sm text-gray-300">Destacar evento</span>
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Al activar esta opción, el evento se mostrará con una estrella ★ y fondo destacado.</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-horario-card" id="horarioPreview">
                        <div class="preview-hora" id="previewHorarioHora">19:00</div>
                        <div class="preview-evento" id="previewHorarioEvento">Nombre del evento</div>
                        <div class="preview-ubicacion" id="previewHorarioUbicacion">📍 Ubicación</div>
                        <div class="preview-dot" id="previewHorarioDot" style="background:#d4af37;"></div>
                        <div id="previewHorarioDestacado" style="display:none;" class="preview-destacado">★ Destacado</div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Vista previa en tiempo real
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('horarioModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitHorarioAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitHorario()" class="btn btn-gold" id="saveHorarioBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ program.php cargado (versión al nivel de Hoteles)');

// ============================================================
// FUNCIONES PARA TOGGLE DE "OTRO" EN SELECTS
// ============================================================
function toggleBadgeOtro(select) {
    var otroInput = document.getElementById('badge_dia_otro');
    var hidden = document.getElementById('badge_dia_hidden');
    if (select.value === '__otro__') {
        otroInput.style.display = 'block';
        otroInput.required = true;
        otroInput.focus();
        hidden.value = '';
    } else {
        otroInput.style.display = 'none';
        otroInput.required = false;
        otroInput.value = '';
        hidden.value = select.value;
    }
    updateDiaPreview();
}

function toggleDresscodeOtro(select) {
    var otroInput = document.getElementById('dresscode_dia_otro');
    var hidden = document.getElementById('dresscode_dia_hidden');
    if (select.value === '__otro__') {
        otroInput.style.display = 'block';
        otroInput.required = true;
        otroInput.focus();
        hidden.value = '';
    } else {
        otroInput.style.display = 'none';
        otroInput.required = false;
        otroInput.value = '';
        hidden.value = select.value;
    }
    updateDiaPreview();
}

function toggleUbicacionOtro(select) {
    var otroInput = document.getElementById('ubicacion_otro');
    var hidden = document.getElementById('ubicacion_hidden');
    if (select.value === '__otro__') {
        otroInput.style.display = 'block';
        otroInput.required = true;
        otroInput.focus();
        hidden.value = '';
    } else {
        otroInput.style.display = 'none';
        otroInput.required = false;
        otroInput.value = '';
        hidden.value = select.value;
    }
    updateHorarioPreview();
}

// ============================================================
// FUNCIONES DE PREVIEW
// ============================================================
function updateDiaPreview() {
    var nombre = document.getElementById('nombre_dia').value || 'Nombre del día';
    var fecha = document.getElementById('fecha_dia').value || 'Fecha';
    var badgeSelect = document.getElementById('badge_dia_select');
    var badgeOtro = document.getElementById('badge_dia_otro');
    var badge = badgeSelect.value === '__otro__' ? badgeOtro.value : badgeSelect.value;
    var badgeClass = document.getElementById('badge_class_dia').value || '';
    var tema = document.getElementById('tema_dia').value || 'Tema';
    var dressSelect = document.getElementById('dresscode_dia_select');
    var dressOtro = document.getElementById('dresscode_dia_otro');
    var dresscode = dressSelect.value === '__otro__' ? dressOtro.value : dressSelect.value;

    document.getElementById('previewDiaNombre').textContent = nombre;
    document.getElementById('previewDiaFecha').textContent = fecha;
    document.getElementById('previewDiaTema').textContent = tema;
    document.getElementById('previewDiaDresscode').textContent = dresscode ? '👔 ' + dresscode : '';

    var badgeEl = document.getElementById('previewDiaBadge');
    badgeEl.textContent = badge || 'Sin badge';
    badgeEl.className = 'preview-badge' + (badgeClass === 'highlight' ? ' highlight' : '');
}

function updateHorarioPreview() {
    var hora = document.getElementById('hora').value || '19:00';
    var evento = document.getElementById('evento').value || 'Nombre del evento';
    var ubicSelect = document.getElementById('ubicacion_select');
    var ubicOtro = document.getElementById('ubicacion_otro');
    var ubicacion = ubicSelect.value === '__otro__' ? ubicOtro.value : ubicSelect.value;
    var dotColor = document.getElementById('dot_color').value || 'gold';
    var destacado = document.getElementById('destacado').checked;

    document.getElementById('previewHorarioHora').textContent = hora;
    document.getElementById('previewHorarioEvento').textContent = evento;
    document.getElementById('previewHorarioUbicacion').textContent = ubicacion ? '📍 ' + ubicacion : '📍 Ubicación';

    var dot = document.getElementById('previewHorarioDot');
    dot.style.background = dotColor === 'gold' ? '#d4af37' : '#8a8580';

    var destacadoEl = document.getElementById('previewHorarioDestacado');
    destacadoEl.style.display = destacado ? 'inline-block' : 'none';
}

// ============================================================
// VALIDACIÓN EN TIEMPO REAL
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
// 1. TABS (DÍA)
// ============================================================
function switchDiaTab(index) {
    document.querySelectorAll('#diaModal .tab-btn').forEach(function(btn) { btn.classList.remove('active'); });
    document.querySelectorAll('#diaModal .tab-pane').forEach(function(pane) { pane.classList.remove('active'); });
    document.querySelector('#diaModal .tab-btn[data-tab="' + index + '"]').classList.add('active');
    document.getElementById('diaTab' + index).classList.add('active');
}

// ============================================================
// 2. TABS (HORARIO)
// ============================================================
function switchHorarioTab(index) {
    document.querySelectorAll('#horarioModal .tab-btn').forEach(function(btn) { btn.classList.remove('active'); });
    document.querySelectorAll('#horarioModal .tab-pane').forEach(function(pane) { pane.classList.remove('active'); });
    document.querySelector('#horarioModal .tab-btn[data-tab="' + index + '"]').classList.add('active');
    document.getElementById('horarioTab' + index).classList.add('active');
}

// ============================================================
// 3. INSERTAR ESTRELLA
// ============================================================
function insertStar() {
    const input = document.getElementById('evento');
    if (!input) return;
    const start = input.selectionStart;
    const end = input.selectionEnd;
    const text = input.value;
    const star = ' ★ ';
    input.value = text.substring(0, start) + star + text.substring(end);
    input.focus();
    const newPos = start + star.length;
    input.setSelectionRange(newPos, newPos);
    input.dispatchEvent(new Event('input'));
    updateHorarioPreview();
}

// ============================================================
// 4. SELECTOR DE COLOR
// ============================================================
function selectDotColor(value) {
    document.getElementById('dot_color').value = value;
    document.querySelectorAll('#dotColorSelector .pill').forEach(function(el) {
        el.classList.remove('active');
    });
    document.querySelector('#dotColorSelector .pill[data-value="' + value + '"]').classList.add('active');
    updateHorarioPreview();
}

// ============================================================
// 5. MODAL DÍA - ABRIR / CERRAR / EDITAR
// ============================================================
function openDiaModal(id) {
    var modal = document.getElementById('diaModal');
    if (id) {
        editDia(id);
        return;
    }
    document.getElementById('diaForm').reset();
    document.getElementById('diaId').value = '0';
    document.getElementById('diaModalTitle').innerHTML = '<i class="fas fa-calendar-plus"></i> Nuevo día';
    document.getElementById('badge_dia_select').value = '';
    document.getElementById('badge_dia_otro').style.display = 'none';
    document.getElementById('badge_dia_otro').value = '';
    document.getElementById('badge_dia_hidden').value = '';
    document.getElementById('dresscode_dia_select').value = '';
    document.getElementById('dresscode_dia_otro').style.display = 'none';
    document.getElementById('dresscode_dia_otro').value = '';
    document.getElementById('dresscode_dia_hidden').value = '';
    document.getElementById('badge_class_dia').value = '';
    switchDiaTab(1);
    updateDiaPreview();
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

function editDia(id) {
    fetch('actions/get_dia.php?id=' + id)
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                var d = data.data;
                document.getElementById('diaId').value = d.id;
                document.getElementById('clave_dia').value = d.clave_dia;
                document.getElementById('nombre_dia').value = d.nombre;
                document.getElementById('fecha_dia').value = d.fecha || '';
                document.getElementById('tema_dia').value = d.tema || '';
                // Badge
                var badgeSelect = document.getElementById('badge_dia_select');
                var badgeOtro = document.getElementById('badge_dia_otro');
                var badgeHidden = document.getElementById('badge_dia_hidden');
                var badgeVal = d.badge || '';
                var optionExists = Array.from(badgeSelect.options).some(opt => opt.value === badgeVal);
                if (optionExists) {
                    badgeSelect.value = badgeVal;
                    badgeOtro.style.display = 'none';
                    badgeOtro.value = '';
                    badgeHidden.value = badgeVal;
                } else if (badgeVal) {
                    badgeSelect.value = '__otro__';
                    badgeOtro.style.display = 'block';
                    badgeOtro.value = badgeVal;
                    badgeHidden.value = '';
                } else {
                    badgeSelect.value = '';
                    badgeOtro.style.display = 'none';
                    badgeOtro.value = '';
                    badgeHidden.value = '';
                }
                // Dresscode
                var dressSelect = document.getElementById('dresscode_dia_select');
                var dressOtro = document.getElementById('dresscode_dia_otro');
                var dressHidden = document.getElementById('dresscode_dia_hidden');
                var dressVal = d.dresscode || '';
                optionExists = Array.from(dressSelect.options).some(opt => opt.value === dressVal);
                if (optionExists) {
                    dressSelect.value = dressVal;
                    dressOtro.style.display = 'none';
                    dressOtro.value = '';
                    dressHidden.value = dressVal;
                } else if (dressVal) {
                    dressSelect.value = '__otro__';
                    dressOtro.style.display = 'block';
                    dressOtro.value = dressVal;
                    dressHidden.value = '';
                } else {
                    dressSelect.value = '';
                    dressOtro.style.display = 'none';
                    dressOtro.value = '';
                    dressHidden.value = '';
                }
                document.getElementById('badge_class_dia').value = d.badge_class || '';
                document.getElementById('diaModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + d.nombre;
                switchDiaTab(1);
                updateDiaPreview();
                document.getElementById('diaModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar el día', 'error');
            }
        })
        .catch(function() { showToast('Error de conexión', 'error'); });
}

// ============================================================
// 6. GUARDAR DÍA
// ============================================================
function submitDia() {
    var badgeSelect = document.getElementById('badge_dia_select');
    var badgeOtro = document.getElementById('badge_dia_otro');
    var badge = badgeSelect.value === '__otro__' ? badgeOtro.value : badgeSelect.value;
    document.getElementById('badge_dia_hidden').value = badge;
    var dressSelect = document.getElementById('dresscode_dia_select');
    var dressOtro = document.getElementById('dresscode_dia_otro');
    var dresscode = dressSelect.value === '__otro__' ? dressOtro.value : dressSelect.value;
    document.getElementById('dresscode_dia_hidden').value = dresscode;

    var nombre = document.getElementById('nombre_dia').value.trim();
    var clave = document.getElementById('clave_dia').value.trim();
    if (!nombre || !clave) {
        if (!clave) { document.getElementById('clave_dia').focus(); document.getElementById('clave_dia').classList.add('is-invalid'); }
        if (!nombre) { document.getElementById('nombre_dia').focus(); document.getElementById('nombre_dia').classList.add('is-invalid'); }
        showToast('La clave y el nombre son obligatorios', 'error');
        return;
    }
    document.getElementById('diaForm').submit();
}

function submitDiaAndStay() {
    var badgeSelect = document.getElementById('badge_dia_select');
    var badgeOtro = document.getElementById('badge_dia_otro');
    var badge = badgeSelect.value === '__otro__' ? badgeOtro.value : badgeSelect.value;
    document.getElementById('badge_dia_hidden').value = badge;
    var dressSelect = document.getElementById('dresscode_dia_select');
    var dressOtro = document.getElementById('dresscode_dia_otro');
    var dresscode = dressSelect.value === '__otro__' ? dressOtro.value : dressSelect.value;
    document.getElementById('dresscode_dia_hidden').value = dresscode;

    var nombre = document.getElementById('nombre_dia').value.trim();
    var clave = document.getElementById('clave_dia').value.trim();
    if (!nombre || !clave) {
        if (!clave) { document.getElementById('clave_dia').focus(); document.getElementById('clave_dia').classList.add('is-invalid'); }
        if (!nombre) { document.getElementById('nombre_dia').focus(); document.getElementById('nombre_dia').classList.add('is-invalid'); }
        showToast('La clave y el nombre son obligatorios', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('diaForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitDiaAndStay"]');
    var saveBtn = document.getElementById('saveDiaBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('diaForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('diaId').value = nuevoId;
            if (document.getElementById('diaId').value === '0' || !document.getElementById('diaId').value) {
                document.getElementById('diaModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + nombre;
            }
            editDia(nuevoId);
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
// 7. ELIMINAR DÍA
// ============================================================
async function deleteDia(id) {
    if (!await confirmDelete('¿Eliminar este día y todos sus horarios?')) return;
    fetch('actions/delete_dia.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.day-card[data-id="' + id + '"]');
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
    .catch(function() { showToast('Error de conexión', 'error'); });
}

// ============================================================
// 8. MODAL HORARIO - ABRIR / EDITAR
// ============================================================
function openHorarioModal(diaId) {
    var modal = document.getElementById('horarioModal');
    document.getElementById('horarioDiaId').value = diaId;
    document.getElementById('horarioId').value = '0';
    document.getElementById('horarioForm').reset();
    document.getElementById('horarioModalTitle').innerHTML = '<i class="fas fa-clock"></i> Nuevo horario';
    document.getElementById('destacado').checked = false;
    selectDotColor('gold');
    document.getElementById('hora').value = '';
    document.getElementById('evento').value = '';
    document.getElementById('ubicacion_select').value = '';
    document.getElementById('ubicacion_otro').style.display = 'none';
    document.getElementById('ubicacion_otro').value = '';
    document.getElementById('ubicacion_hidden').value = '';
    switchHorarioTab(1);
    updateHorarioPreview();
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function editHorario(id) {
    console.log('editHorario llamado con ID:', id);
    fetch('actions/get_horario.php?id=' + id)
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) {
                var h = data.data;
                document.getElementById('horarioId').value = h.id;
                document.getElementById('horarioDiaId').value = h.dia_id;
                document.getElementById('hora').value = h.hora;
                document.getElementById('evento').value = h.evento;
                // Ubicación
                var ubicSelect = document.getElementById('ubicacion_select');
                var ubicOtro = document.getElementById('ubicacion_otro');
                var ubicHidden = document.getElementById('ubicacion_hidden');
                var ubicVal = h.ubicacion || '';
                var optionExists = Array.from(ubicSelect.options).some(opt => opt.value === ubicVal);
                if (optionExists) {
                    ubicSelect.value = ubicVal;
                    ubicOtro.style.display = 'none';
                    ubicOtro.value = '';
                    ubicHidden.value = ubicVal;
                } else if (ubicVal) {
                    ubicSelect.value = '__otro__';
                    ubicOtro.style.display = 'block';
                    ubicOtro.value = ubicVal;
                    ubicHidden.value = '';
                } else {
                    ubicSelect.value = '';
                    ubicOtro.style.display = 'none';
                    ubicOtro.value = '';
                    ubicHidden.value = '';
                }
                selectDotColor(h.dot_color || 'muted');
                document.getElementById('destacado').checked = h.destacado == 1;
                document.getElementById('horarioModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar horario';
                switchHorarioTab(1);
                updateHorarioPreview();
                document.getElementById('horarioModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar el horario', 'error');
            }
        })
        .catch(function() { showToast('Error de conexión', 'error'); });
}

// ============================================================
// 9. GUARDAR HORARIO
// ============================================================
function submitHorario() {
    var ubicSelect = document.getElementById('ubicacion_select');
    var ubicOtro = document.getElementById('ubicacion_otro');
    var ubicacion = ubicSelect.value === '__otro__' ? ubicOtro.value : ubicSelect.value;
    document.getElementById('ubicacion_hidden').value = ubicacion;

    var hora = document.getElementById('hora').value.trim();
    var evento = document.getElementById('evento').value.trim();
    if (!hora || !evento) {
        if (!hora) { document.getElementById('hora').focus(); document.getElementById('hora').classList.add('is-invalid'); }
        if (!evento) { document.getElementById('evento').focus(); document.getElementById('evento').classList.add('is-invalid'); }
        showToast('Hora y evento son obligatorios', 'error');
        return;
    }
    document.getElementById('horarioForm').submit();
}

function submitHorarioAndStay() {
    var ubicSelect = document.getElementById('ubicacion_select');
    var ubicOtro = document.getElementById('ubicacion_otro');
    var ubicacion = ubicSelect.value === '__otro__' ? ubicOtro.value : ubicSelect.value;
    document.getElementById('ubicacion_hidden').value = ubicacion;

    var hora = document.getElementById('hora').value.trim();
    var evento = document.getElementById('evento').value.trim();
    if (!hora || !evento) {
        if (!hora) { document.getElementById('hora').focus(); document.getElementById('hora').classList.add('is-invalid'); }
        if (!evento) { document.getElementById('evento').focus(); document.getElementById('evento').classList.add('is-invalid'); }
        showToast('Hora y evento son obligatorios', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('horarioForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitHorarioAndStay"]');
    var saveBtn = document.getElementById('saveHorarioBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('horarioForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('horarioId').value = nuevoId;
            if (document.getElementById('horarioId').value === '0' || !document.getElementById('horarioId').value) {
                document.getElementById('horarioModalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar horario';
            }
            editHorario(nuevoId);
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
// 10. ELIMINAR HORARIO
// ============================================================
function deleteHorario(id) {
    console.log('deleteHorario llamado con ID:', id);
    if (!confirm('¿Eliminar este horario?')) return;
    fetch('actions/delete_horario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast(data.message, 'success');
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            var cardItem = document.querySelector('.schedule-item .edit-horario-btn[data-id="' + id + '"]')?.closest('.schedule-item');
            if (cardItem) cardItem.remove();
            var dayCard = document.querySelector('.day-card[data-id="' + (data.dia_id || '') + '"]');
            if (dayCard) {
                var scheduleContainer = dayCard.querySelector('.day-schedule');
                if (scheduleContainer && scheduleContainer.querySelectorAll('.schedule-item').length === 0) {
                    scheduleContainer.innerHTML = '<span class="no-schedule">Sin horarios</span>';
                }
            }
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(function() { showToast('Error de conexión', 'error'); });
}

// ============================================================
// 11. FILTROS Y VISTAS
// ============================================================
function filterProgram() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var filterDestacados = document.getElementById('filterDestacados').value;
    var totalVisibles = 0;
    
    document.querySelectorAll('.day-card').forEach(function(card) {
        var nombre = card.dataset.nombre || '';
        var matchQuery = nombre.includes(query);
        card.style.display = matchQuery ? '' : 'none';
    });
    
    document.querySelectorAll('#tableBody tr').forEach(function(row) {
        var dia = row.dataset.dia || '';
        var destacado = row.dataset.destacado || '0';
        var matchQuery = dia.includes(query);
        var matchDestacado = filterDestacados === 'all' || 
                             (filterDestacados === 'destacados' && destacado === '1') ||
                             (filterDestacados === 'no-destacados' && destacado === '0');
        var show = matchQuery && matchDestacado;
        row.style.display = show ? '' : 'none';
        if (show) totalVisibles++;
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' horarios';
}

function setView(view) {
    var grid = document.getElementById('programGrid');
    var table = document.getElementById('programTable');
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
// 12. INICIALIZACIÓN Y DELEGACIÓN DE EVENTOS
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM cargado, inicializando program.php...');
    updateDiaPreview();
    updateHorarioPreview();
    filterProgram();
    
    // Delegación para botones de editar/eliminar horario en tarjetas
    document.querySelector('#programContainer')?.addEventListener('click', function(e) {
        const editBtn = e.target.closest('.edit-horario-btn');
        if (editBtn) {
            e.preventDefault();
            const id = editBtn.dataset.id;
            if (id) {
                console.log('Editando horario ID:', id);
                editHorario(id);
            }
            return;
        }
        const deleteBtn = e.target.closest('.delete-horario-btn');
        if (deleteBtn) {
            e.preventDefault();
            const id = deleteBtn.dataset.id;
            if (id) {
                console.log('Eliminando horario ID:', id);
                deleteHorario(id);
            }
            return;
        }
    });
    
    document.querySelectorAll('input[type="text"], input[type="time"], select').forEach(function(input) {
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
// 13. TOAST Y CONFIRM (si no existen)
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
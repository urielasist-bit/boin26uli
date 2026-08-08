<?php
// music.php - Gestión de canciones (Versión Premium Ultra Amigable)
$page_title = 'Música';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// Obtener canciones ordenadas por votos (descendente)
$stmt = $pdo->query("SELECT * FROM canciones ORDER BY votos DESC, id ASC");
$canciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================================
// CÁLCULO DE ESTADÍSTICAS
// ============================================================
$total_canciones = count($canciones);
$total_votos = array_sum(array_column($canciones, 'votos'));
$cancion_mas_votada = !empty($canciones) ? $canciones[0] : null;
$promedio_votos = $total_canciones > 0 ? round($total_votos / $total_canciones, 1) : 0;

include 'includes/header.php';
?>

<style>
/* ============================================================
   ESTILOS PREMIUM PARA MÚSICA (Ultra Amigable)
   ============================================================ */

/* --- Estadísticas (4 tarjetas) --- */
.stats-grid-music {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card-music {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 14px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.stat-card-music:hover {
    border-color: rgba(212, 175, 55, 0.15);
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
.stat-card-music .stat-icon {
    font-size: 1.8rem;
    opacity: 0.15;
    position: absolute;
    right: 1.2rem;
    top: 0.8rem;
    color: #d4af37;
}
.stat-card-music .stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: #f5f0eb;
    line-height: 1.2;
}
.stat-card-music .stat-label {
    font-size: 0.7rem;
    color: #8a8580;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-top: 0.1rem;
}
.stat-card-music .stat-sub {
    font-size: 0.65rem;
    color: #5a554f;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-wrap: wrap;
}
.stat-card-music .stat-sub .gold { color: #d4af37; }

/* --- Tarjetas de canciones --- */
.music-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}
.music-card {
    background: #1a1a1a;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.06);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    display: flex;
    flex-direction: column;
}
.music-card:hover {
    border-color: rgba(212, 175, 55, 0.18);
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}
.music-card .music-card-body {
    padding: 1.2rem 1.5rem 1rem 1.5rem;
    flex: 1;
}
.music-card .music-card-body .music-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: #f5f0eb;
    margin-bottom: 0.2rem;
}
.music-card .music-card-body .music-artist {
    font-size: 0.9rem;
    color: #8a8580;
    margin-bottom: 0.8rem;
}
.music-card .music-card-body .music-votes {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    margin-bottom: 0.3rem;
}
.music-card .music-card-body .music-votes .votes-number {
    font-size: 1.2rem;
    font-weight: 600;
    color: #d4af37;
    min-width: 40px;
}
.music-card .music-card-body .music-votes .votes-bar {
    flex: 1;
    height: 4px;
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    overflow: hidden;
}
.music-card .music-card-body .music-votes .votes-bar .bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #d4af37, #f0ece6);
    border-radius: 4px;
    transition: width 0.6s ease;
}
.music-card .music-card-body .music-rank {
    font-size: 0.7rem;
    color: #5a554f;
}
.music-card .music-card-body .music-rank .rank-number {
    color: #d4af37;
    font-weight: 500;
}
.music-card .music-card-actions {
    display: flex;
    gap: 0.3rem;
    justify-content: flex-end;
    padding: 0.6rem 1.2rem 1rem 1.2rem;
    border-top: 1px solid rgba(255,255,255,0.03);
    opacity: 0;
    transition: opacity 0.3s ease;
}
.music-card:hover .music-card-actions {
    opacity: 1;
}
.music-card .music-card-actions .btn-action {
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
.music-card .music-card-actions .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.music-card .music-card-actions .btn-action.danger:hover {
    border-color: rgba(231,76,60,0.2);
    color: #e74c3c;
    background: rgba(231,76,60,0.04);
}

/* ===== TABLA PREMIUM (mejorada) ===== */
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

/* ============================================================
   MODAL ULTRA AMIGABLE (SIN PESTAÑAS)
   ============================================================ */
#musicModal .modal-content {
    max-width: 700px;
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

/* --- Input de votos con botones + y - --- */
.votes-input-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.votes-input-group .btn-vote-adjust {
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
.votes-input-group .btn-vote-adjust:hover {
    background: #d4af37;
    color: #0a0a0a;
}
.votes-input-group .btn-vote-adjust:active {
    transform: scale(0.92);
}
.votes-input-group input[type="number"] {
    width: 80px;
    text-align: center;
    -moz-appearance: textfield;
}
.votes-input-group input[type="number"]::-webkit-outer-spin-button,
.votes-input-group input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* --- Preview en vivo --- */
.preview-wrapper { width:100%; max-width:400px; }
.preview-song-card {
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    border: 1px solid rgba(212,175,55,0.06);
    padding: 1.2rem 1.5rem;
    transition: all 0.3s ease;
}
.preview-song-card .preview-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: #f5f0eb;
}
.preview-song-card .preview-artist {
    font-size: 0.9rem;
    color: #8a8580;
    margin-bottom: 0.5rem;
}
.preview-song-card .preview-votes {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.preview-song-card .preview-votes .preview-votes-number {
    font-size: 1.1rem;
    font-weight: 600;
    color: #d4af37;
}
.preview-song-card .preview-votes .preview-votes-bar {
    flex: 1;
    height: 4px;
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    overflow: hidden;
}
.preview-song-card .preview-votes .preview-votes-bar .preview-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #d4af37, #f0ece6);
    border-radius: 4px;
    width: 50%;
    transition: width 0.4s ease;
}
.preview-song-card .preview-rank {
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
    .stats-grid-music { grid-template-columns:1fr 1fr; }
    .music-grid { grid-template-columns:1fr; }
    .music-card .music-card-actions { opacity:1; }
}
@media (max-width: 480px) {
    .stats-grid-music { grid-template-columns:1fr; }
    .modal-header-premium .status-badge { display:none; }
    .modal-form-col { padding:1rem; }
    .music-card .music-card-body .music-title { font-size:1rem; }
    .votes-input-group input[type="number"] { width:60px; }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA Y ESTADÍSTICAS (4 tarjetas) -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-music text-[#d4af37]"></i> Música
        </h2>
        <p class="text-sm text-gray-400 mt-1">Gestiona las canciones de la playlist de la boda.</p>
    </div>
    <button onclick="openMusicModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nueva canción
    </button>
</div>

<!-- ===== ESTADÍSTICAS (4 tarjetas) ===== -->
<div class="stats-grid-music">
    <div class="stat-card-music">
        <span class="stat-icon"><i class="fas fa-music"></i></span>
        <div class="stat-number"><?= $total_canciones ?></div>
        <div class="stat-label">Total canciones</div>
        <div class="stat-sub">
            <?= $total_canciones > 0 ? 'En la playlist' : 'Sin canciones aún' ?>
        </div>
    </div>
    <div class="stat-card-music">
        <span class="stat-icon"><i class="fas fa-heart"></i></span>
        <div class="stat-number"><?= $total_votos ?></div>
        <div class="stat-label">Votos totales</div>
        <div class="stat-sub">
            <?= $total_votos > 0 ? 'Acumulados por los invitados' : 'Sin votos aún' ?>
        </div>
    </div>
    <div class="stat-card-music">
        <span class="stat-icon"><i class="fas fa-crown"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $cancion_mas_votada ? htmlspecialchars($cancion_mas_votada['titulo']) : '—' ?>
        </div>
        <div class="stat-label">Canción más votada</div>
        <div class="stat-sub">
            <?php if ($cancion_mas_votada): ?>
                <?= $cancion_mas_votada['votos'] ?> votos · <?= htmlspecialchars($cancion_mas_votada['artista']) ?>
            <?php else: ?>
                Sin canciones
            <?php endif; ?>
        </div>
    </div>
    <div class="stat-card-music">
        <span class="stat-icon"><i class="fas fa-chart-line"></i></span>
        <div class="stat-number" style="font-size:1.4rem; font-weight:400;">
            <?= $promedio_votos ?>
        </div>
        <div class="stat-label">Promedio de votos</div>
        <div class="stat-sub">
            <?= $total_canciones > 0 ? 'Por canción' : 'Sin datos' ?>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- BARRA DE HERRAMIENTAS (buscador) -->
<!-- ============================================================ -->
<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">
    <div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">
        <i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>
        <input type="text" id="searchInput" placeholder="Buscar por título o artista..." oninput="filterMusic()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">
        <button class="active" id="viewCards" onclick="setView('cards')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-th-large"></i> Tarjetas
        </button>
        <button id="viewTable" onclick="setView('table')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">
            <i class="fas fa-list"></i> Tabla
        </button>
    </div>
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= $total_canciones ?> canciones</span>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TARJETAS -->
<!-- ============================================================ -->
<div id="musicContainer">
    <div class="music-grid" id="musicGrid">
        <?php if (empty($canciones)): ?>
            <div class="text-center py-12 text-gray-400" style="grid-column: 1 / -1;">
                <i class="fas fa-music text-4xl block mb-3 opacity-20"></i>
                No hay canciones aún. <button onclick="openMusicModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
            </div>
        <?php else: ?>
            <?php 
            $max_votos = max(array_column($canciones, 'votos'));
            $max_votos = $max_votos > 0 ? $max_votos : 1;
            $rank = 0;
            $last_votes = null;
            foreach ($canciones as $index => $c): 
                $rank = ($last_votes !== null && $c['votos'] < $last_votes) ? $index + 1 : $rank;
                if ($last_votes === null) $rank = 1;
                $last_votes = $c['votos'];
                $porcentaje = round(($c['votos'] / $max_votos) * 100);
            ?>
            <div class="music-card" data-id="<?= $c['id'] ?>" data-titulo="<?= strtolower(htmlspecialchars($c['titulo'])) ?>" data-artista="<?= strtolower(htmlspecialchars($c['artista'])) ?>">
                <div class="music-card-body">
                    <div class="music-title"><?= htmlspecialchars($c['titulo']) ?></div>
                    <div class="music-artist"><?= htmlspecialchars($c['artista']) ?></div>
                    <div class="music-votes">
                        <span class="votes-number"><?= $c['votos'] ?></span>
                        <div class="votes-bar">
                            <div class="bar-fill" style="width: <?= $porcentaje ?>%;"></div>
                        </div>
                    </div>
                    <div class="music-rank">Posición <span class="rank-number">#<?= $rank ?></span></div>
                </div>
                <div class="music-card-actions">
                    <button class="btn-action" onclick="editMusic(<?= $c['id'] ?>)"><i class="fas fa-edit"></i> Editar</button>
                    <button class="btn-action danger" onclick="deleteMusic(<?= $c['id'] ?>)"><i class="fas fa-trash"></i> Eliminar</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- VISTA DE TABLA (mejorada) -->
<!-- ============================================================ -->
<div id="musicTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Canción</th>
                    <th>Artista</th>
                    <th style="text-align:center;">Votos</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php if (empty($canciones)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-400">
                            <i class="fas fa-music text-4xl block mb-3 opacity-20"></i>
                            No hay canciones aún. <button onclick="openMusicModal()" class="text-[#d4af37] hover:underline">Crea la primera</button>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $rank = 0;
                    $last_votes = null;
                    foreach ($canciones as $index => $c): 
                        $rank = ($last_votes !== null && $c['votos'] < $last_votes) ? $index + 1 : $rank;
                        if ($last_votes === null) $rank = 1;
                        $last_votes = $c['votos'];
                    ?>
                    <tr id="row-<?= $c['id'] ?>" class="group" data-id="<?= $c['id'] ?>" data-titulo="<?= strtolower(htmlspecialchars($c['titulo'])) ?>" data-artista="<?= strtolower(htmlspecialchars($c['artista'])) ?>">
                        <td class="text-gray-500 text-sm"><?= $rank ?></td>
                        <td><span class="font-medium text-white"><?= htmlspecialchars($c['titulo']) ?></span></td>
                        <td class="text-gray-300"><?= htmlspecialchars($c['artista']) ?></td>
                        <td style="text-align:center;">
                            <span class="badge-status gold"><?= $c['votos'] ?> votos</span>
                        </td>
                        <td style="text-align:center;">
                            <div class="flex items-center justify-center gap-1 opacity-70 group-hover:opacity-100 transition">
                                <button onclick="editMusic(<?= $c['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteMusic(<?= $c['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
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
<div id="musicModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-music"></i> Nueva canción</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Vista previa</span>
                <button class="modal-close" onclick="closeModal('musicModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_music.php" id="musicForm" novalidate>
                    <input type="hidden" name="id" id="musicId" value="0">
                    
                    <!-- TÍTULO -->
                    <div class="form-group">
                        <label for="titulo">Título <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Perfect, Fly Me To The Moon, All of Me...</span>
                            </span>
                        </label>
                        <input type="text" id="titulo" name="titulo" class="form-control" required placeholder="Ej: Perfect" oninput="updatePreview(); validateField(this);">
                    </div>
                    
                    <!-- ARTISTA -->
                    <div class="form-group">
                        <label for="artista">Artista <span class="required">*</span>
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Ej: Ed Sheeran, Frank Sinatra, John Legend...</span>
                            </span>
                        </label>
                        <input type="text" id="artista" name="artista" class="form-control" required placeholder="Ej: Ed Sheeran" oninput="updatePreview(); validateField(this);">
                    </div>
                    
                    <!-- VOTOS (con botones + y -) -->
                    <div class="form-group">
                        <label for="votos">Votos iniciales
                            <span class="tooltip-trigger">
                                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                <span class="tooltip-bubble">Número de votos con los que empezará esta canción. Usa los botones + y - para ajustar.</span>
                            </span>
                        </label>
                        <div class="votes-input-group">
                            <button type="button" class="btn-vote-adjust" onclick="adjustVotes(-1)">−</button>
                            <input type="number" id="votos" name="votos" class="form-control" value="0" min="0" step="1" oninput="updatePreview();">
                            <button type="button" class="btn-vote-adjust" onclick="adjustVotes(1)">+</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-song-card" id="previewCard">
                        <div class="preview-title" id="previewTitulo">Nombre de la canción</div>
                        <div class="preview-artist" id="previewArtista">Artista</div>
                        <div class="preview-votes">
                            <span class="preview-votes-number" id="previewVotos">0</span>
                            <div class="preview-votes-bar">
                                <div class="preview-bar-fill" id="previewBar" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div class="preview-rank">Posición: <span id="previewRank">#1</span> · <span id="previewRankText">primera</span></div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Así se verá en la lista de votación
                    </p>
                </div>
            </div>
        </div>
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('musicModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitMusicAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;">
                <i class="fas fa-save"></i> Guardar y continuar
            </button>
            <button type="button" onclick="submitMusic()" class="btn btn-gold" id="saveBtn">
                <i class="fas fa-check"></i> Guardar cambios
            </button>
        </div>
    </div>
</div>

<script>
console.log('✅ music.php cargado (versión ultra amigable)');

// ============================================================
// AJUSTE DE VOTOS (+ y -)
// ============================================================
function adjustVotes(delta) {
    var input = document.getElementById('votos');
    var current = parseInt(input.value) || 0;
    var newVal = Math.max(0, current + delta);
    input.value = newVal;
    updatePreview();
}

// ============================================================
// PREVIEW EN VIVO
// ============================================================
function updatePreview() {
    var titulo = document.getElementById('titulo').value || 'Nombre de la canción';
    var artista = document.getElementById('artista').value || 'Artista';
    var votos = parseInt(document.getElementById('votos').value) || 0;
    
    document.getElementById('previewTitulo').textContent = titulo;
    document.getElementById('previewArtista').textContent = artista;
    document.getElementById('previewVotos').textContent = votos;
    
    // Barra de popularidad (simulada con un máximo de 20 votos para la preview)
    var maxPreview = 20;
    var porcentaje = Math.min(100, (votos / maxPreview) * 100);
    document.getElementById('previewBar').style.width = porcentaje + '%';
    
    // Posición (simulada)
    var rank = 1;
    var rankText = 'primera';
    if (votos > 0 && votos < 5) { rank = 2; rankText = 'segunda'; }
    else if (votos >= 5 && votos < 10) { rank = 3; rankText = 'tercera'; }
    else if (votos >= 10) { rank = 4; rankText = 'cuarta'; }
    document.getElementById('previewRank').textContent = '#' + rank;
    document.getElementById('previewRankText').textContent = rankText + ' posición';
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
function openMusicModal(id) {
    var modal = document.getElementById('musicModal');
    if (id) {
        editMusic(id);
        return;
    }
    document.getElementById('musicForm').reset();
    document.getElementById('musicId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-music"></i> Nueva canción';
    document.getElementById('titulo').value = '';
    document.getElementById('artista').value = '';
    document.getElementById('votos').value = '0';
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

function editMusic(id) {
    fetch('actions/get_music.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var m = data.data;
                document.getElementById('musicId').value = m.id;
                document.getElementById('titulo').value = m.titulo;
                document.getElementById('artista').value = m.artista;
                document.getElementById('votos').value = m.votos || 0;
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + m.titulo;
                updatePreview();
                document.getElementById('musicModal').classList.add('open');
                document.body.style.overflow = 'hidden';
            } else {
                showToast('Error al cargar la canción', 'error');
            }
        })
        .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// GUARDAR CANCIÓN
// ============================================================
function submitMusic() {
    var titulo = document.getElementById('titulo').value.trim();
    var artista = document.getElementById('artista').value.trim();
    if (!titulo || !artista) {
        if (!titulo) { document.getElementById('titulo').focus(); document.getElementById('titulo').classList.add('is-invalid'); }
        if (!artista) { document.getElementById('artista').focus(); document.getElementById('artista').classList.add('is-invalid'); }
        showToast('El título y el artista son obligatorios', 'error');
        return;
    }
    document.getElementById('musicForm').submit();
}

function submitMusicAndStay() {
    var titulo = document.getElementById('titulo').value.trim();
    var artista = document.getElementById('artista').value.trim();
    if (!titulo || !artista) {
        if (!titulo) { document.getElementById('titulo').focus(); document.getElementById('titulo').classList.add('is-invalid'); }
        if (!artista) { document.getElementById('artista').focus(); document.getElementById('artista').classList.add('is-invalid'); }
        showToast('El título y el artista son obligatorios', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('musicForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitMusicAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    
    stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    stayBtn.disabled = true;
    saveBtn.disabled = true;
    
    fetch(document.getElementById('musicForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('musicId').value = nuevoId;
            if (document.getElementById('musicId').value === '0' || !document.getElementById('musicId').value) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + titulo;
            }
            editMusic(nuevoId);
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
// ELIMINAR CANCIÓN
// ============================================================
async function deleteMusic(id) {
    if (!await confirmDelete('¿Eliminar esta canción?')) return;
    fetch('actions/delete_music.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.music-card[data-id="' + id + '"]');
            if (card) {
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            // Actualizar contador de resultados
            filterMusic();
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(() => showToast('Error de conexión', 'error'));
}

// ============================================================
// FILTROS Y VISTAS
// ============================================================
function filterMusic() {
    var query = document.getElementById('searchInput').value.toLowerCase().trim();
    var totalVisibles = 0;
    
    document.querySelectorAll('.music-card').forEach(function(card) {
        var titulo = card.dataset.titulo || '';
        var artista = card.dataset.artista || '';
        var match = titulo.includes(query) || artista.includes(query);
        card.style.display = match ? '' : 'none';
        if (match) totalVisibles++;
    });
    
    document.querySelectorAll('#tableBody tr').forEach(function(row) {
        var titulo = row.dataset.titulo || '';
        var artista = row.dataset.artista || '';
        var match = titulo.includes(query) || artista.includes(query);
        row.style.display = match ? '' : 'none';
    });
    
    document.getElementById('resultCount').textContent = totalVisibles + ' canciones';
}

function setView(view) {
    var grid = document.getElementById('musicGrid');
    var table = document.getElementById('musicTable');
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
    filterMusic();
    
    document.querySelectorAll('input[type="text"], input[type="number"]').forEach(function(input) {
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
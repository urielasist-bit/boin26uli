<?php
// hotels.php - Gestión de hoteles (Versión 5.0 - Preview de estrellas corregido)
$page_title = 'Hoteles';
require_once 'includes/auth.php';
require_once '../db_config.php';
require_once 'includes/config/global.php';
require_once 'includes/helpers/helpers.php';
require_once 'includes/helpers/ui_helpers.php';
require_once 'includes/core/BaseService.php';
require_once 'includes/core/BaseController.php';
require_once 'includes/services/HotelService.php';

// ============================================================
// DEFINIR HOTELCONTROLLER CON MÉTODOS PÚBLICOS
// ============================================================
class HotelController extends BaseController
{
    public function __construct($pdo)
    {
        $service = new HotelService($pdo);
        $config = cargarConfigSeccion('hotels');
        parent::__construct($service, $config, 'hotels');
    }

    public function getAllData()
    {
        return $this->service->getAll();
    }

    public function getEstadisticas()
    {
        return $this->calcularEstadisticas();
    }

    protected function calcularEstadisticas()
    {
        $data = $this->service->getAll();
        $total = count($data);
        $baja = 0;
        $precios = [];
        $distribucion = ['resort' => 0, 'boutique' => 0, 'apartamento' => 0, 'otros' => 0];

        foreach ($data as $h) {
            if (!empty($h['disponibilidad'])) {
                preg_match('/⭐ (\d+)/', $h['disponibilidad'], $matches);
                $num = isset($matches[1]) ? (int)$matches[1] : 0;
                if ($num > 0 && $num < 5) $baja++;
            }
            if (!empty($h['precio'])) {
                preg_match('/Desde \$([\d,]+)/', $h['precio'], $matches);
                if (isset($matches[1])) {
                    $precios[] = (int)str_replace(',', '', $matches[1]);
                }
            }
            $class = $h['badge_class'] ?? 'otros';
            if (isset($distribucion[$class])) $distribucion[$class]++;
            else $distribucion['otros']++;
        }

        $min = !empty($precios) ? min($precios) : 0;
        $max = !empty($precios) ? max($precios) : 0;
        $avg = !empty($precios) ? round(array_sum($precios) / count($precios)) : 0;

        $ultimo = !empty($data) ? $data[array_key_last($data)] : null;

        return [
            'total' => [
                'value' => $total,
                'sub' => $baja > 0 ? "⚠️ $baja con disponibilidad baja" : '✅ Buena disponibilidad'
            ],
            'precios' => [
                'value' => '$' . number_format($min, 0, '.', ',') . ' – $' . number_format($max, 0, '.', ','),
                'sub' => 'Promedio: $' . number_format($avg, 0, '.', ',')
            ],
            'distribucion' => [
                'value' => array_sum($distribucion),
                'sub' => $this->renderDistribucion($distribucion)
            ],
            'ultimo' => [
                'value' => $ultimo ? htmlspecialchars($ultimo['nombre']) : '—',
                'sub' => $ultimo ? 'ID: ' . $ultimo['id'] : 'Aún no hay hoteles'
            ]
        ];
    }

    private function renderDistribucion($dist)
    {
        $html = '';
        if ($dist['resort'] > 0) $html .= "<span class='badge-item'><strong>{$dist['resort']}</strong> Resort</span> ";
        if ($dist['boutique'] > 0) $html .= "<span class='badge-item'><strong>{$dist['boutique']}</strong> Boutique</span> ";
        if ($dist['apartamento'] > 0) $html .= "<span class='badge-item'><strong>{$dist['apartamento']}</strong> Apartamento</span> ";
        if ($dist['otros'] > 0) $html .= "<span class='badge-item'><strong>{$dist['otros']}</strong> Otros</span> ";
        return $html;
    }
}

// ============================================================
// CONEXIÓN A BASE DE DATOS
// ============================================================
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión a la base de datos: ' . $e->getMessage());
}

// ============================================================
// CONFIGURACIÓN Y EJECUCIÓN
// ============================================================
$config = cargarConfigSeccion('hotels');
if (!$config) {
    die('Configuración de la sección no encontrada');
}

$controller = new HotelController($pdo);
$data = $controller->getAllData();
$stats = $controller->getEstadisticas();

include 'includes/header.php';
?>

<!-- ===== ESTADÍSTICAS ===== -->
<?php
$statsHtml = '';
foreach ($stats as $key => $stat) {
    $icon = match($key) {
        'total' => 'fa-hotel',
        'precios' => 'fa-tag',
        'distribucion' => 'fa-layer-group',
        'ultimo' => 'fa-clock',
        default => 'fa-circle'
    };
    $statsHtml .= '<div class="stat-card-premium">';
    $statsHtml .= '<span class="stat-icon"><i class="fas ' . $icon . '"></i></span>';
    $statsHtml .= '<div class="stat-number">' . $stat['value'] . '</div>';
    $statsHtml .= '<div class="stat-label">' . ucfirst(str_replace('_', ' ', $key)) . '</div>';
    if (isset($stat['sub'])) {
        $statsHtml .= '<div class="stat-sub">' . $stat['sub'] . '</div>';
    }
    $statsHtml .= '</div>';
}
echo '<div class="stats-grid-premium">' . $statsHtml . '</div>';
?>

<!-- ===== TOOLBAR ===== -->
<?= renderToolbar(['filtros' => ['resort' => 'Resort', 'boutique' => 'Boutique', 'apartamento' => 'Apartamento']]) ?>

<!-- ===== BOTÓN NUEVO ===== -->
<div class="flex justify-end mb-4">
    <button onclick="openHotelModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nuevo hotel
    </button>
</div>

<!-- ===== LISTADO DE HOTELES (TARJETAS) ===== -->
<div id="itemsGrid" class="hoteles-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:1.5rem;">
    <?php foreach ($data as $hotel): 
        $galeria = json_decode($hotel['galeria'] ?? '[]', true);
        $portada = isset($galeria[$hotel['portada'] ?? 0]) ? $galeria[$hotel['portada'] ?? 0] : null;
        $badgeClass = $BADGE_CLASSES[$hotel['badge_class'] ?? 'resort'] ?? $BADGE_CLASSES['resort'];
    ?>
        <div class="hotel-card" data-id="<?= $hotel['id'] ?>" data-search="<?= strtolower($hotel['nombre']) ?>" data-category="<?= $hotel['badge_class'] ?? 'otros' ?>" style="background:#1a1a1a; border-radius:16px; border:1px solid rgba(212,175,55,0.06); overflow:hidden; transition:all 0.4s cubic-bezier(0.22,1,0.36,1); box-shadow:0 4px 20px rgba(0,0,0,0.2);">
            <div class="card-visual" style="height:120px; display:flex; align-items:center; justify-content:center; position:relative; background:linear-gradient(135deg, <?= $GRADIENTES[$hotel['gradiente_clave'] ?? 'card_1']['colors'][0] ?>, <?= $GRADIENTES[$hotel['gradiente_clave'] ?? 'card_1']['colors'][1] ?>); overflow:hidden;">
                <?php if ($portada): ?>
                    <img src="<?= htmlspecialchars($portada) ?>" alt="<?= htmlspecialchars($hotel['nombre']) ?>" loading="lazy" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">
                <?php else: ?>
                    <span class="card-icon" style="font-size:3.5rem; color:rgba(255,255,255,0.08); z-index:1; position:relative;"><i class="fas <?= htmlspecialchars($hotel['icon'] ?? 'fa-hotel') ?>"></i></span>
                <?php endif; ?>
                <?php if ($hotel['badge']): ?>
                    <span class="card-badge" style="position:absolute; top:0.8rem; right:0.8rem; padding:0.15rem 0.8rem; border-radius:50px; font-size:0.55rem; font-weight:500; text-transform:uppercase; background:<?= $badgeClass['bg'] ?>; color:<?= $badgeClass['color'] ?>; border:1px solid <?= $badgeClass['color'] ?>40; z-index:2;">
                        <?= htmlspecialchars($hotel['badge']) ?>
                    </span>
                <?php endif; ?>
                <?php if ($hotel['disponibilidad']): ?>
                    <span class="card-availability" style="position:absolute; bottom:0.8rem; left:0.8rem; font-size:0.55rem; color:rgba(255,255,255,0.3); background:rgba(0,0,0,0.4); padding:0.15rem 0.6rem; border-radius:50px; backdrop-filter:blur(4px); z-index:2;"><?= htmlspecialchars($hotel['disponibilidad']) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body" style="padding:1rem 1.2rem 1.2rem; background:#1a1a1a;">
                <div class="card-name" style="font-size:1.1rem; font-weight:600; color:#f5f0eb; margin-bottom:0.1rem;">
                    <span style="color:#d4af37; margin-right:0.5rem; font-weight:400;">#<?= $hotel['orden'] ?></span>
                    <?= htmlspecialchars($hotel['nombre']) ?>
                </div>
                <div class="card-location" style="font-size:0.75rem; color:#8a8580; margin-bottom:0.5rem;">📍 <?= htmlspecialchars($hotel['ubicacion'] ?? 'Tu Ciudad') ?></div>
                <div class="card-meta" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.3rem;">
                    <span class="card-price" style="color:#d4af37; font-weight:500; font-size:0.85rem;"><?= htmlspecialchars($hotel['precio'] ?? '—') ?></span>
                    <span class="card-rating" style="color:#d4af37; font-size:0.85rem;"><?= htmlspecialchars($hotel['puntuacion'] ?? '') ?></span>
                </div>
                <div class="card-desc" style="font-size:0.7rem; color:#8a8580; margin-top:0.2rem; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;"><?= htmlspecialchars($hotel['descripcion'] ?? '') ?></div>
            </div>
            <div class="card-actions" style="display:flex; gap:0.3rem; justify-content:flex-end; padding:0.6rem 1.2rem 1rem; border-top:1px solid rgba(255,255,255,0.03);">
                <button class="btn-action" onclick="editHotel(<?= $hotel['id'] ?>)" style="padding:0.3rem 0.8rem; font-size:0.65rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#8a8580; cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.3rem;"><i class="fas fa-edit"></i> Editar</button>
                <button class="btn-action danger" onclick="deleteHotel(<?= $hotel['id'] ?>)" style="padding:0.3rem 0.8rem; font-size:0.65rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#8a8580; cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.3rem;"><i class="fas fa-trash"></i> Eliminar</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ===== LISTADO (TABLA) ===== -->
<div id="itemsTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Orden</th>
                    <th>Hotel</th>
                    <th>Badge</th>
                    <th>Precio</th>
                    <th>Imágenes</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $hotel): 
                    $galeria = json_decode($hotel['galeria'] ?? '[]', true);
                    $portada = isset($galeria[$hotel['portada'] ?? 0]) ? $galeria[$hotel['portada'] ?? 0] : null;
                    $badgeClass = $BADGE_CLASSES[$hotel['badge_class'] ?? 'resort'] ?? $BADGE_CLASSES['resort'];
                ?>
                <tr data-id="<?= $hotel['id'] ?>" data-search="<?= strtolower($hotel['nombre']) ?>" data-category="<?= $hotel['badge_class'] ?? 'otros' ?>">
                    <td class="text-gray-500 text-sm"><?= $hotel['id'] ?></td>
                    <td class="text-gray-500 text-sm"><?= $hotel['orden'] ?></td>
                    <td>
                        <div class="flex items-center gap-3">
                            <?php if ($portada): ?>
                                <img src="<?= htmlspecialchars($portada) ?>" alt="<?= htmlspecialchars($hotel['nombre']) ?>" class="hotel-thumb" loading="lazy" style="width:50px; height:50px; border-radius:8px; object-fit:cover; border:1px solid rgba(212,175,55,0.08);">
                            <?php else: ?>
                                <span class="text-2xl text-[#d4af37]"><i class="fas <?= htmlspecialchars($hotel['icon'] ?? 'fa-hotel') ?>"></i></span>
                            <?php endif; ?>
                            <div>
                                <div class="hotel-nombre"><?= htmlspecialchars($hotel['nombre']) ?></div>
                                <div class="text-xs text-gray-500"><?= htmlspecialchars($hotel['ubicacion'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?php if ($hotel['badge']): ?>
                            <span class="badge-status active" style="background:<?= $badgeClass['bg'] ?>; color:<?= $badgeClass['color'] ?>; border:1px solid <?= $badgeClass['color'] ?>40;">
                                <?= htmlspecialchars($hotel['badge']) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-gray-500 text-xs">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-sm text-gray-300"><?= htmlspecialchars($hotel['precio'] ?? '—') ?></td>
                    <td class="text-sm text-gray-400"><?= count($galeria) ?> 📸</td>
                    <td style="text-align:center;">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="editHotel(<?= $hotel['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                            <button onclick="deleteHotel(<?= $hotel['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL -->
<!-- ============================================================ -->
<?= renderModal('hotels', $config) ?>

<!-- ============================================================ -->
<!-- JAVASCRIPT ESPECÍFICO DE LA SECCIÓN (COMPLETO CON VERIFICACIONES) -->
<!-- ============================================================ -->
<script>
// ============================================================
// CONFIGURACIÓN DE LA SECCIÓN
// ============================================================
var seccion = 'hotels';
var config = <?= json_encode($config) ?>;

// ============================================================
// FUNCIONES DE TAGS (Servicios)
// ============================================================
function renderTags() {
    var container = document.getElementById('tagList');
    if (!container) return;
    container.innerHTML = '';
    tags.forEach(function(tag, index) {
        var span = document.createElement('span');
        span.className = 'tag-item';
        span.innerHTML = tag + ' <button type="button" class="tag-remove" data-index="' + index + '">&times;</button>';
        container.appendChild(span);
    });
    var serviciosInput = document.getElementById('servicios');
    if (serviciosInput) {
        serviciosInput.value = JSON.stringify(tags);
    }
    updatePreview();
}

var tags = [];

// ============================================================
// SELECTORES VISUALES
// ============================================================
function selectIcon(value) {
    var el = document.getElementById('icon');
    if (el) el.value = value;
    document.querySelectorAll('#iconSelector .icon-option').forEach(function(el) {
        el.classList.remove('active');
    });
    var active = document.querySelector('#iconSelector .icon-option[data-value="' + value + '"]');
    if (active) active.classList.add('active');
    updatePreview();
}

function selectGradient(value) {
    var el = document.getElementById('gradiente_clave');
    if (el) el.value = value;
    document.querySelectorAll('#gradientSelector .gradient-option').forEach(function(el) {
        el.classList.remove('active');
    });
    var active = document.querySelector('#gradientSelector .gradient-option[data-value="' + value + '"]');
    if (active) active.classList.add('active');
    updatePreview();
}

function selectBadgeClass(value) {
    var el = document.getElementById('badge_class');
    if (el) el.value = value;
    document.querySelectorAll('#badgeClassSelector .pill').forEach(function(el) {
        el.classList.remove('active');
    });
    var active = document.querySelector('#badgeClassSelector .pill[data-value="' + value + '"]');
    if (active) active.classList.add('active');
    updatePreview();
}

// ============================================================
// ESTRELLAS (CORREGIDO: guarda string de estrellas Y pinta visualmente)
// ============================================================
function setRating(value) {
    // value es el número de estrellas (1-5)
    var starsString = '★'.repeat(value);
    document.getElementById('puntuacion').value = starsString;
    
    // Actualizar visualmente el selector de estrellas
    var starSelector = document.getElementById('starSelector');
    if (starSelector) {
        var stars = starSelector.querySelectorAll('.star');
        stars.forEach(function(star, index) {
            if (index < value) {
                star.classList.add('active');
                star.style.color = '#d4af37';
                star.style.textShadow = '0 0 20px rgba(212,175,55,0.2)';
            } else {
                star.classList.remove('active');
                star.style.color = '#3a3535';
                star.style.textShadow = 'none';
            }
        });
    }
    
    // Actualizar etiqueta
    var label = document.getElementById('ratingLabel');
    if (label) {
        label.textContent = value + ' estrella' + (value > 1 ? 's' : '');
    }
    
    // Llamar a updatePreview para actualizar el preview con las estrellas
    updatePreview();
}
var currentRating = 5;

// ============================================================
// FORMATO AUTOMÁTICO (CON VERIFICACIONES DE ELEMENTOS)
// ============================================================
function formatPrice() {
    var numInput = document.getElementById('precio_num');
    if (!numInput) {
        console.warn('⚠️ Elemento precio_num no encontrado');
        return;
    }
    var num = numInput.value;
    var hidden = document.getElementById('precio');
    var preview = document.getElementById('precio_format_preview');
    if (!hidden) {
        console.warn('⚠️ Elemento hidden (precio) no encontrado');
        // Si no existe, no podemos hacer nada, pero seguimos para no interrumpir
    }
    if (num && parseFloat(num) > 0) {
        var numFloat = parseFloat(num);
        var formattedNumber = numFloat.toLocaleString('en-US');
        var formatted = 'Desde $' + formattedNumber + ' por noche';
        if (hidden) hidden.value = formatted;
        if (preview) preview.textContent = '→ ' + formatted;
    } else {
        if (hidden) hidden.value = '';
        if (preview) preview.textContent = '→ (ej: 20000)';
    }
    updatePreview();
}

function formatAvailability() {
    var numInput = document.getElementById('disponibilidad_num');
    if (!numInput) {
        console.warn('⚠️ Elemento disponibilidad_num no encontrado');
        return;
    }
    var num = numInput.value;
    var hidden = document.getElementById('disponibilidad');
    var preview = document.getElementById('disponibilidad_format_preview');
    if (!hidden) {
        console.warn('⚠️ Elemento hidden (disponibilidad) no encontrado');
    }
    if (num && parseInt(num) > 0) {
        var formatted = '⭐ ' + parseInt(num) + ' habitaciones disponibles';
        if (hidden) hidden.value = formatted;
        if (preview) preview.textContent = '→ ' + formatted;
    } else {
        if (hidden) hidden.value = '';
        if (preview) preview.textContent = '→ (ej: 8)';
    }
    updatePreview();
}

// ============================================================
// GALERÍA
// ============================================================
var galeriaActual = [];
var portadaSeleccionada = 0;

function renderGaleriaPreview() {
    var container = document.getElementById('galeriaPreview');
    if (!container) return;
    container.innerHTML = '';
    if (galeriaActual.length === 0) {
        container.innerHTML = '<span class="text-xs text-gray-500">No hay imágenes subidas aún.</span>';
        return;
    }
    galeriaActual.forEach(function(url, index) {
        var item = document.createElement('div');
        item.className = 'galeria-item' + (index === portadaSeleccionada ? ' active' : '');
        item.innerHTML = `
            <img src="${url}" alt="Imagen ${index+1}" loading="lazy">
            ${index === portadaSeleccionada ? '<span class="portada-badge">★ Portada</span>' : ''}
            <button type="button" class="delete-image" data-index="${index}" title="Eliminar imagen">&times;</button>
        `;
        item.addEventListener('click', function(e) {
            if (e.target.classList.contains('delete-image')) return;
            portadaSeleccionada = index;
            document.getElementById('portadaIdx').value = index;
            renderGaleriaPreview();
            updatePreview();
        });
        var deleteBtn = item.querySelector('.delete-image');
        deleteBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            var idx = parseInt(this.dataset.index);
            eliminarImagen(idx);
        });
        container.appendChild(item);
    });
    var galeriaActualInput = document.getElementById('galeriaActual');
    var portadaIdxInput = document.getElementById('portadaIdx');
    if (galeriaActualInput) galeriaActualInput.value = JSON.stringify(galeriaActual);
    if (portadaIdxInput) portadaIdxInput.value = portadaSeleccionada;
}

function eliminarImagen(index) {
    if (!confirm('¿Eliminar esta imagen?')) return;
    var urlEliminar = galeriaActual[index];
    galeriaActual.splice(index, 1);
    if (portadaSeleccionada >= galeriaActual.length) {
        portadaSeleccionada = Math.max(0, galeriaActual.length - 1);
    }
    var eliminarList = document.getElementById('imagenesEliminar');
    var prev = eliminarList.value ? JSON.parse(eliminarList.value) : [];
    prev.push(urlEliminar);
    eliminarList.value = JSON.stringify(prev);
    renderGaleriaPreview();
    updatePreview();
}

// ============================================================
// PREVIEW EN VIVO (CON PORTADA Y ESTRELLAS VISUALES) - CORREGIDO
// ============================================================
function updatePreview() {
    var nombre = document.getElementById('nombre')?.value || 'Nombre del hotel';
    var ubicacion = document.getElementById('ubicacion')?.value || 'Tu Ciudad';
    var precio = document.getElementById('precio')?.value || 'Desde $180 por noche';
    var disponibilidad = document.getElementById('disponibilidad')?.value || '⭐ 8 habitaciones disponibles';
    var badge = document.getElementById('badge')?.value || 'Recomendado';
    var descripcion = document.getElementById('descripcion')?.value || 'Descripción del hotel aparecerá aquí.';
    var icon = document.getElementById('icon')?.value || 'fa-hotel';
    var gradiente = document.getElementById('gradiente_clave')?.value || 'card_1';
    var badgeClass = document.getElementById('badge_class')?.value || 'resort';
    
    // --- OBTENER PUNTUACION Y CONVERTIR A ESTRELLAS SI ES NÚMERO ---
    var puntuacionRaw = document.getElementById('puntuacion')?.value || '★★★★★';
    var puntuacion = puntuacionRaw;
    // Si es numérico (1-5), convertirlo a estrellas
    if (!isNaN(puntuacionRaw) && puntuacionRaw >= 1 && puntuacionRaw <= 5) {
        puntuacion = '★'.repeat(parseInt(puntuacionRaw));
    }
    
    var gradientes = <?= json_encode($GRADIENTES) ?>;
    var colors = gradientes[gradiente]?.colors || ['#1a2a3a', '#2a4a5a'];
    var badgeClasses = <?= json_encode($BADGE_CLASSES) ?>;
    var bc = badgeClasses[badgeClass] || badgeClasses['resort'];
    
    // ----- OBTENER PORTADA -----
    var portadaUrl = null;
    var galeriaActualInput = document.getElementById('galeriaActual');
    var portadaIdxInput = document.getElementById('portadaIdx');
    if (galeriaActualInput && portadaIdxInput) {
        try {
            var galeria = JSON.parse(galeriaActualInput.value);
            var idx = parseInt(portadaIdxInput.value) || 0;
            if (galeria.length > 0 && idx < galeria.length) {
                portadaUrl = galeria[idx];
            }
        } catch(e) {}
    }
    
    var previewCard = document.getElementById('livePreviewCard');
    if (!previewCard) return;
    
    // Construir el HTML del preview incluyendo la portada
    var visualHTML = '';
    if (portadaUrl) {
        visualHTML = `<img src="${portadaUrl}" alt="${nombre}" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">`;
    } else {
        visualHTML = `<div class="card-icon" style="position:relative; z-index:1; font-size:3.5rem; color:rgba(255,255,255,0.1);"><i class="fas ${icon}"></i></div>`;
    }
    
    previewCard.innerHTML = `
        <div class="lodging-card" style="width:100%; background:#1a1a1a; border-radius:20px; border:1px solid rgba(212,175,55,0.06); overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,0.3);">
            <div class="card-visual" style="position:relative; height:160px; display:flex; align-items:center; justify-content:center; overflow:hidden; background:linear-gradient(135deg, ${colors[0]}, ${colors[1]});">
                ${visualHTML}
                <div class="card-badge" style="position:absolute; top:1rem; right:1rem; font-size:0.5rem; font-weight:400; text-transform:uppercase; letter-spacing:0.1em; color:#0a0a0a; padding:0.2rem 0.8rem; border-radius:50px; box-shadow:0 4px 15px rgba(212,175,55,0.2); z-index:2; background:${bc.bg}; color:${bc.color}; border:1px solid ${bc.color}40;">${badge}</div>
                <div class="card-availability" style="position:absolute; bottom:1rem; left:1rem; font-size:0.55rem; color:rgba(255,255,255,0.3); background:rgba(0,0,0,0.4); padding:0.15rem 0.6rem; border-radius:50px; border:1px solid rgba(255,255,255,0.05); z-index:2;">${disponibilidad}</div>
            </div>
            <div class="card-content" style="padding:1.5rem 1.8rem 1.8rem 1.8rem; background:#1a1a1a;">
                <h3 style="font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:400; color:#f0ece6; margin-bottom:0.2rem; letter-spacing:0.02em;">${nombre}</h3>
                <p class="card-location" style="font-size:0.8rem; color:#b5ada6; margin-bottom:0.5rem;"><i class="fas fa-map-pin gold" style="color:#d4af37;"></i> ${ubicacion}</p>
                <p class="card-description" style="font-size:0.85rem; color:#b5ada6; line-height:1.5; margin-bottom:1rem;">${descripcion}</p>
                <div class="hotel-servicios" id="previewServicios" style="display:flex; flex-wrap:wrap; gap:0.4rem; margin:0.5rem 0 0.8rem 0;"></div>
                <div class="card-meta" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem; flex-wrap:wrap; gap:0.5rem;">
                    <span class="card-price" style="font-size:0.9rem; font-weight:400; color:#d4af37;">${precio}</span>
                    <span class="card-rating" style="font-size:0.8rem; color:#d4af37; letter-spacing:0.05em;">${puntuacion}</span>
                </div>
                <button class="btn btn-sm btn-hotel-detail" style="pointer-events:none; opacity:0.6; width:100%; justify-content:center; padding:0.5rem 1.8rem; font-size:0.6rem; border-color:rgba(212,175,55,0.15); color:#d4af37; border-radius:50px;">Ver opciones</button>
            </div>
        </div>
    `;
    
    var serviciosContainer = document.getElementById('previewServicios');
    var tags = [];
    var serviciosInput = document.getElementById('servicios');
    if (serviciosInput && serviciosInput.value) {
        try { tags = JSON.parse(serviciosInput.value); } catch(e) { tags = serviciosInput.value.split(',').map(s => s.trim()).filter(s => s); }
    }
    if (serviciosContainer) {
        serviciosContainer.innerHTML = '';
        tags.forEach(function(servicio) {
            var span = document.createElement('span');
            span.style.cssText = 'background:rgba(212,175,55,0.08); padding:0.1rem 0.8rem; border-radius:50px; font-size:0.65rem; color:#c8c2bc; border:1px solid rgba(212,175,55,0.08);';
            span.textContent = servicio;
            serviciosContainer.appendChild(span);
        });
    }
}

// ============================================================
// FUNCIONES DE CRUD (editHotel CON VERIFICACIONES)
// ============================================================
function openHotelModal(id) {
    var modal = document.getElementById('hotelsModal');
    if (id) {
        editHotel(id);
        return;
    }
    var form = document.getElementById('hotelsForm');
    if (form) form.reset();
    var idInput = document.getElementById('hotelsId');
    if (idInput) idInput.value = '0';
    var title = document.getElementById('modalTitle');
    if (title) title.innerHTML = '<i class="fas fa-hotel"></i> Nuevo hotel';
    if (modal) modal.classList.add('open');
    document.body.style.overflow = 'hidden';
    updatePreview();
}

function closeModal(id) {
    var modal = document.getElementById(id);
    if (modal) modal.classList.remove('open');
    document.body.style.overflow = '';
}

function editHotel(id) {
    console.log('📡 Editando hotel ID:', id);
    fetch('actions/get_hotel.php?id=' + id)
        .then(function(response) {
            console.log('📥 Respuesta recibida, status:', response.status);
            return response.json();
        })
        .then(function(data) {
            console.log('📦 Datos recibidos:', data);
            if (data.success) {
                var h = data.data;
                // Asignar valores con verificaciones
                var el;
                el = document.getElementById('hotelsId');
                if (el) el.value = h.id;
                
                el = document.getElementById('nombre');
                if (el) el.value = h.nombre || '';
                el = document.getElementById('ubicacion');
                if (el) el.value = h.ubicacion || '';
                el = document.getElementById('badge');
                if (el) el.value = h.badge || '';
                el = document.getElementById('descripcion');
                if (el) el.value = h.descripcion || '';
                el = document.getElementById('descripcion_larga');
                if (el) el.value = h.descripcion_larga || '';
                el = document.getElementById('direccion');
                if (el) el.value = h.direccion || '';
                el = document.getElementById('coordenadas');
                if (el) el.value = h.coordenadas || '';
                el = document.getElementById('telefono');
                if (el) el.value = h.telefono || '';
                el = document.getElementById('email');
                if (el) el.value = h.email || '';

                // --- PRECIO ---
                var precioMatch = h.precio ? h.precio.match(/Desde \$([\d,]+)/) : null;
                el = document.getElementById('precio_num');
                if (el) {
                    if (precioMatch) {
                        var numLimpio = precioMatch[1].replace(/,/g, '');
                        el.value = numLimpio;
                    } else {
                        el.value = '';
                    }
                }
                formatPrice();

                // --- DISPONIBILIDAD ---
                var dispMatch = h.disponibilidad ? h.disponibilidad.match(/⭐ (\d+)/) : null;
                el = document.getElementById('disponibilidad_num');
                if (el) {
                    if (dispMatch) {
                        el.value = dispMatch[1];
                    } else {
                        el.value = '';
                    }
                }
                formatAvailability();

                // --- SERVICIOS ---
                tags = [];
                if (h.servicios) {
                    try {
                        var parsed = JSON.parse(h.servicios);
                        if (Array.isArray(parsed)) tags = parsed;
                        else if (typeof parsed === 'string') tags = parsed.split(',').map(s => s.trim()).filter(s => s);
                    } catch(e) {
                        tags = h.servicios.split(',').map(s => s.trim()).filter(s => s);
                    }
                }
                el = document.getElementById('servicios');
                if (el) el.value = JSON.stringify(tags);
                renderTags();

                // --- GALERÍA ---
                try {
                    galeriaActual = h.galeria ? JSON.parse(h.galeria) : [];
                } catch(e) {
                    galeriaActual = [];
                }
                portadaSeleccionada = parseInt(h.portada) || 0;
                if (portadaSeleccionada >= galeriaActual.length) portadaSeleccionada = 0;
                
                // Asegurar que los campos ocultos existan
                if (!document.getElementById('portadaIdx')) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.id = 'portadaIdx';
                    input.name = 'portada_idx';
                    input.value = portadaSeleccionada;
                    document.getElementById('hotelsForm').appendChild(input);
                } else {
                    document.getElementById('portadaIdx').value = portadaSeleccionada;
                }
                
                if (!document.getElementById('galeriaActual')) {
                    var input2 = document.createElement('input');
                    input2.type = 'hidden';
                    input2.id = 'galeriaActual';
                    input2.name = 'galeria_actual';
                    input2.value = JSON.stringify(galeriaActual);
                    document.getElementById('hotelsForm').appendChild(input2);
                } else {
                    document.getElementById('galeriaActual').value = JSON.stringify(galeriaActual);
                }
                
                var eliminarList = document.getElementById('imagenesEliminar');
                if (eliminarList) eliminarList.value = '';
                
                renderGaleriaPreview();

                // --- OTROS ---
                selectIcon(h.icon || 'fa-hotel');
                selectGradient(h.gradiente_clave || 'card_1');
                selectBadgeClass(h.badge_class || 'resort');

                // --- ESTRELLAS (maneja números y cadenas) ---
                var stars = h.puntuacion || '★★★★★';
                var count = 0;
                if (typeof stars === 'string' && stars.match(/★/g)) {
                    count = stars.match(/★/g).length;
                } else if (typeof stars === 'number' || !isNaN(stars)) {
                    count = parseInt(stars) || 0;
                }
                if (count > 0 && count <= 5) setRating(count);
                else setRating(5);

                var title = document.getElementById('modalTitle');
                if (title) title.innerHTML = '<i class="fas fa-edit"></i> Editar: ' + h.nombre;
                
                switchTab(1);
                // FORZAR ACTUALIZACIÓN DEL PREVIEW DESPUÉS DE setRating
                setTimeout(function() {
                    updatePreview();
                }, 50);
                
                var modal = document.getElementById('hotelsModal');
                if (modal) {
                    // Pequeño retraso para asegurar que el DOM se actualice
                    setTimeout(function() {
                        modal.classList.add('open');
                        document.body.style.overflow = 'hidden';
                    }, 50);
                }
            } else {
                showToast('❌ ' + (data.message || 'Error al cargar el hotel'), 'error');
            }
        })
        .catch(function(error) {
            console.error('❌ Error en fetch:', error);
            showToast('❌ Error de conexión: ' + error.message, 'error');
        });
}

function deleteHotel(id) {
    if (!confirm('¿Eliminar este hotel? Esta acción no se puede deshacer.')) return;
    fetch('actions/delete_hotel.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.hotel-card[data-id="' + id + '"]');
            if (card) { card.remove(); }
            var row = document.querySelector('#itemsTable tr[data-id="' + id + '"]');
            if (row) { row.remove(); }
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(function() { showToast('Error de conexión', 'error'); });
}

function submitForm() {
    var form = document.getElementById('hotelsForm');
    if (form) form.submit();
}

function submitFormAndStay() {
    var formData = new FormData(document.getElementById('hotelsForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitFormAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    if (stayBtn) stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    if (stayBtn) stayBtn.disabled = true;
    if (saveBtn) saveBtn.disabled = true;
    fetch(document.getElementById('hotelsForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            var idInput = document.getElementById('hotelsId');
            if (idInput) idInput.value = nuevoId;
            editHotel(nuevoId);
        } else {
            showToast('❌ ' + (data.message || 'Error al guardar'), 'error');
        }
        if (stayBtn) {
            stayBtn.innerHTML = '<i class="fas fa-save"></i> Guardar y continuar';
            stayBtn.disabled = false;
        }
        if (saveBtn) saveBtn.disabled = false;
    })
    .catch(function() {
        showToast('❌ Error de conexión', 'error');
        if (stayBtn) {
            stayBtn.innerHTML = '<i class="fas fa-save"></i> Guardar y continuar';
            stayBtn.disabled = false;
        }
        if (saveBtn) saveBtn.disabled = false;
    });
}

function switchTab(index) {
    document.querySelectorAll('.tab-btn').forEach(function(btn) { btn.classList.remove('active'); });
    document.querySelectorAll('.tab-pane').forEach(function(pane) { pane.classList.remove('active'); });
    var activeBtn = document.querySelector('.tab-btn[data-tab="' + index + '"]');
    if (activeBtn) activeBtn.classList.add('active');
    var activePane = document.getElementById('tab' + index);
    if (activePane) activePane.classList.add('active');
}

// ============================================================
// INICIALIZACIÓN
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tags
    var serviciosInput = document.getElementById('serviciosInput');
    if (serviciosInput) {
        serviciosInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                var val = this.value.trim();
                if (val && !tags.includes(val)) {
                    tags.push(val);
                    renderTags();
                    this.value = '';
                }
            }
        });
    }
    var tagList = document.getElementById('tagList');
    if (tagList) {
        tagList.addEventListener('click', function(e) {
            var btn = e.target.closest('.tag-remove');
            if (btn) {
                var idx = parseInt(btn.dataset.index);
                tags.splice(idx, 1);
                renderTags();
            }
        });
    }
    // Inicializar galería
    var galeriaInput = document.getElementById('galeria_input');
    if (galeriaInput) {
        galeriaInput.addEventListener('change', function(e) {
            var files = this.files;
            if (files.length === 0) return;
            var progressBar = document.getElementById('uploadProgress');
            var progressFill = document.getElementById('uploadProgressBar');
            var progressText = document.getElementById('uploadProgressText');
            if (progressBar) progressBar.style.display = 'block';
            var total = files.length;
            var loaded = 0;
            for (var i = 0; i < files.length; i++) {
                var reader = new FileReader();
                reader.onload = function(ev) {
                    galeriaActual.push(ev.target.result);
                    loaded++;
                    var percent = Math.round((loaded / total) * 100);
                    if (progressFill) progressFill.style.width = percent + '%';
                    if (progressText) progressText.textContent = percent + '%';
                    if (loaded === total) {
                        setTimeout(function() {
                            if (progressBar) progressBar.style.display = 'none';
                        }, 600);
                        renderGaleriaPreview();
                        updatePreview();
                    }
                };
                reader.readAsDataURL(files[i]);
            }
            this.value = '';
        });
    }
    // Inicializar doble vista
    var viewCards = document.getElementById('viewCards');
    var viewTable = document.getElementById('viewTable');
    var grid = document.getElementById('itemsGrid');
    var table = document.getElementById('itemsTable');
    if (viewCards && viewTable && grid && table) {
        viewCards.addEventListener('click', function() {
            grid.style.display = 'grid';
            table.style.display = 'none';
            viewCards.classList.add('active');
            viewTable.classList.remove('active');
            viewCards.style.borderColor = '#d4af37';
            viewCards.style.color = '#d4af37';
            viewCards.style.background = 'rgba(212,175,55,0.08)';
            viewTable.style.borderColor = 'rgba(255,255,255,0.06)';
            viewTable.style.color = '#5a554f';
            viewTable.style.background = 'rgba(255,255,255,0.02)';
        });
        viewTable.addEventListener('click', function() {
            grid.style.display = 'none';
            table.style.display = 'block';
            viewTable.classList.add('active');
            viewCards.classList.remove('active');
            viewTable.style.borderColor = '#d4af37';
            viewTable.style.color = '#d4af37';
            viewTable.style.background = 'rgba(212,175,55,0.08)';
            viewCards.style.borderColor = 'rgba(255,255,255,0.06)';
            viewCards.style.color = '#5a554f';
            viewCards.style.background = 'rgba(255,255,255,0.02)';
        });
    }
    // Inicializar filtros
    var searchInput = document.getElementById('searchInput');
    var filterSelect = document.getElementById('filterSelect');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var query = this.value.toLowerCase().trim();
            var filter = filterSelect ? filterSelect.value : 'all';
            document.querySelectorAll('.hotel-card').forEach(function(card) {
                var nombre = card.dataset.search || '';
                var category = card.dataset.category || 'all';
                var matchQuery = nombre.includes(query);
                var matchFilter = filter === 'all' || category === filter;
                card.style.display = (matchQuery && matchFilter) ? '' : 'none';
            });
            document.querySelectorAll('#itemsTable tr').forEach(function(row) {
                var nombre = row.dataset.search || '';
                var category = row.dataset.category || 'all';
                var matchQuery = nombre.includes(query);
                var matchFilter = filter === 'all' || category === filter;
                row.style.display = (matchQuery && matchFilter) ? '' : 'none';
            });
        });
    }
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            var event = new Event('input');
            searchInput.dispatchEvent(event);
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
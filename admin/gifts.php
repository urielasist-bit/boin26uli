<?php
// gifts.php - Gestión de regalos (Versión con precio mejorado)
$page_title = 'Regalos';
require_once 'includes/auth.php';
require_once '../db_config.php';
require_once 'includes/config/global.php';
require_once 'includes/helpers/helpers.php';
require_once 'includes/helpers/ui_helpers.php';
require_once 'includes/core/BaseService.php';
require_once 'includes/core/BaseController.php';
require_once 'includes/services/GiftService.php';

// ============================================================
// DEFINIR GIFT CONTROLLER
// ============================================================
class GiftController extends BaseController
{
    public function __construct($pdo)
    {
        $service = new GiftService($pdo);
        $config = cargarConfigSeccion('gifts');
        parent::__construct($service, $config, 'gifts');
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
        
        $precios = [];
        foreach ($data as $g) {
            if (!empty($g['precio'])) {
                preg_match('/\$([\d,]+)/', $g['precio'], $matches);
                if (isset($matches[1])) {
                    $precios[] = (int)str_replace(',', '', $matches[1]);
                }
            }
        }
        $min = !empty($precios) ? min($precios) : 0;
        $max = !empty($precios) ? max($precios) : 0;
        $avg = !empty($precios) ? round(array_sum($precios) / count($precios)) : 0;
        
        $categorias = ['experiencias' => 0, 'objetos' => 0, 'contribuciones' => 0];
        foreach ($data as $g) {
            $cat = $g['categoria'] ?? 'experiencias';
            if (isset($categorias[$cat])) {
                $categorias[$cat]++;
            }
        }
        
        $ultimo = !empty($data) ? $data[array_key_last($data)] : null;
        
        return [
            'total' => [
                'value' => $total,
                'sub' => $total > 0 ? 'Regalos disponibles' : 'Sin regalos aún'
            ],
            'precios' => [
                'value' => '$' . number_format($min, 0, '.', ',') . ' – $' . number_format($max, 0, '.', ','),
                'sub' => 'Promedio: $' . number_format($avg, 0, '.', ',')
            ],
            'categorias' => [
                'value' => array_sum($categorias),
                'sub' => $this->renderDistribucion($categorias)
            ],
            'ultimo' => [
                'value' => $ultimo ? htmlspecialchars($ultimo['titulo']) : '—',
                'sub' => $ultimo ? 'ID: ' . $ultimo['id'] : 'Aún no hay regalos'
            ]
        ];
    }
    
    private function renderDistribucion($cats)
    {
        $html = '';
        $labels = ['experiencias' => 'Experiencias', 'objetos' => 'Objetos', 'contribuciones' => 'Contribuciones'];
        foreach ($cats as $key => $count) {
            if ($count > 0) {
                $html .= "<span class='badge-item'><strong>{$count}</strong> {$labels[$key]}</span> ";
            }
        }
        return $html ?: '<span class="text-gray-500">Sin categorías</span>';
    }
}

// ============================================================
// CONEXIÓN Y CONFIGURACIÓN
// ============================================================
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión a la base de datos: ' . $e->getMessage());
}

$config = cargarConfigSeccion('gifts');
if (!$config) {
    die('Configuración de la sección no encontrada');
}

$controller = new GiftController($pdo);
$data = $controller->getAllData();
$stats = $controller->getEstadisticas();

include 'includes/header.php';
?>

<!-- ===== ESTADÍSTICAS ===== -->
<?php
$statsHtml = '';
foreach ($stats as $key => $stat) {
    $icon = match($key) {
        'total' => 'fa-gift',
        'precios' => 'fa-tag',
        'categorias' => 'fa-layer-group',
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
<?= renderToolbar(['filtros' => ['experiencias' => 'Experiencias', 'objetos' => 'Objetos', 'contribuciones' => 'Contribuciones']]) ?>

<!-- ===== BOTÓN NUEVO ===== -->
<div class="flex justify-end mb-4">
    <button onclick="openGiftModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nuevo regalo
    </button>
</div>

<!-- ===== LISTADO (TARJETAS) ===== -->
<div id="itemsGrid" class="gifts-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:1.5rem;">
    <?php foreach ($data as $gift): 
        $badgeClass = $BADGE_CLASSES[$gift['badge_class'] ?? 'popular'] ?? $BADGE_CLASSES['popular'];
    ?>
        <div class="gift-card-item" data-id="<?= $gift['id'] ?>" data-search="<?= strtolower($gift['titulo']) ?>" data-category="<?= $gift['categoria'] ?? 'experiencias' ?>" style="background:#1a1a1a; border-radius:16px; border:1px solid rgba(212,175,55,0.06); overflow:hidden; transition:all 0.4s cubic-bezier(0.22,1,0.36,1); box-shadow:0 4px 20px rgba(0,0,0,0.2);">
            <div class="card-visual" style="height:120px; display:flex; align-items:center; justify-content:center; position:relative; background:linear-gradient(135deg, <?= $GRADIENTES[$gift['gradiente_clave'] ?? 'card_1']['colors'][0] ?>, <?= $GRADIENTES[$gift['gradiente_clave'] ?? 'card_1']['colors'][1] ?>); overflow:hidden;">
                <?php if (!empty($gift['imagen'])): ?>
                    <img src="../<?= htmlspecialchars($gift['imagen']) ?>" alt="<?= htmlspecialchars($gift['titulo']) ?>" loading="lazy" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">
                <?php else: ?>
                    <span class="card-icon" style="font-size:3rem; color:rgba(255,255,255,0.08); z-index:1; position:relative;"><i class="fas <?= htmlspecialchars($gift['icon'] ?? 'fa-gift') ?>"></i></span>
                <?php endif; ?>
                <?php if ($gift['badge']): ?>
                    <span class="card-badge" style="position:absolute; top:0.8rem; right:0.8rem; padding:0.15rem 0.8rem; border-radius:50px; font-size:0.55rem; font-weight:500; text-transform:uppercase; background:<?= $badgeClass['bg'] ?>; color:<?= $badgeClass['color'] ?>; border:1px solid <?= $badgeClass['color'] ?>40; z-index:2;">
                        <?= htmlspecialchars($gift['badge']) ?>
                    </span>
                <?php endif; ?>
                <?php if ($gift['reserved_label']): ?>
                    <span class="card-reserved-badge" style="position:absolute; bottom:0.8rem; left:0.8rem; font-size:0.5rem; color:rgba(255,255,255,0.3); background:rgba(0,0,0,0.4); padding:0.1rem 0.6rem; border-radius:50px; backdrop-filter:blur(4px); z-index:2;">0 <?= htmlspecialchars($gift['reserved_label']) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body" style="padding:1rem 1.2rem 1.2rem; background:#1a1a1a;">
                <div class="card-title" style="font-size:1.1rem; font-weight:600; color:#f5f0eb; margin-bottom:0.1rem;">
                    <span style="color:#d4af37; margin-right:0.5rem; font-weight:400;">#<?= $gift['orden'] ?></span>
                    <?= htmlspecialchars($gift['titulo']) ?>
                </div>
                <div class="card-category" style="font-size:0.65rem; color:#8a8580; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.3rem;">
                    <?= $gift['categoria'] ?? 'Sin categoría' ?>
                </div>
                <div class="card-desc" style="font-size:0.7rem; color:#8a8580; margin-top:0.2rem; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;"><?= htmlspecialchars($gift['descripcion'] ?? '') ?></div>
                <div class="card-meta" style="display:flex; justify-content:space-between; align-items:center; margin-top:0.5rem;">
                    <span class="card-price" style="color:#d4af37; font-weight:500; font-size:0.85rem;"><?= htmlspecialchars($gift['precio'] ?? '—') ?></span>
                </div>
            </div>
            <div class="card-actions" style="display:flex; gap:0.3rem; justify-content:flex-end; padding:0.6rem 1.2rem 1rem; border-top:1px solid rgba(255,255,255,0.03);">
                <button class="btn-action" onclick="editGift(<?= $gift['id'] ?>)" style="padding:0.3rem 0.8rem; font-size:0.65rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#8a8580; cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.3rem;"><i class="fas fa-edit"></i> Editar</button>
                <button class="btn-action danger" onclick="deleteGift(<?= $gift['id'] ?>)" style="padding:0.3rem 0.8rem; font-size:0.65rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#8a8580; cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.3rem;"><i class="fas fa-trash"></i> Eliminar</button>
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
                    <th>Regalo</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $gift): ?>
                <tr data-id="<?= $gift['id'] ?>" data-search="<?= strtolower($gift['titulo']) ?>" data-category="<?= $gift['categoria'] ?? 'experiencias' ?>">
                    <td class="text-gray-500 text-sm"><?= $gift['id'] ?></td>
                    <td class="text-gray-500 text-sm"><?= $gift['orden'] ?></td>
                    <td>
                        <div class="flex items-center gap-3">
                            <?php if (!empty($gift['imagen'])): ?>
                                <img src="../<?= htmlspecialchars($gift['imagen']) ?>" alt="<?= htmlspecialchars($gift['titulo']) ?>" class="gift-thumb" loading="lazy" style="width:40px; height:40px; border-radius:8px; object-fit:cover; border:1px solid rgba(212,175,55,0.08);">
                            <?php else: ?>
                                <span class="text-xl text-[#d4af37]"><i class="fas <?= htmlspecialchars($gift['icon'] ?? 'fa-gift') ?>"></i></span>
                            <?php endif; ?>
                            <div>
                                <div class="gift-title"><?= htmlspecialchars($gift['titulo']) ?></div>
                                <div class="text-xs text-gray-500"><?= htmlspecialchars($gift['descripcion'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="text-xs text-gray-400"><?= $gift['categoria'] ?? '—' ?></span></td>
                    <td class="text-sm text-gray-300"><?= htmlspecialchars($gift['precio'] ?? '—') ?></td>
                    <td style="text-align:center;">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="editGift(<?= $gift['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                            <button onclick="deleteGift(<?= $gift['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL MANUAL (con precio mejorado) -->
<!-- ============================================================ -->
<div id="giftsModal" class="modal-overlay">
    <div class="modal-content" style="max-width:1200px; padding:0; overflow:hidden; border-radius:20px; max-height:92vh; display:flex; flex-direction:column; background:#1a1a1a;">
        
        <!-- HEADER -->
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-gift"></i> Nuevo regalo</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Preview en vivo</span>
                <button class="modal-close" onclick="closeModal('giftsModal')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        
        <!-- BODY -->
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_gift.php" id="giftsForm" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="id" id="giftsId" value="0">
                    
                    <!-- PESTAÑAS -->
                    <div class="admin-tabs" role="tablist">
                        <button type="button" class="tab-btn active" data-tab="1" onclick="switchTab(1)"><i class="fas fa-info-circle"></i> <span>Información</span></button>
                        <button type="button" class="tab-btn" data-tab="2" onclick="switchTab(2)"><i class="fas fa-palette"></i> <span>Apariencia</span></button>
                        <button type="button" class="tab-btn" data-tab="3" onclick="switchTab(3)"><i class="fas fa-tags"></i> <span>Servicios</span></button>
                        <button type="button" class="tab-btn" data-tab="4" onclick="switchTab(4)"><i class="fas fa-map-pin"></i> <span>Ubicación</span></button>
                    </div>
                    
                    <!-- TAB 1: INFORMACIÓN -->
                    <div class="tab-pane active" id="tab1">
                        <div class="form-group">
                            <label for="titulo">Título <span class="required">*</span></label>
                            <input type="text" id="titulo" name="titulo" class="form-control" required placeholder="Ej: Luna de miel" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label for="categoria">Categoría <span class="required">*</span></label>
                            <select id="categoria" name="categoria" class="form-control" required onchange="updatePreview()">
                                <option value="experiencias">Experiencias</option>
                                <option value="objetos">Objetos</option>
                                <option value="contribuciones">Contribuciones</option>
                            </select>
                        </div>
                        
                        <!-- PRECIO MEJORADO (igual que hoteles) -->
                        <div class="form-group">
                            <label for="precio_num">Precio
                                <span class="tooltip-trigger">
                                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                                    <span class="tooltip-bubble">Escribe solo el número. Se formateará automáticamente con comas.</span>
                                </span>
                            </label>
                            <div style="display:flex; align-items:center; gap:0.8rem; flex-wrap:wrap;">
                                <input type="number" id="precio_num" min="0" step="1" class="form-control" style="width:140px;" placeholder="Ej: 1000" oninput="formatPrice()">
                                <span style="font-size:0.75rem; color:#8a8580;" id="precio_format_preview">→ $1,000</span>
                            </div>
                            <input type="hidden" id="precio" name="precio" value="">
                        </div>
                        
                        <div class="form-group">
                            <label for="descripcion">Descripción corta</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="2" placeholder="Breve descripción del regalo" oninput="updatePreview()"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="descripcion_larga">Descripción larga</label>
                            <textarea id="descripcion_larga" name="descripcion_larga" class="form-control" rows="3" placeholder="Descripción detallada para el modal" oninput="updatePreview()"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="reserved_label">Etiqueta de reservados</label>
                            <input type="text" id="reserved_label" name="reserved_label" class="form-control" value="reservados" oninput="updatePreview()">
                        </div>
                    </div>
                    
                    <!-- TAB 2: APARIENCIA -->
                    <div class="tab-pane" id="tab2">
                        <div class="form-group">
                            <label for="badge">Badge (etiqueta)</label>
                            <input type="text" id="badge" name="badge" class="form-control" placeholder="Ej: Popular" oninput="updatePreview()">
                        </div>
                        <div class="form-group">
                            <label>Clase del Badge</label>
                            <div class="badge-pills" id="badgeClassSelector">
                                <?php foreach ($BADGE_CLASSES as $value => $info): ?>
                                    <span class="pill <?= $value === 'popular' ? 'active' : '' ?>" data-value="<?= $value ?>" style="background:<?= $info['bg'] ?>; color:<?= $info['color'] ?>;" onclick="selectBadgeClass('<?= $value ?>')"><?= $info['label'] ?></span>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="badge_class" name="badge_class" value="popular">
                        </div>
                        <div class="form-group">
                            <label>Icono</label>
                            <div class="icon-grid" id="iconSelector">
                                <?php foreach ($ICONOS as $clase => $info): ?>
                                    <div class="icon-option <?= $clase === 'fa-gift' ? 'active' : '' ?>" data-value="<?= $clase ?>" onclick="selectIcon('<?= $clase ?>')">
                                        <span class="icon-preview"><?= $info['icon'] ?></span>
                                        <span class="icon-label"><?= $info['label'] ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="icon" name="icon" value="fa-gift">
                        </div>
                        <div class="form-group">
                            <label>Gradiente de fondo</label>
                            <div class="gradient-grid" id="gradientSelector">
                                <?php foreach ($GRADIENTES as $clave => $info): ?>
                                    <div class="gradient-option <?= $clave === 'card_1' ? 'active' : '' ?>" data-value="<?= $clave ?>" onclick="selectGradient('<?= $clave ?>')">
                                        <span class="gradient-preview" style="background:linear-gradient(135deg, <?= $info['colors'][0] ?>, <?= $info['colors'][1] ?>);"></span>
                                        <span class="gradient-label"><?= $info['label'] ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="gradiente_clave" name="gradiente_clave" value="card_1">
                        </div>
                        <div class="form-group">
                            <label for="imagen">Imagen del regalo</label>
                            <input type="file" id="imagen" name="imagen" accept="image/*" class="form-control" style="padding:0.5rem;" onchange="previewImage(this)">
                            <div id="imagenPreview" style="margin-top:0.5rem; display:none;">
                                <img id="imagenPreviewImg" src="" alt="Vista previa" style="max-width:100%; max-height:100px; border-radius:8px; border:1px solid rgba(212,175,55,0.1);">
                                <button type="button" onclick="eliminarImagen()" class="btn btn-sm btn-ghost" style="font-size:0.6rem; padding:0.2rem 0.6rem; margin-top:0.3rem;">Eliminar imagen</button>
                            </div>
                            <input type="hidden" id="imagen_actual" name="imagen_actual" value="">
                        </div>
                    </div>
                    
                    <!-- TAB 3: SERVICIOS -->
                    <div class="tab-pane" id="tab3">
                        <div class="form-group">
                            <label for="serviciosInput">Servicios adicionales</label>
                            <div class="tag-input-container" id="tagContainer">
                                <div id="tagList" style="display:flex; flex-wrap:wrap; gap:0.3rem;"></div>
                                <input type="text" id="serviciosInput" class="tag-input-field" placeholder="Escribe y presiona Enter..." autocomplete="off">
                            </div>
                            <input type="hidden" id="servicios" name="servicios" value="">
                            <p class="text-xs text-gray-500 mt-1">Ej: Envío gratis, Envoltorio de lujo, Tarjeta personalizada</p>
                        </div>
                    </div>
                    
                    <!-- TAB 4: UBICACIÓN -->
                    <div class="tab-pane" id="tab4">
                        <div class="form-group">
                            <label for="direccion">Dirección</label>
                            <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Dirección completa del regalo (si aplica)">
                        </div>
                        <div class="form-group">
                            <label for="coordenadas">Coordenadas (lat, lng)</label>
                            <input type="text" id="coordenadas" name="coordenadas" class="form-control" placeholder="Ej: 40.7128, -74.0060">
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono de contacto</label>
                            <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Ej: +34 600 000 000">
                        </div>
                        <div class="form-group">
                            <label for="email">Email de contacto</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="ejemplo@correo.com">
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- PREVIEW -->
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-card" id="livePreviewCard">
                        <div id="previewContent">Cargando preview...</div>
                    </div>
                    <p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">
                        <i class="fas fa-eye" style="color:#d4af37;"></i> Vista previa en tiempo real
                    </p>
                </div>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="modal-footer-premium">
            <button type="button" onclick="closeModal('giftsModal')" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitFormAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;"><i class="fas fa-save"></i> Guardar y continuar</button>
            <button type="button" onclick="submitForm()" class="btn btn-gold" id="saveBtn"><i class="fas fa-check"></i> Guardar cambios</button>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- JAVASCRIPT ESPECÍFICO -->
<!-- ============================================================ -->
<script>
// ============================================================
// CONFIGURACIÓN
// ============================================================
var seccion = 'gifts';
var tags = [];

// ============================================================
// FUNCIÓN DE FORMATO DE PRECIO (igual que hoteles)
// ============================================================
function formatPrice() {
    var numInput = document.getElementById('precio_num');
    if (!numInput) return;
    var num = numInput.value;
    var hidden = document.getElementById('precio');
    var preview = document.getElementById('precio_format_preview');
    
    if (num && parseFloat(num) > 0) {
        var numFloat = parseFloat(num);
        var formattedNumber = numFloat.toLocaleString('en-US');
        var formatted = '$' + formattedNumber;
        if (hidden) hidden.value = formatted;
        if (preview) preview.textContent = '→ ' + formatted;
    } else {
        if (hidden) hidden.value = '';
        if (preview) preview.textContent = '→ (ej: 1000)';
    }
    updatePreview();
}

// ============================================================
// FUNCIONES DE TAGS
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
// IMAGEN
// ============================================================
function previewImage(input) {
    var previewDiv = document.getElementById('imagenPreview');
    var previewImg = document.getElementById('imagenPreviewImg');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewDiv.style.display = 'block';
            document.getElementById('imagen_actual').value = '';
            updatePreview();
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function eliminarImagen() {
    document.getElementById('imagen').value = '';
    document.getElementById('imagenPreview').style.display = 'none';
    document.getElementById('imagen_actual').value = '';
    updatePreview();
}

// ============================================================
// PREVIEW
// ============================================================
function updatePreview() {
    var titulo = document.getElementById('titulo')?.value || 'Título del regalo';
    var categoria = document.getElementById('categoria')?.value || 'experiencias';
    var precio = document.getElementById('precio')?.value || '$100';
    var descripcion = document.getElementById('descripcion')?.value || 'Descripción del regalo';
    var badge = document.getElementById('badge')?.value || 'Popular';
    var reserved_label = document.getElementById('reserved_label')?.value || 'reservados';
    var icon = document.getElementById('icon')?.value || 'fa-gift';
    var gradiente = document.getElementById('gradiente_clave')?.value || 'card_1';
    var badgeClass = document.getElementById('badge_class')?.value || 'popular';
    var imagenUrl = document.getElementById('imagen_actual')?.value || '';
    
    var gradientes = <?= json_encode($GRADIENTES) ?>;
    var colors = gradientes[gradiente]?.colors || ['#1a2a3a', '#2a4a5a'];
    var badgeClasses = <?= json_encode($BADGE_CLASSES) ?>;
    var bc = badgeClasses[badgeClass] || badgeClasses['popular'];
    
    var previewCard = document.getElementById('livePreviewCard');
    if (!previewCard) return;
    
    var visualHTML = '';
    if (imagenUrl) {
        visualHTML = `<img src="../${imagenUrl}" alt="${titulo}" style="width:100%; height:100%; object-fit:cover; position:absolute; inset:0;">`;
    } else {
        visualHTML = `<div class="gift-icon" style="position:relative; z-index:1; font-size:3rem; color:rgba(255,255,255,0.1);"><i class="fas ${icon}"></i></div>`;
    }
    
    previewCard.innerHTML = `
        <div class="gift-card" style="width:100%; background:#1a1a1a; border-radius:20px; border:1px solid rgba(212,175,55,0.06); overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,0.3);">
            <div class="card-visual" style="position:relative; height:160px; display:flex; align-items:center; justify-content:center; overflow:hidden; background:linear-gradient(135deg, ${colors[0]}, ${colors[1]});">
                ${visualHTML}
                <div class="card-badge" style="position:absolute; top:1rem; right:1rem; font-size:0.5rem; font-weight:400; text-transform:uppercase; letter-spacing:0.1em; padding:0.2rem 0.8rem; border-radius:50px; box-shadow:0 4px 15px rgba(212,175,55,0.2); z-index:2; background:${bc.bg}; color:${bc.color}; border:1px solid ${bc.color}40;">${badge}</div>
                <div class="card-reserved-badge" style="position:absolute; bottom:1rem; left:1rem; font-size:0.5rem; color:rgba(255,255,255,0.3); background:rgba(0,0,0,0.4); padding:0.1rem 0.6rem; border-radius:50px; backdrop-filter:blur(4px); z-index:2;">0 ${reserved_label}</div>
            </div>
            <div class="card-body" style="padding:1.5rem 1.8rem 1.8rem 1.8rem; background:#1a1a1a;">
                <h3 style="font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:400; color:#f0ece6; margin-bottom:0.3rem; letter-spacing:0.02em;">${titulo}</h3>
                <p style="font-size:0.85rem; color:#b5ada6; line-height:1.5; margin-bottom:1rem;">${descripcion}</p>
                <div class="card-meta" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                    <span class="card-price" style="font-size:0.9rem; font-weight:400; color:#d4af37;">${precio}</span>
                </div>
                <button class="btn btn-sm" style="pointer-events:none; opacity:0.6; width:100%; justify-content:center; padding:0.5rem 1.8rem; font-size:0.6rem; border-color:rgba(212,175,55,0.15); color:#d4af37; border-radius:50px;">Ver detalles</button>
            </div>
        </div>
    `;
}

// ============================================================
// CRUD
// ============================================================
function openGiftModal(id) {
    var modal = document.getElementById('giftsModal');
    if (id) {
        editGift(id);
        return;
    }
    document.getElementById('giftsForm').reset();
    document.getElementById('giftsId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-gift"></i> Nuevo regalo';
    tags = [];
    renderTags();
    eliminarImagen();
    selectIcon('fa-gift');
    selectGradient('card_1');
    selectBadgeClass('popular');
    document.getElementById('precio_num').value = '';
    document.getElementById('precio').value = '';
    document.getElementById('precio_format_preview').textContent = '→ (ej: 1000)';
    document.querySelectorAll('.tab-pane').forEach(function(p) { p.classList.remove('active'); });
    document.getElementById('tab1').classList.add('active');
    document.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
    document.querySelector('.tab-btn[data-tab="1"]').classList.add('active');
    updatePreview();
    if (modal) modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}

function editGift(id) {
    fetch('actions/get_gift.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var g = data.data;
                document.getElementById('giftsId').value = g.id;
                document.getElementById('titulo').value = g.titulo || '';
                document.getElementById('categoria').value = g.categoria || 'experiencias';
                
                // Precio: extraer número sin formato
                var precioRaw = g.precio || '';
                var precioNum = '';
                if (precioRaw) {
                    var match = precioRaw.match(/\$([\d,]+)/);
                    if (match) {
                        precioNum = match[1].replace(/,/g, '');
                    }
                }
                document.getElementById('precio_num').value = precioNum;
                formatPrice(); // Actualiza el campo hidden y preview
                
                document.getElementById('descripcion').value = g.descripcion || '';
                document.getElementById('descripcion_larga').value = g.descripcion_larga || '';
                document.getElementById('badge').value = g.badge || '';
                document.getElementById('reserved_label').value = g.reserved_label || 'reservados';
                document.getElementById('direccion').value = g.direccion || '';
                document.getElementById('coordenadas').value = g.coordenadas || '';
                document.getElementById('telefono').value = g.telefono || '';
                document.getElementById('email').value = g.email || '';
                
                tags = [];
                if (g.servicios) {
                    try {
                        var parsed = JSON.parse(g.servicios);
                        if (Array.isArray(parsed)) tags = parsed;
                        else if (typeof parsed === 'string') tags = parsed.split(',').map(s => s.trim()).filter(s => s);
                    } catch(e) {
                        tags = g.servicios.split(',').map(s => s.trim()).filter(s => s);
                    }
                }
                document.getElementById('servicios').value = JSON.stringify(tags);
                renderTags();
                
                selectIcon(g.icon || 'fa-gift');
                selectGradient(g.gradiente_clave || 'card_1');
                selectBadgeClass(g.badge_class || 'popular');
                
                if (g.imagen) {
                    document.getElementById('imagen_actual').value = g.imagen;
                    var previewImg = document.getElementById('imagenPreviewImg');
                    if (previewImg) {
                        previewImg.src = '../' + g.imagen;
                        document.getElementById('imagenPreview').style.display = 'block';
                    }
                } else {
                    document.getElementById('imagen_actual').value = '';
                    document.getElementById('imagenPreview').style.display = 'none';
                }
                
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar: ' + g.titulo;
                switchTab(1);
                updatePreview();
                
                var modal = document.getElementById('giftsModal');
                if (modal) {
                    setTimeout(function() {
                        modal.classList.add('open');
                        document.body.style.overflow = 'hidden';
                    }, 50);
                }
            } else {
                showToast('❌ ' + (data.message || 'Error al cargar el regalo'), 'error');
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión', 'error');
        });
}

function deleteGift(id) {
    if (!confirm('¿Eliminar este regalo? Esta acción no se puede deshacer.')) return;
    fetch('actions/delete_gift.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.gift-card-item[data-id="' + id + '"]');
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
    document.getElementById('giftsForm').submit();
}

function submitFormAndStay() {
    // Asegurar que el precio esté formateado antes de enviar
    formatPrice();
    
    var formData = new FormData(document.getElementById('giftsForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitFormAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    if (stayBtn) stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    if (stayBtn) stayBtn.disabled = true;
    if (saveBtn) saveBtn.disabled = true;
    fetch(document.getElementById('giftsForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('giftsId').value = nuevoId;
            editGift(nuevoId);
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
    // Tags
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
    
    // Doble vista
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
    
    // Filtros
    var searchInput = document.getElementById('searchInput');
    var filterSelect = document.getElementById('filterSelect');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var query = this.value.toLowerCase().trim();
            var filter = filterSelect ? filterSelect.value : 'all';
            document.querySelectorAll('.gift-card-item').forEach(function(card) {
                var titulo = card.dataset.search || '';
                var category = card.dataset.category || 'all';
                var matchQuery = titulo.includes(query);
                var matchFilter = filter === 'all' || category === filter;
                card.style.display = (matchQuery && matchFilter) ? '' : 'none';
            });
            document.querySelectorAll('#itemsTable tr').forEach(function(row) {
                var titulo = row.dataset.search || '';
                var category = row.dataset.category || 'all';
                var matchQuery = titulo.includes(query);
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
    
    // Cerrar modal con overlay
    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    });
    
    // Inicializar formato de precio
    formatPrice();
});
</script>

<?php include 'includes/footer.php'; ?>
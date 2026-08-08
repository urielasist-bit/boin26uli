<?php
// faq.php - Gestión de Preguntas Frecuentes (CON SUBMIT AJAX)
$page_title = 'Preguntas Frecuentes';
require_once 'includes/auth.php';
require_once '../db_config.php';
require_once 'includes/config/global.php';
require_once 'includes/helpers/helpers.php';
require_once 'includes/helpers/ui_helpers.php';
require_once 'includes/core/BaseService.php';
require_once 'includes/core/BaseController.php';
require_once 'includes/services/FaqService.php';

// ============================================================
// DEFINIR FAQ CONTROLLER
// ============================================================
class FaqController extends BaseController
{
    public function __construct($pdo)
    {
        $service = new FaqService($pdo);
        $config = cargarConfigSeccion('faq');
        parent::__construct($service, $config, 'faq');
    }

    public function getAllData()
    {
        return $this->service->getAll('orden ASC');
    }

    public function getEstadisticas()
    {
        return $this->calcularEstadisticas();
    }

    protected function calcularEstadisticas()
    {
        $data = $this->service->getAll();
        $total = count($data);
        
        $categorias = [
            'llegada' => 0, 
            'clima' => 0, 
            'protocolo' => 0, 
            'familia' => 0, 
            'regalos' => 0, 
            'otros' => 0
        ];
        $con_tags = 0;
        
        foreach ($data as $item) {
            $cat = $item['categoria'] ?? 'otros';
            if (isset($categorias[$cat])) {
                $categorias[$cat]++;
            } else {
                $categorias['otros']++;
            }
            if (!empty($item['tags'])) {
                $con_tags++;
            }
        }
        
        $ultimo = !empty($data) ? $data[array_key_last($data)] : null;
        
        return [
            'total' => [
                'value' => $total,
                'sub' => $total > 0 ? 'Preguntas en la guía' : 'Sin preguntas aún'
            ],
            'categorias' => [
                'value' => count(array_filter($categorias)),
                'sub' => $this->renderDistribucion($categorias)
            ],
            'tags' => [
                'value' => $con_tags . '/' . $total,
                'sub' => $con_tags > 0 ? 'Con tags definidos' : 'Sin tags'
            ],
            'ultimo' => [
                'value' => $ultimo ? htmlspecialchars($ultimo['pregunta']) : '—',
                'sub' => $ultimo ? 'ID: ' . $ultimo['id'] : 'Aún no hay preguntas'
            ]
        ];
    }
    
    private function renderDistribucion($cats)
    {
        $html = '';
        $labels = [
            'llegada' => 'Llegada', 
            'clima' => 'Clima', 
            'protocolo' => 'Protocolo', 
            'familia' => 'Familia', 
            'regalos' => 'Regalos', 
            'otros' => 'Otros'
        ];
        $colors = [
            'llegada' => '#d4af37',
            'clima' => '#2980b9',
            'protocolo' => '#8e44ad',
            'familia' => '#27ae60',
            'regalos' => '#e74c3c',
            'otros' => '#7f8c8d'
        ];
        foreach ($cats as $key => $count) {
            if ($count > 0) {
                $html .= "<span class='badge-item' style='border-color:{$colors[$key]}40; color:{$colors[$key]};'><strong>{$count}</strong> {$labels[$key]}</span> ";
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

$config = cargarConfigSeccion('faq');
if (!$config) {
    die('Configuración de la sección no encontrada');
}

$controller = new FaqController($pdo);
$data = $controller->getAllData();
$stats = $controller->getEstadisticas();

include 'includes/header.php';
?>

<!-- ===== ESTADÍSTICAS ===== -->
<div class="stats-grid-premium">
    <?php
    $statItems = [
        'total' => ['icon' => 'fa-question-circle', 'label' => 'Total preguntas'],
        'categorias' => ['icon' => 'fa-layer-group', 'label' => 'Categorías'],
        'tags' => ['icon' => 'fa-tags', 'label' => 'Con tags'],
        'ultimo' => ['icon' => 'fa-clock', 'label' => 'Última pregunta']
    ];
    foreach ($statItems as $key => $info):
        $stat = $stats[$key] ?? ['value' => '—', 'sub' => ''];
    ?>
    <div class="stat-card-premium">
        <span class="stat-icon"><i class="fas <?= $info['icon'] ?>"></i></span>
        <div class="stat-number"><?= $stat['value'] ?></div>
        <div class="stat-label"><?= $info['label'] ?></div>
        <?php if (isset($stat['sub']) && $stat['sub']): ?>
            <div class="stat-sub"><?= $stat['sub'] ?></div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<!-- ===== TOOLBAR ===== -->
<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">
    <div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">
        <i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>
        <input type="text" id="searchInput" placeholder="Buscar pregunta..." oninput="filterItems()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">
    </div>
    <div class="filter-wrapper" style="display:flex; align-items:center; gap:0.5rem;">
        <i class="fas fa-filter text-gray-500 text-xs"></i>
        <select id="filterSelect" onchange="filterItems()" style="background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.45rem 0.8rem; color:#c8c2bc; font-size:0.75rem; cursor:pointer; font-family:inherit;">
            <option value="all">Todas las categorías</option>
            <option value="llegada">Llegada</option>
            <option value="clima">Clima</option>
            <option value="protocolo">Protocolo</option>
            <option value="familia">Familia</option>
            <option value="regalos">Regalos</option>
            <option value="otros">Otros</option>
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
    <span style="font-size:0.7rem; color:#5a554f;" id="resultCount"><?= count($data) ?> preguntas</span>
</div>

<!-- ===== BOTÓN NUEVO ===== -->
<div class="flex justify-end mb-4">
    <button onclick="openFaqModal()" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nueva pregunta
    </button>
</div>

<!-- ===== LISTADO (TARJETAS) ===== -->
<div id="itemsGrid" class="faqs-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(340px, 1fr)); gap:1.5rem;">
    <?php foreach ($data as $item): 
        $categoriaLabels = [
            'llegada' => ['label' => 'Llegada', 'color' => '#d4af37', 'bg' => 'rgba(212,175,55,0.15)'],
            'clima' => ['label' => 'Clima', 'color' => '#2980b9', 'bg' => 'rgba(41,128,185,0.15)'],
            'protocolo' => ['label' => 'Protocolo', 'color' => '#8e44ad', 'bg' => 'rgba(142,68,173,0.15)'],
            'familia' => ['label' => 'Familia', 'color' => '#27ae60', 'bg' => 'rgba(39,174,96,0.15)'],
            'regalos' => ['label' => 'Regalos', 'color' => '#e74c3c', 'bg' => 'rgba(231,76,60,0.15)'],
            'otros' => ['label' => 'Otros', 'color' => '#7f8c8d', 'bg' => 'rgba(127,140,141,0.15)']
        ];
        $catInfo = $categoriaLabels[$item['categoria'] ?? 'otros'] ?? $categoriaLabels['otros'];
        $tags = !empty($item['tags']) ? explode(' ', $item['tags']) : [];
    ?>
        <div class="faq-card" data-id="<?= $item['id'] ?>" data-search="<?= strtolower($item['pregunta']) ?>" data-category="<?= $item['categoria'] ?? 'otros' ?>" style="background:#1a1a1a; border-radius:16px; border:1px solid rgba(212,175,55,0.06); overflow:hidden; transition:all 0.4s cubic-bezier(0.22,1,0.36,1); box-shadow:0 4px 20px rgba(0,0,0,0.2);">
            <div class="card-header" style="padding:0.8rem 1.2rem; border-bottom:1px solid rgba(255,255,255,0.03); display:flex; justify-content:space-between; align-items:center; background:rgba(212,175,55,0.02);">
                <span class="card-category" style="font-size:0.55rem; padding:0.15rem 0.8rem; border-radius:50px; border:1px solid <?= $catInfo['color'] ?>40; color:<?= $catInfo['color'] ?>; background:<?= $catInfo['bg'] ?>; font-weight:400; text-transform:uppercase; letter-spacing:0.05em;">
                    <?= $catInfo['label'] ?>
                </span>
                <span class="card-order" style="font-size:0.6rem; color:#5a554f; font-weight:300;">#<?= $item['orden'] ?></span>
            </div>
            <div class="card-body" style="padding:1rem 1.2rem 1.2rem;">
                <div class="card-question" style="font-family:'Playfair Display',serif; font-size:1.05rem; font-weight:500; color:#f5f0eb; margin-bottom:0.3rem; line-height:1.3; letter-spacing:0.01em;">
                    <?= htmlspecialchars($item['pregunta']) ?>
                </div>
                <div class="card-answer" style="font-size:0.8rem; color:#8a8580; line-height:1.6; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; font-weight:300;">
                    <?= strip_tags($item['respuesta']) ?>
                </div>
                <?php if (!empty($tags)): ?>
                    <div class="card-tags" style="display:flex; flex-wrap:wrap; gap:0.3rem; margin-top:0.6rem;">
                        <?php foreach ($tags as $tag): ?>
                            <span style="font-size:0.5rem; padding:0.1rem 0.6rem; border-radius:4px; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.04); color:#5a554f; font-weight:300;">#<?= htmlspecialchars($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-actions" style="display:flex; gap:0.3rem; justify-content:flex-end; padding:0.6rem 1.2rem 1rem; border-top:1px solid rgba(255,255,255,0.03); opacity:0.6; transition:opacity 0.3s ease;">
                <button class="btn-action" onclick="editFaq(<?= $item['id'] ?>)" style="padding:0.3rem 0.8rem; font-size:0.65rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#8a8580; cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.3rem; font-family:'Inter',sans-serif;">
                    <i class="fas fa-edit"></i> Editar
                </button>
                <button class="btn-action danger" onclick="deleteFaq(<?= $item['id'] ?>)" style="padding:0.3rem 0.8rem; font-size:0.65rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#8a8580; cursor:pointer; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.3rem; font-family:'Inter',sans-serif;">
                    <i class="fas fa-trash"></i> Eliminar
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<style>
.faq-card:hover .card-actions {
    opacity: 1 !important;
}
.faq-card .btn-action:hover {
    border-color: rgba(212,175,55,0.2);
    color: #d4af37;
    background: rgba(212,175,55,0.04);
}
.faq-card .btn-action.danger:hover {
    border-color: rgba(231,76,60,0.2);
    color: #e74c3c;
    background: rgba(231,76,60,0.04);
}
</style>

<!-- ===== LISTADO (TABLA) ===== -->
<div id="itemsTable" style="display:none;" class="table-wrap mt-4">
    <div class="overflow-x-auto">
        <table class="table-premium">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Orden</th>
                    <th>Pregunta</th>
                    <th>Categoría</th>
                    <th>Tags</th>
                    <th style="text-align:center; width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $item): 
                    $categoriaLabels = [
                        'llegada' => 'Llegada', 'clima' => 'Clima', 'protocolo' => 'Protocolo',
                        'familia' => 'Familia', 'regalos' => 'Regalos', 'otros' => 'Otros'
                    ];
                    $catColors = [
                        'llegada' => '#d4af37', 'clima' => '#2980b9', 'protocolo' => '#8e44ad',
                        'familia' => '#27ae60', 'regalos' => '#e74c3c', 'otros' => '#7f8c8d'
                    ];
                    $cat = $item['categoria'] ?? 'otros';
                    $color = $catColors[$cat] ?? '#7f8c8d';
                ?>
                <tr data-id="<?= $item['id'] ?>" data-search="<?= strtolower($item['pregunta']) ?>" data-category="<?= $cat ?>">
                    <td class="text-gray-500 text-sm"><?= $item['id'] ?></td>
                    <td class="text-gray-500 text-sm"><?= $item['orden'] ?></td>
                    <td>
                        <div>
                            <div class="faq-question-text" style="font-weight:500; color:#f5f0eb; font-family:'Playfair Display',serif;"><?= htmlspecialchars($item['pregunta']) ?></div>
                            <div class="text-xs text-gray-500 truncate max-w-xs" style="font-weight:300;"><?= strip_tags($item['respuesta']) ?></div>
                        </div>
                    </td>
                    <td>
                        <span class="text-xs text-gray-400" style="background:<?= $color ?>15; padding:0.1rem 0.6rem; border-radius:50px; border:1px solid <?= $color ?>40; color:<?= $color ?>;">
                            <?= $categoriaLabels[$cat] ?? 'Otros' ?>
                        </span>
                    </td>
                    <td class="text-sm text-gray-400" style="font-weight:300;"><?= htmlspecialchars($item['tags'] ?? '') ?: '—' ?></td>
                    <td style="text-align:center;">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="editFaq(<?= $item['id'] ?>)" class="text-gray-400 hover:text-[#d4af37] transition p-1.5 rounded hover:bg-[rgba(212,175,55,0.08)]" title="Editar"><i class="fas fa-edit text-sm"></i></button>
                            <button onclick="deleteFaq(<?= $item['id'] ?>)" class="text-gray-400 hover:text-red-400 transition p-1.5 rounded hover:bg-[rgba(231,76,60,0.08)]" title="Eliminar"><i class="fas fa-trash text-sm"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL - CON QUILL REUTILIZABLE Y SUBMIT AJAX -->
<!-- ============================================================ -->
<div id="faqModal" class="modal-overlay">
    <div class="modal-content" style="max-width:900px; padding:0; overflow:hidden; border-radius:20px; max-height:92vh; display:flex; flex-direction:column; background:#1a1a1a;">
        
        <!-- HEADER -->
        <div class="modal-header-premium">
            <h3 id="modalTitle"><i class="fas fa-question-circle"></i> Nueva pregunta</h3>
            <div class="header-actions">
                <span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Preview en vivo</span>
                <button type="button" class="modal-close" onclick="cerrarModal()" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>
            </div>
        </div>
        
        <!-- BODY -->
        <div class="modal-body-flex">
            <div class="modal-form-col">
                <form method="POST" action="actions/save_faq.php" id="faqForm" novalidate>
                    <input type="hidden" name="id" id="faqId" value="0">
                    
                    <!-- PESTAÑAS -->
                    <div class="admin-tabs" role="tablist">
                        <button type="button" class="tab-btn active" data-tab="1" onclick="switchTab(1)"><i class="fas fa-pencil-alt"></i> <span>Información</span></button>
                        <button type="button" class="tab-btn" data-tab="2" onclick="switchTab(2)"><i class="fas fa-tag"></i> <span>Categoría &amp; Tags</span></button>
                    </div>
                    
                    <!-- TAB 1: INFORMACIÓN -->
                    <div class="tab-pane active" id="tab1">
                        <div class="form-group">
                            <label for="pregunta">Pregunta <span class="required">*</span></label>
                            <input type="text" id="pregunta" name="pregunta" class="form-control" required placeholder="Ej: ¿Cómo llego al evento?" oninput="updatePreview(); validateField(this);">
                        </div>
                        <div class="form-group">
                            <label for="respuesta">Respuesta <span class="required">*</span></label>
                            <div id="quillContainer" style="min-height:150px;"></div>
                            <input type="hidden" id="respuesta" name="respuesta" value="">
                        </div>
                    </div>
                    
                    <!-- TAB 2: CATEGORÍA Y TAGS -->
                    <div class="tab-pane" id="tab2">
                        <div class="form-group">
                            <label>Categoría</label>
                            <div class="category-pills" id="categorySelector" style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.3rem;">
                                <?php 
                                $categorias = [
                                    'llegada' => ['label' => 'Llegada', 'color' => '#d4af37', 'bg' => 'rgba(212,175,55,0.15)'],
                                    'clima' => ['label' => 'Clima', 'color' => '#2980b9', 'bg' => 'rgba(41,128,185,0.15)'],
                                    'protocolo' => ['label' => 'Protocolo', 'color' => '#8e44ad', 'bg' => 'rgba(142,68,173,0.15)'],
                                    'familia' => ['label' => 'Familia', 'color' => '#27ae60', 'bg' => 'rgba(39,174,96,0.15)'],
                                    'regalos' => ['label' => 'Regalos', 'color' => '#e74c3c', 'bg' => 'rgba(231,76,60,0.15)'],
                                    'otros' => ['label' => 'Otros', 'color' => '#7f8c8d', 'bg' => 'rgba(127,140,141,0.15)']
                                ];
                                foreach ($categorias as $value => $info): 
                                ?>
                                    <span class="pill <?= $value === 'llegada' ? 'active' : '' ?>" 
                                          data-value="<?= $value ?>" 
                                          style="background:<?= $info['bg'] ?>; color:<?= $info['color'] ?>; border-color:<?= $info['color'] ?>40; padding:0.4rem 1.2rem; border-radius:50px; font-size:0.75rem; font-weight:500; cursor:pointer; transition:all 0.3s cubic-bezier(0.22,1,0.36,1); border:2px solid transparent; user-select:none; opacity:0.7;"
                                          onclick="selectCategory('<?= $value ?>')">
                                        <?= $info['label'] ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="categoria" name="categoria" value="llegada">
                            <style>
                            .category-pills .pill:hover {
                                transform: translateY(-2px);
                                opacity: 1;
                            }
                            .category-pills .pill.active {
                                border-color: #d4af37 !important;
                                box-shadow: 0 0 20px rgba(212,175,55,0.2);
                                opacity: 1;
                                transform: scale(1.02);
                            }
                            </style>
                        </div>
                        <div class="form-group">
                            <label>Tags (palabras clave)</label>
                            <div class="tag-input-container" id="tagContainer" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.3rem; padding:0.4rem; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; min-height:44px; transition:border-color 0.3s;">
                                <div id="tagList" style="display:flex; flex-wrap:wrap; gap:0.3rem;"></div>
                                <input type="text" id="tagsInput" class="tag-input-field" placeholder="Escribe y presiona Enter..." autocomplete="off" style="flex:1; min-width:80px; background:transparent; border:none; color:#f0ece6; font-size:0.9rem; padding:0.2rem 0.3rem; outline:none; font-family:inherit;">
                            </div>
                            <input type="hidden" id="tags" name="tags" value="">
                            <p class="text-xs text-gray-500 mt-1">Ej: "llegada" "transporte" para facilitar búsquedas.</p>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- PREVIEW -->
            <div class="modal-preview-col">
                <div class="preview-wrapper">
                    <div class="preview-card" id="livePreviewCard" style="background:rgba(255,255,255,0.02); border-radius:16px; border:1px solid rgba(212,175,55,0.06); padding:1.2rem 1.5rem; transition:all 0.3s ease;">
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
            <button type="button" onclick="cerrarModal()" class="btn btn-ghost">Cancelar</button>
            <button type="button" onclick="submitFormAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;"><i class="fas fa-save"></i> Guardar y continuar</button>
            <button type="button" onclick="submitForm()" class="btn btn-gold" id="saveBtn"><i class="fas fa-check"></i> Guardar cambios</button>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- JAVASCRIPT - CON SUBMIT AJAX PARA "GUARDAR CAMBIOS" -->
<!-- ============================================================ -->
<script>
// ============================================================
// CONFIGURACIÓN
// ============================================================
var seccion = 'faq';
var tagItems = [];
var quill = null;

// ============================================================
// FUNCIÓN PARA INICIALIZAR QUILL (UNA SOLA VEZ)
// ============================================================
function initQuill() {
    if (quill) return quill;
    
    var container = document.getElementById('quillContainer');
    if (!container) return null;
    
    quill = new Quill('#quillContainer', {
        theme: 'snow',
        placeholder: 'Escribe la respuesta...',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'blockquote'],
                ['clean']
            ]
        }
    });
    
    quill.on('text-change', function() {
        var hidden = document.getElementById('respuesta');
        if (hidden) {
            hidden.value = quill.root.innerHTML;
        }
        updatePreview();
    });
    
    return quill;
}

// ============================================================
// FUNCIÓN PARA CERRAR MODAL
// ============================================================
function cerrarModal() {
    var modal = document.getElementById('faqModal');
    if (modal) {
        modal.classList.remove('open');
    }
    document.body.style.overflow = '';
}

// ============================================================
// FUNCIÓN PARA LIMPIAR EL CONTENIDO DEL QUILL AL ABRIR
// ============================================================
function resetQuill() {
    if (quill) {
        quill.root.innerHTML = '';
        document.getElementById('respuesta').value = '';
    }
    tagItems = [];
    renderTags();
    document.getElementById('tagsInput').value = '';
    selectCategory('llegada');
    document.getElementById('pregunta').value = '';
    document.querySelectorAll('.form-control').forEach(function(el) {
        el.classList.remove('is-valid', 'is-invalid');
    });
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
// PREVIEW
// ============================================================
function updatePreview() {
    var pregunta = document.getElementById('pregunta')?.value || 'Pregunta de ejemplo';
    var respuesta = document.getElementById('respuesta')?.value || 'Respuesta aparecerá aquí...';
    var categoria = document.getElementById('categoria')?.value || 'llegada';
    var tags = document.getElementById('tags')?.value || '';
    
    var categoriaLabels = <?= json_encode([
        'llegada' => ['label' => 'Llegada', 'color' => '#d4af37'],
        'clima' => ['label' => 'Clima', 'color' => '#2980b9'],
        'protocolo' => ['label' => 'Protocolo', 'color' => '#8e44ad'],
        'familia' => ['label' => 'Familia', 'color' => '#27ae60'],
        'regalos' => ['label' => 'Regalos', 'color' => '#e74c3c'],
        'otros' => ['label' => 'Otros', 'color' => '#7f8c8d']
    ]) ?>;
    var catInfo = categoriaLabels[categoria] || categoriaLabels['llegada'];
    
    var previewCard = document.getElementById('livePreviewCard');
    if (!previewCard) return;
    
    var tagsHtml = '';
    if (tags) {
        var tagList = tags.split(' ');
        tagList.forEach(function(t) {
            if (t.trim()) {
                tagsHtml += '<span style="font-size:0.55rem; padding:0.1rem 0.6rem; border-radius:4px; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.04); color:#5a554f; margin:0 0.2rem;">#' + t.trim() + '</span> ';
            }
        });
    }
    
    previewCard.innerHTML = `
        <div class="faq-preview-item" style="background:#1a1a1a; border-radius:16px; border:1px solid rgba(212,175,55,0.06); overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,0.3);">
            <div style="padding:0.8rem 1.2rem; border-bottom:1px solid rgba(255,255,255,0.03); display:flex; justify-content:space-between; align-items:center; background:rgba(212,175,55,0.02);">
                <span style="font-size:0.55rem; padding:0.15rem 0.8rem; border-radius:50px; border:1px solid ${catInfo.color}40; color:${catInfo.color}; background:${catInfo.color}15; font-weight:400; text-transform:uppercase; letter-spacing:0.05em;">
                    ${catInfo.label}
                </span>
                <span style="font-size:0.6rem; color:#5a554f; font-weight:300;">#Nuevo</span>
            </div>
            <div style="padding:1rem 1.2rem 1.2rem;">
                <div style="font-family:'Playfair Display',serif; font-size:1.05rem; font-weight:500; color:#f5f0eb; margin-bottom:0.5rem; line-height:1.3; letter-spacing:0.01em;">
                    ${pregunta}
                </div>
                <div style="font-size:0.85rem; color:#c8c2bc; line-height:1.7; font-weight:300;">
                    ${respuesta}
                </div>
                ${tagsHtml ? '<div style="display:flex; flex-wrap:wrap; gap:0.3rem; margin-top:0.6rem;">' + tagsHtml + '</div>' : ''}
            </div>
        </div>
    `;
}

// ============================================================
// SELECTOR DE CATEGORÍA
// ============================================================
function selectCategory(value) {
    document.getElementById('categoria').value = value;
    document.querySelectorAll('#categorySelector .pill').forEach(function(el) {
        el.classList.remove('active');
    });
    var active = document.querySelector('#categorySelector .pill[data-value="' + value + '"]');
    if (active) active.classList.add('active');
    updatePreview();
}

// ============================================================
// TAGS VISUALES
// ============================================================
function renderTags() {
    var container = document.getElementById('tagList');
    if (!container) return;
    container.innerHTML = '';
    tagItems.forEach(function(tag, index) {
        var span = document.createElement('span');
        span.className = 'tag-item';
        span.style.cssText = 'display:inline-flex; align-items:center; gap:0.3rem; background:rgba(212,175,55,0.12); border:1px solid rgba(212,175,55,0.15); border-radius:50px; padding:0.15rem 0.6rem; font-size:0.75rem; color:#d4af37; cursor:default;';
        span.innerHTML = tag + ' <button type="button" class="tag-remove" data-index="' + index + '" style="cursor:pointer; font-size:0.65rem; color:#8a8580; background:none; border:none; padding:0 2px; transition:color 0.2s;">&times;</button>';
        container.appendChild(span);
    });
    var hidden = document.getElementById('tags');
    if (hidden) {
        hidden.value = tagItems.join(' ');
    }
    updatePreview();
}

// ============================================================
// CRUD
// ============================================================
function openFaqModal(id) {
    var modal = document.getElementById('faqModal');
    if (id) {
        editFaq(id);
        return;
    }
    
    initQuill();
    resetQuill();
    
    document.getElementById('faqId').value = '0';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-question-circle"></i> Nueva pregunta';
    switchTab(1);
    updatePreview();
    if (modal) modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function editFaq(id) {
    fetch('actions/get_faq.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                var f = data.data;
                
                initQuill();
                resetQuill();
                
                document.getElementById('faqId').value = f.id;
                document.getElementById('pregunta').value = f.pregunta || '';
                if (quill) {
                    quill.root.innerHTML = f.respuesta || '';
                }
                document.getElementById('respuesta').value = f.respuesta || '';
                
                tagItems = [];
                if (f.tags) {
                    tagItems = f.tags.split(' ').filter(function(t) { return t.trim() !== ''; });
                }
                renderTags();
                selectCategory(f.categoria || 'llegada');
                
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar pregunta';
                switchTab(1);
                updatePreview();
                
                var modal = document.getElementById('faqModal');
                if (modal) {
                    setTimeout(function() {
                        modal.classList.add('open');
                        document.body.style.overflow = 'hidden';
                    }, 50);
                }
            } else {
                showToast('❌ ' + (data.message || 'Error al cargar la pregunta'), 'error');
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            showToast('❌ Error de conexión: ' + error.message, 'error');
        });
}

function deleteFaq(id) {
    if (!confirm('¿Eliminar esta pregunta?')) return;
    fetch('actions/delete_faq.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            var card = document.querySelector('.faq-card[data-id="' + id + '"]');
            if (card) { 
                card.style.transition = 'all 0.3s';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(function() { card.remove(); }, 300);
            }
            var row = document.getElementById('row-' + id);
            if (row) row.remove();
            filterItems();
        } else {
            showToast(data.message || 'Error al eliminar', 'error');
        }
    })
    .catch(function() { showToast('Error de conexión', 'error'); });
}

// ============================================================
// FUNCIÓN SUBMIT PARA "GUARDAR CAMBIOS" (VERSIÓN AJAX)
// ============================================================
function submitForm() {
    if (quill) {
        document.getElementById('respuesta').value = quill.root.innerHTML;
    }
    renderTags();
    
    var pregunta = document.getElementById('pregunta').value.trim();
    var respuesta = document.getElementById('respuesta').value.trim();
    if (!pregunta || !respuesta) {
        if (!pregunta) {
            document.getElementById('pregunta').focus();
            document.getElementById('pregunta').classList.add('is-invalid');
        }
        showToast('La pregunta y la respuesta son obligatorias', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('faqForm'));
    var saveBtn = document.getElementById('saveBtn');
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    saveBtn.disabled = true;
    
    fetch(document.getElementById('faqForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            cerrarModal();
            // Recargar la página para mostrar los cambios en el listado
            setTimeout(function() { location.reload(); }, 500);
        } else {
            showToast('❌ ' + (data.message || 'Error al guardar'), 'error');
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        showToast('❌ Error de conexión', 'error');
    })
    .finally(function() {
        saveBtn.innerHTML = '<i class="fas fa-check"></i> Guardar cambios';
        saveBtn.disabled = false;
    });
}

// ============================================================
// FUNCIÓN SUBMIT PARA "GUARDAR Y CONTINUAR" (AJAX)
// ============================================================
function submitFormAndStay() {
    if (quill) {
        document.getElementById('respuesta').value = quill.root.innerHTML;
    }
    renderTags();
    
    var pregunta = document.getElementById('pregunta').value.trim();
    var respuesta = document.getElementById('respuesta').value.trim();
    if (!pregunta || !respuesta) {
        if (!pregunta) {
            document.getElementById('pregunta').focus();
            document.getElementById('pregunta').classList.add('is-invalid');
        }
        showToast('La pregunta y la respuesta son obligatorias', 'error');
        return;
    }
    
    var formData = new FormData(document.getElementById('faqForm'));
    var stayBtn = document.querySelector('.btn-ghost[onclick*="submitFormAndStay"]');
    var saveBtn = document.getElementById('saveBtn');
    if (stayBtn) stayBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
    if (stayBtn) stayBtn.disabled = true;
    if (saveBtn) saveBtn.disabled = true;
    fetch(document.getElementById('faqForm').action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ ' + data.message, 'success');
            var nuevoId = data.id;
            document.getElementById('faqId').value = nuevoId;
            editFaq(nuevoId);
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
// FILTROS Y VISTAS
// ============================================================
function filterItems() {
    var query = document.getElementById('searchInput')?.value?.toLowerCase().trim() || '';
    var filter = document.getElementById('filterSelect')?.value || 'all';
    var totalVisibles = 0;
    
    document.querySelectorAll('.faq-card').forEach(function(card) {
        var pregunta = card.dataset.search || '';
        var category = card.dataset.category || 'all';
        var matchQuery = pregunta.includes(query);
        var matchFilter = filter === 'all' || category === filter;
        var show = matchQuery && matchFilter;
        card.style.display = show ? '' : 'none';
        if (show) totalVisibles++;
    });
    
    document.querySelectorAll('#itemsTable tr').forEach(function(row) {
        var pregunta = row.dataset.search || '';
        var category = row.dataset.category || 'all';
        var matchQuery = pregunta.includes(query);
        var matchFilter = filter === 'all' || category === filter;
        var show = matchQuery && matchFilter;
        row.style.display = show ? '' : 'none';
    });
    
    var resultCount = document.getElementById('resultCount');
    if (resultCount) resultCount.textContent = totalVisibles + ' preguntas';
}

function setView(view) {
    var grid = document.getElementById('itemsGrid');
    var table = document.getElementById('itemsTable');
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
    initQuill();
    
    var tagsInput = document.getElementById('tagsInput');
    if (tagsInput) {
        tagsInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                var val = this.value.trim();
                if (val && !tagItems.includes(val)) {
                    tagItems.push(val);
                    renderTags();
                    this.value = '';
                }
            }
        });
    }
    document.getElementById('tagList')?.addEventListener('click', function(e) {
        var btn = e.target.closest('.tag-remove');
        if (btn) {
            var idx = parseInt(btn.dataset.index);
            tagItems.splice(idx, 1);
            renderTags();
        }
    });
    
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', filterItems);
    }
    var filterSelect = document.getElementById('filterSelect');
    if (filterSelect) {
        filterSelect.addEventListener('change', filterItems);
    }
    
    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    });
    
    var viewCards = document.getElementById('viewCards');
    var viewTable = document.getElementById('viewTable');
    var grid = document.getElementById('itemsGrid');
    var table = document.getElementById('itemsTable');
    if (viewCards && viewTable && grid && table) {
        viewCards.addEventListener('click', function() { setView('cards'); });
        viewTable.addEventListener('click', function() { setView('table'); });
    }
    
    document.querySelectorAll('.form-control[required]').forEach(function(input) {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        input.addEventListener('input', function() {
            if (this.classList.contains('is-valid') || this.classList.contains('is-invalid')) {
                validateField(this);
            }
        });
    });
    
    updatePreview();
    filterItems();
});
</script>

<?php include 'includes/footer.php'; ?>
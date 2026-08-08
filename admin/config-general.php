<?php
// config-general.php - Edición de configuración general (Versión 3.4 - Tooltips horizontales)
$page_title = 'Configuración General';
require_once 'includes/auth.php';
require_once '../db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// Cargar todos los valores actuales
$config = [];
$stmt = $pdo->query("SELECT clave, valor FROM config_general");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $config[$row['clave']] = $row['valor'];
}

include 'includes/header.php';
?>

<!-- ============================================================ -->
<!-- ESTILOS DEDICADOS PARA TOOLTIPS HORIZONTALES -->
<!-- ============================================================ -->
<style>
.tooltip-trigger {
    position: relative;
    display: inline-block;
    cursor: help;
}

.tooltip-bubble {
    position: absolute;
    bottom: calc(100% + 12px);
    left: 50%;
    transform: translateX(-50%) scale(0.95);
    background: #1a1a1a !important;
    color: #f5f0eb !important;
    font-size: 0.75rem !important;
    font-weight: 400 !important;
    padding: 0.6rem 1rem !important;
    border-radius: 8px !important;
    border: 1px solid rgba(212, 175, 55, 0.2) !important;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6) !important;
    white-space: normal !important;
    word-wrap: break-word !important;
    word-break: break-word !important;
    max-width: 280px !important;
    min-width: 160px !important;
    width: max-content !important;
    opacity: 0;
    pointer-events: none;
    transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    z-index: 9999;
    font-family: 'Inter', sans-serif !important;
    line-height: 1.5 !important;
    text-align: left !important;
    text-transform: none !important;
    box-sizing: border-box !important;
}

/* Flecha */
.tooltip-bubble::after {
    content: '';
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 6px solid transparent;
    border-right: 6px solid transparent;
    border-top: 6px solid #1a1a1a;
    filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
}

/* Hover */
.tooltip-trigger:hover .tooltip-bubble {
    opacity: 1;
    transform: translateX(-50%) scale(1);
}

/* Forzar que el texto dentro del tooltip NO esté en mayúsculas */
.tooltip-bubble *,
.tooltip-bubble strong,
.tooltip-bubble span,
.tooltip-bubble p {
    text-transform: none !important;
}

/* Ajuste para móviles */
@media (max-width: 480px) {
    .tooltip-bubble {
        max-width: 220px !important;
        min-width: 120px !important;
        font-size: 0.65rem !important;
        padding: 0.4rem 0.8rem !important;
    }
}
</style>

<!-- ============================================================ -->
<!-- CABECERA -->
<!-- ============================================================ -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-white flex items-center gap-2">
            <i class="fas fa-sliders-h text-[#d4af37]"></i> Configuración General
        </h2>
        <p class="text-sm text-gray-400 mt-1">Edita todos los textos, colores y opciones globales de la invitación.</p>
    </div>
    <div class="flex gap-2">
        <a href="../index.php" target="_blank" class="btn btn-ghost text-sm">
            <i class="fas fa-external-link-alt"></i> Ver invitación
        </a>
        <span class="text-xs text-gray-500 bg-[rgba(255,255,255,0.03)] px-3 py-1.5 rounded-full border border-[rgba(212,175,55,0.08)]">
            <i class="fas fa-sync-alt text-[#d4af37] mr-1"></i> Cambios instantáneos
        </span>
    </div>
</div>

<!-- ============================================================ -->
<!-- ALERTA INFORMATIVA -->
<!-- ============================================================ -->
<div class="card-glass mb-6">
    <p class="text-sm text-gray-300 flex items-center gap-2">
        <i class="fas fa-info-circle text-[#d4af37]"></i>
        Los cambios se aplican <strong>inmediatamente</strong> en la invitación.
        Los campos con <span class="text-red-400">*</span> son obligatorios.
    </p>
    <p class="text-xs text-gray-500 mt-1 flex items-center gap-2">
        <i class="fas fa-lightbulb text-[#d4af37]"></i>
        Pasa el ratón sobre el icono <span class="text-[#d4af37]">ℹ️</span> para obtener ayuda de cada campo.
    </p>
</div>

<!-- ============================================================ -->
<!-- FORMULARIO -->
<!-- ============================================================ -->
<form method="POST" action="actions/save_general.php" id="configForm" class="space-y-6">

    <!-- ========================================================== -->
    <!-- GRUPO 1: INFORMACIÓN DE LA PAREJA Y FECHA -->
    <!-- ========================================================== -->
    <div class="card-glass">
        <h3 class="text-lg font-semibold text-white flex items-center gap-2 mb-4">
            <i class="fas fa-users text-[#d4af37]"></i> Información de la pareja y fecha
        </h3>
        <p class="text-sm text-gray-400 mb-4">Datos principales que aparecen en el Hero, el Footer y el contador.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- NOVIA -->
            <div class="form-group">
                <label for="NOVIA">
                    Nombre de la novia
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El nombre que aparecerá en el título principal (junto al del novio), en el pie de página y en los mensajes de agradecimiento. Es el nombre que verán todos los invitados.</span>
                    </span>
                </label>
                <input type="text" id="NOVIA" name="NOVIA" class="form-control" value="<?= htmlspecialchars($config['NOVIA'] ?? 'María') ?>" required>
            </div>
            
            <!-- NOVIO -->
            <div class="form-group">
                <label for="NOVIO">
                    Nombre del novio
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El nombre que aparecerá en el título principal (junto al de la novia), en el pie de página y en los mensajes de agradecimiento. Es el nombre que verán todos los invitados.</span>
                    </span>
                </label>
                <input type="text" id="NOVIO" name="NOVIO" class="form-control" value="<?= htmlspecialchars($config['NOVIO'] ?? 'José') ?>" required>
            </div>
            
            <!-- ANIO -->
            <div class="form-group">
                <label for="ANIO">
                    Año
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El año de la boda. Se usa para calcular el contador de días que aparece en el Hero, y también se muestra en el pie de página. Asegúrate de que sea el año correcto.</span>
                    </span>
                </label>
                <input type="text" id="ANIO" name="ANIO" class="form-control" value="<?= htmlspecialchars($config['ANIO'] ?? '2026') ?>" required>
            </div>
            
            <!-- MES -->
            <div class="form-group">
                <label for="MES">
                    Mes
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El mes de la boda (ej: 'junio', 'julio', 'agosto'). Aparece en el Hero, junto a las fechas. Debe escribirse en minúsculas.</span>
                    </span>
                </label>
                <input type="text" id="MES" name="MES" class="form-control" value="<?= htmlspecialchars($config['MES'] ?? 'junio') ?>" required>
            </div>
            
            <!-- FECHA_INICIO -->
            <div class="form-group">
                <label for="FECHA_INICIO">
                    Día de inicio
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El primer día del evento (ej: '12' para el día 12). Aparece en el Hero y es la fecha de inicio del contador.</span>
                    </span>
                </label>
                <input type="text" id="FECHA_INICIO" name="FECHA_INICIO" class="form-control" value="<?= htmlspecialchars($config['FECHA_INICIO'] ?? '12') ?>" required>
            </div>
            
            <!-- FECHA_FIN -->
            <div class="form-group">
                <label for="FECHA_FIN">
                    Día de fin
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El último día del evento (ej: '14' para el día 14). Aparece en el Hero para indicar el rango de fechas de la celebración.</span>
                    </span>
                </label>
                <input type="text" id="FECHA_FIN" name="FECHA_FIN" class="form-control" value="<?= htmlspecialchars($config['FECHA_FIN'] ?? '14') ?>" required>
            </div>
            
            <!-- CIUDAD -->
            <div class="form-group">
                <label for="CIUDAD">
                    Ciudad
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La ciudad donde se celebrará la boda. Aparece en el Hero, en las direcciones de los eventos y en el mapa. Es importante que sea la ciudad correcta.</span>
                    </span>
                </label>
                <input type="text" id="CIUDAD" name="CIUDAD" class="form-control" value="<?= htmlspecialchars($config['CIUDAD'] ?? 'Tu Ciudad') ?>" required>
            </div>
            
            <!-- PAIS -->
            <div class="form-group">
                <label for="PAIS">
                    País
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El país donde se celebrará la boda. Aparece en el Hero y en las direcciones de los eventos. Asegúrate de que sea el país correcto.</span>
                    </span>
                </label>
                <input type="text" id="PAIS" name="PAIS" class="form-control" value="<?= htmlspecialchars($config['PAIS'] ?? 'Tu País') ?>" required>
            </div>
            
            <!-- WEDDING_DATE_ISO -->
            <div class="form-group md:col-span-2">
                <label for="WEDDING_DATE_ISO">
                    Fecha ISO (YYYY-MM-DD)
                    <span class="required">*</span>
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La fecha exacta de la boda en formato internacional (AAAA-MM-DD). Es la que usa el contador de días para calcular cuánto falta. Ejemplo: 2026-06-13.</span>
                    </span>
                </label>
                <input type="text" id="WEDDING_DATE_ISO" name="WEDDING_DATE_ISO" class="form-control" value="<?= htmlspecialchars($config['WEDDING_DATE_ISO'] ?? '2026-06-13') ?>" required>
                <p class="text-xs text-gray-500 mt-1">Formato: <strong>AAAA-MM-DD</strong> (ej: 2026-06-13). Es la fecha que usa el contador.</p>
            </div>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- GRUPO 2: TÍTULOS CON ÉNFASIS (Mini Editor) -->
    <!-- ========================================================== -->
    <div class="card-glass">
        <h3 class="text-lg font-semibold text-white flex items-center gap-2 mb-4">
            <i class="fas fa-heading text-[#d4af37]"></i> Títulos con énfasis
        </h3>
        <p class="text-sm text-gray-400 mb-3">
            Escribe la parte normal y la palabra/frase que quieres destacar en <span class="text-[#d4af37]">dorado</span>.
            <span class="tooltip-trigger">
                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                <span class="tooltip-bubble">La parte dorada se resaltará automáticamente en color #d4af37 en la invitación. Así puedes dar énfasis a palabras clave.</span>
            </span>
        </p>
        
        <?php
        $campos_titulos = [
            'RSVP_TITLE' => ['label' => 'RSVP', 'seccion' => 'RSVP (formulario)'],
            'FECHAS_TITLE' => ['label' => 'Fechas', 'seccion' => 'Fechas y Lugares'],
            'DRESS_TITLE' => ['label' => 'Dress Code', 'seccion' => 'Dress Code'],
            'GIFTS_TITLE' => ['label' => 'Regalos', 'seccion' => 'Mesa de Regalos'],
            'STORY_TITLE' => ['label' => 'Historia', 'seccion' => 'Nuestra Historia'],
            'PROGRAM_TITLE' => ['label' => 'Programa', 'seccion' => 'Programa'],
            'MUSIC_TITLE' => ['label' => 'Música', 'seccion' => 'Música'],
            'LODGING_TITLE' => ['label' => 'Alojamiento', 'seccion' => 'Alojamiento'],
            'FAQ_TITLE' => ['label' => 'Guía (FAQ)', 'seccion' => 'Guía del Invitado'],
            'HASHTAG_TITLE' => ['label' => 'Hashtag', 'seccion' => 'Hashtag'],
            'RINCON_TITLE' => ['label' => 'Rincón', 'seccion' => 'Rincón de los Novios'],
            'FIRMAS_TITLE' => ['label' => 'Firmas', 'seccion' => 'Libro de Firmas']
        ];
        
        foreach ($campos_titulos as $clave => $info):
            $valor_actual = $config[$clave] ?? '';
            $normal = '';
            $dorado = '';
            if (preg_match('/^(.*?)<span class="gold">(.*?)<\/span>.*$/', $valor_actual, $matches)) {
                $normal = trim($matches[1]);
                $dorado = trim($matches[2]);
            } else {
                $normal = $valor_actual;
            }
        ?>
        <div class="form-group">
            <label><?= $info['label'] ?>
                <span class="tooltip-trigger">
                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                    <span class="tooltip-bubble">Título de la sección '<?= $info['seccion'] ?>'. La parte que escribas en 'dorado' se verá resaltada en color dorado. Es una forma fácil de darle personalidad a los títulos.</span>
                </span>
            </label>
            <div class="mini-editor">
                <input type="hidden" class="mini-editor-hidden" name="<?= $clave ?>" value="<?= htmlspecialchars($valor_actual) ?>">
                <div class="part">
                    <label>Texto:</label>
                    <input type="text" class="normal-input" value="<?= htmlspecialchars($normal) ?>" placeholder="Ej: Confirma tu">
                </div>
                <span class="separator">+</span>
                <div class="part">
                    <label>Dorado:</label>
                    <input type="text" class="gold-input" value="<?= htmlspecialchars($dorado) ?>" placeholder="Ej: lugar">
                </div>
                <div class="preview preview-<?= $clave ?>"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1">Este título aparece en <strong>"<?= $info['seccion'] ?>"</strong>.</p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ========================================================== -->
    <!-- GRUPO 3: TEXTOS LARGOS (Editor Quill) -->
    <!-- ========================================================== -->
    <div class="card-glass">
        <h3 class="text-lg font-semibold text-white flex items-center gap-2 mb-4">
            <i class="fas fa-paragraph text-[#d4af37]"></i> Textos largos
        </h3>
        <p class="text-sm text-gray-400 mb-3">
            Usa el editor visual para dar formato a los textos largos (negrita, cursiva, enlaces, listas).
            <span class="tooltip-trigger">
                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                <span class="tooltip-bubble">Puedes seleccionar texto y aplicar negrita, cursiva, subrayado, crear listas o añadir enlaces. El editor guarda el formato automáticamente, no necesitas saber HTML.</span>
            </span>
        </p>
        
        <?php
        $textos_largos = [
            'WELCOME_TEXT' => ['label' => 'Texto de Bienvenida', 'seccion' => 'Bienvenida (párrafo principal)'],
            'RSVP_SUBTITLE' => ['label' => 'Subtítulo RSVP', 'seccion' => 'RSVP (arriba del formulario)'],
            'GIFTS_THANKS_TEXT' => ['label' => 'Texto de Agradecimiento (Regalos)', 'seccion' => 'Regalos (cita al final)'],
            'HISTORIA_PAREJA' => ['label' => 'Historia de la Pareja', 'seccion' => 'Rincón de los Novios'],
            'RINCON_PULLQUOTE' => ['label' => 'Cita Destacada', 'seccion' => 'Rincón de los Novios (cita)']
        ];
        
        foreach ($textos_largos as $clave => $info):
            $valor = $config[$clave] ?? '';
        ?>
        <div class="form-group quill-wrapper">
            <label><?= $info['label'] ?>
                <span class="tooltip-trigger">
                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                    <span class="tooltip-bubble">Este texto aparece en <strong>'<?= $info['seccion'] ?>'</strong>. Puedes darle formato con el editor: negrita para enfatizar, enlaces a otras secciones, o listas para organizar información.</span>
                </span>
            </label>
            <div id="editor_<?= $clave ?>" class="quill-editor" data-placeholder="Escribe aquí..."></div>
            <input type="hidden" id="editor_<?= $clave ?>_hidden" name="<?= $clave ?>" value="<?= htmlspecialchars($valor) ?>">
            <p class="text-xs text-gray-500 mt-1">Se muestra en <strong>"<?= $info['seccion'] ?>"</strong>.</p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ========================================================== -->
    <!-- GRUPO 4: COLORES PRINCIPALES (con preview) -->
    <!-- ========================================================== -->
    <div class="card-glass">
        <h3 class="text-lg font-semibold text-white flex items-center gap-2 mb-4">
            <i class="fas fa-palette text-[#d4af37]"></i> Colores principales
        </h3>
        <p class="text-sm text-gray-400 mb-3">
            Usa el selector de color para cambiar los tonos de la invitación.
            <span class="tooltip-trigger">
                <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                <span class="tooltip-bubble">Al cambiar un color, verás un preview en tiempo real debajo del selector. Así puedes experimentar hasta encontrar la combinación perfecta.</span>
            </span>
        </p>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="form-group">
                <label for="COLOR_GOLD">
                    Dorado
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El color principal de la boda. Se usa para títulos destacados, botones, bordes y elementos decorativos. Es el color que da el toque elegante y cálido a toda la invitación.</span>
                    </span>
                </label>
                <input type="color" id="COLOR_GOLD" name="COLOR_GOLD" class="form-control color-picker" style="height: 48px; padding: 4px;" value="<?= htmlspecialchars($config['COLOR_GOLD'] ?? '#d4af37') ?>">
                <div class="color-preview mt-1 text-xs text-gray-400" style="color: <?= htmlspecialchars($config['COLOR_GOLD'] ?? '#d4af37') ?>;">
                    Ejemplo de texto en este color
                </div>
            </div>
            <div class="form-group">
                <label for="COLOR_BG_PRIMARY">
                    Fondo principal
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El color de fondo de todas las secciones de la invitación. Es el color que envuelve todo el contenido. Un color oscuro da un look elegante y sofisticado.</span>
                    </span>
                </label>
                <input type="color" id="COLOR_BG_PRIMARY" name="COLOR_BG_PRIMARY" class="form-control color-picker" style="height: 48px; padding: 4px;" value="<?= htmlspecialchars($config['COLOR_BG_PRIMARY'] ?? '#0a0a0a') ?>">
                <div class="color-preview mt-1 text-xs text-gray-400" style="background: <?= htmlspecialchars($config['COLOR_BG_PRIMARY'] ?? '#0a0a0a') ?>; padding: 2px 6px; border-radius: 4px; color: #f5f0eb;">
                    Fondo de ejemplo
                </div>
            </div>
            <div class="form-group">
                <label for="COLOR_BG_CARD">
                    Fondo de tarjetas
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El color de fondo de las tarjetas, modales y contenedores internos (como los hoteles, regalos o preguntas frecuentes). Suele ser un tono ligeramente más claro que el fondo principal.</span>
                    </span>
                </label>
                <input type="color" id="COLOR_BG_CARD" name="COLOR_BG_CARD" class="form-control color-picker" style="height: 48px; padding: 4px;" value="<?= htmlspecialchars($config['COLOR_BG_CARD'] ?? '#1a1a1a') ?>">
                <div class="color-preview mt-1 text-xs text-gray-400" style="background: <?= htmlspecialchars($config['COLOR_BG_CARD'] ?? '#1a1a1a') ?>; padding: 2px 6px; border-radius: 4px; color: #f5f0eb;">
                    Tarjeta de ejemplo
                </div>
            </div>
            <div class="form-group">
                <label for="COLOR_TEXT_PRIMARY">
                    Texto principal
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El color del texto principal (títulos, párrafos, descripciones). Es el color que la mayoría de los invitados leerán, así que debe tener buen contraste con el fondo.</span>
                    </span>
                </label>
                <input type="color" id="COLOR_TEXT_PRIMARY" name="COLOR_TEXT_PRIMARY" class="form-control color-picker" style="height: 48px; padding: 4px;" value="<?= htmlspecialchars($config['COLOR_TEXT_PRIMARY'] ?? '#f0ece6') ?>">
                <div class="color-preview mt-1 text-xs" style="color: <?= htmlspecialchars($config['COLOR_TEXT_PRIMARY'] ?? '#f0ece6') ?>;">
                    Texto de ejemplo
                </div>
            </div>
            <div class="form-group">
                <label for="COLOR_TEXT_SECONDARY">
                    Texto secundario
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El color de los textos secundarios: subtítulos, fechas, ubicaciones, metadatos y textos menos importantes. Suele ser un tono más suave que el texto principal.</span>
                    </span>
                </label>
                <input type="color" id="COLOR_TEXT_SECONDARY" name="COLOR_TEXT_SECONDARY" class="form-control color-picker" style="height: 48px; padding: 4px;" value="<?= htmlspecialchars($config['COLOR_TEXT_SECONDARY'] ?? '#d0c8c0') ?>">
                <div class="color-preview mt-1 text-xs" style="color: <?= htmlspecialchars($config['COLOR_TEXT_SECONDARY'] ?? '#d0c8c0') ?>;">
                    Texto secundario de ejemplo
                </div>
            </div>
        </div>
        
        <p class="text-xs text-gray-500 mt-3">
            <i class="fas fa-undo-alt text-[#d4af37] mr-1"></i>
            Los colores se actualizan en tiempo real al cambiar el selector.
        </p>
    </div>

    <!-- ========================================================== -->
    <!-- GRUPO 5: HASHTAG Y REDES SOCIALES -->
    <!-- ========================================================== -->
    <div class="card-glass">
        <h3 class="text-lg font-semibold text-white flex items-center gap-2 mb-4">
            <i class="fas fa-hashtag text-[#d4af37]"></i> Hashtag y Redes Sociales
        </h3>
        
        <!-- HASHTAG -->
        <div class="form-group">
            <label for="HASHTAG">
                Hashtag
                <span class="tooltip-trigger">
                    <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                    <span class="tooltip-bubble">El hashtag que los invitados usarán para compartir fotos en redes sociales. Escribe solo el texto, sin el #. Por ejemplo, si escribes 'bodacristina', se mostrará como #bodacristina.</span>
                </span>
            </label>
            <input type="text" id="HASHTAG" name="HASHTAG" class="form-control" value="<?= htmlspecialchars($config['HASHTAG'] ?? 'bodacristina') ?>">
            <p class="text-xs text-gray-500 mt-1">Se mostrará como <strong>#<?= htmlspecialchars($config['HASHTAG'] ?? 'bodacristina') ?></strong> en la invitación.</p>
        </div>
        
        <!-- REDES SOCIALES -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div class="form-group">
                <label for="SOCIAL_INSTAGRAM">
                    <i class="fab fa-instagram text-[#d4af37] mr-1"></i> Instagram
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La URL completa de tu perfil de Instagram. Se usará para el enlace en el pie de página. Ejemplo: https://instagram.com/tu-usuario</span>
                    </span>
                </label>
                <input type="text" id="SOCIAL_INSTAGRAM" name="SOCIAL_INSTAGRAM" class="form-control" value="<?= htmlspecialchars($config['SOCIAL_INSTAGRAM'] ?? 'https://instagram.com/tu-perfil') ?>">
                <p class="text-xs text-gray-500 mt-1">Ejemplo: https://instagram.com/tu-usuario</p>
            </div>
            <div class="form-group">
                <label for="SOCIAL_FACEBOOK">
                    <i class="fab fa-facebook-f text-[#d4af37] mr-1"></i> Facebook
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La URL completa de tu perfil de Facebook. Se usará para el enlace en el pie de página. Ejemplo: https://facebook.com/tu-usuario</span>
                    </span>
                </label>
                <input type="text" id="SOCIAL_FACEBOOK" name="SOCIAL_FACEBOOK" class="form-control" value="<?= htmlspecialchars($config['SOCIAL_FACEBOOK'] ?? 'https://facebook.com/tu-perfil') ?>">
                <p class="text-xs text-gray-500 mt-1">Ejemplo: https://facebook.com/tu-usuario</p>
            </div>
            <div class="form-group">
                <label for="SOCIAL_PINTEREST">
                    <i class="fab fa-pinterest-p text-[#d4af37] mr-1"></i> Pinterest
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La URL completa de tu perfil de Pinterest. Se usará para el enlace en el pie de página. Ejemplo: https://pinterest.com/tu-usuario</span>
                    </span>
                </label>
                <input type="text" id="SOCIAL_PINTEREST" name="SOCIAL_PINTEREST" class="form-control" value="<?= htmlspecialchars($config['SOCIAL_PINTEREST'] ?? 'https://pinterest.com/tu-perfil') ?>">
                <p class="text-xs text-gray-500 mt-1">Ejemplo: https://pinterest.com/tu-usuario</p>
            </div>
            <div class="form-group">
                <label for="SOCIAL_YOUTUBE">
                    <i class="fab fa-youtube text-[#d4af37] mr-1"></i> YouTube
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La URL completa de tu canal de YouTube. Se usará para el enlace en el pie de página. Ejemplo: https://youtube.com/tu-canal</span>
                    </span>
                </label>
                <input type="text" id="SOCIAL_YOUTUBE" name="SOCIAL_YOUTUBE" class="form-control" value="<?= htmlspecialchars($config['SOCIAL_YOUTUBE'] ?? 'https://youtube.com/tu-perfil') ?>">
                <p class="text-xs text-gray-500 mt-1">Ejemplo: https://youtube.com/tu-canal</p>
            </div>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- GRUPO 6: NAVEGACIÓN Y TÍTULOS DE SECCIONES -->
    <!-- ========================================================== -->
    <div class="card-glass">
        <h3 class="text-lg font-semibold text-white flex items-center gap-2 mb-4">
            <i class="fas fa-bars text-[#d4af37]"></i> Navegación y Títulos de Secciones
        </h3>
        <p class="text-sm text-gray-400 mb-3">Textos que aparecen en el menú de navegación y en los títulos de cada sección.</p>
        
        <!-- Navegación -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group">
                <label for="NAV_INICIO">
                    Inicio
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'Inicio' en el menú de navegación. Es el primer enlace que ven los invitados.</span>
                    </span>
                </label>
                <input type="text" id="NAV_INICIO" name="NAV_INICIO" class="form-control" value="<?= htmlspecialchars($config['NAV_INICIO'] ?? 'Inicio') ?>">
            </div>
            <div class="form-group">
                <label for="NAV_BIENVENIDA">
                    Bienvenida
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'Bienvenida' en el menú de navegación. Lleva a la sección de bienvenida.</span>
                    </span>
                </label>
                <input type="text" id="NAV_BIENVENIDA" name="NAV_BIENVENIDA" class="form-control" value="<?= htmlspecialchars($config['NAV_BIENVENIDA'] ?? 'Bienvenida') ?>">
            </div>
            <div class="form-group">
                <label for="NAV_FECHAS">
                    Fechas
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'Fechas' en el menú de navegación. Lleva a la sección de fechas y lugares.</span>
                    </span>
                </label>
                <input type="text" id="NAV_FECHAS" name="NAV_FECHAS" class="form-control" value="<?= htmlspecialchars($config['NAV_FECHAS'] ?? 'Fechas') ?>">
            </div>
            <div class="form-group">
                <label for="NAV_RSVP">
                    RSVP
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'RSVP' en el menú de navegación. Es el enlace destacado en dorado, y lleva al formulario de confirmación.</span>
                    </span>
                </label>
                <input type="text" id="NAV_RSVP" name="NAV_RSVP" class="form-control" value="<?= htmlspecialchars($config['NAV_RSVP'] ?? 'RSVP') ?>">
            </div>
            <div class="form-group">
                <label for="NAV_PROGRAMA">
                    Programa
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'Programa' en el menú de navegación. Lleva a la sección del itinerario.</span>
                    </span>
                </label>
                <input type="text" id="NAV_PROGRAMA" name="NAV_PROGRAMA" class="form-control" value="<?= htmlspecialchars($config['NAV_PROGRAMA'] ?? 'Programa') ?>">
            </div>
            <div class="form-group">
                <label for="NAV_GUIA">
                    Guía
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'Guía' en el menú de navegación. Lleva a la guía del invitado (FAQ).</span>
                    </span>
                </label>
                <input type="text" id="NAV_GUIA" name="NAV_GUIA" class="form-control" value="<?= htmlspecialchars($config['NAV_GUIA'] ?? 'Guía') ?>">
            </div>
            <div class="form-group">
                <label for="NAV_HASHTAG">
                    Hashtag (icono)
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del enlace 'Hashtag' en el menú de navegación. Normalmente es solo el símbolo #.</span>
                    </span>
                </label>
                <input type="text" id="NAV_HASHTAG" name="NAV_HASHTAG" class="form-control" value="<?= htmlspecialchars($config['NAV_HASHTAG'] ?? '#') ?>">
            </div>
        </div>
        
        <!-- Títulos de secciones (adicionales) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 pt-4 border-t border-[rgba(212,175,55,0.06)]">
            <div class="form-group">
                <label for="WELCOME_TITLE">
                    Título Bienvenida
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El título principal de la sección 'Bienvenida'. Es el primer texto que ven los invitados después del Hero.</span>
                    </span>
                </label>
                <input type="text" id="WELCOME_TITLE" name="WELCOME_TITLE" class="form-control" value="<?= htmlspecialchars($config['WELCOME_TITLE'] ?? 'Comenzar la experiencia') ?>">
            </div>
            <div class="form-group">
                <label for="THANKS_QUOTE">
                    Cita de Agradecimiento
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">La cita que aparece en la sección final de agradecimientos. Es un mensaje emotivo para cerrar la invitación.</span>
                    </span>
                </label>
                <input type="text" id="THANKS_QUOTE" name="THANKS_QUOTE" class="form-control" value="<?= htmlspecialchars($config['THANKS_QUOTE'] ?? '“Y todos los atardeceres nos recordarán este instante.”') ?>">
            </div>
            <div class="form-group">
                <label for="THANKS_MESSAGE">
                    Mensaje de Agradecimiento
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El mensaje que aparece justo antes de los nombres de los novios en la sección de agradecimientos.</span>
                    </span>
                </label>
                <input type="text" id="THANKS_MESSAGE" name="THANKS_MESSAGE" class="form-control" value="<?= htmlspecialchars($config['THANKS_MESSAGE'] ?? 'Con todo nuestro amor,') ?>">
            </div>
            <div class="form-group">
                <label for="THANKS_DETAIL_TEXT">
                    Detalle (Thanks)
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">Un texto adicional que aparece debajo de los nombres en la sección de agradecimientos. Suele ser una frase sobre la fotografía o el lugar.</span>
                    </span>
                </label>
                <input type="text" id="THANKS_DETAIL_TEXT" name="THANKS_DETAIL_TEXT" class="form-control" value="<?= htmlspecialchars($config['THANKS_DETAIL_TEXT'] ?? 'Fotografía editorial · Atardecer en Tu Ciudad') ?>">
            </div>
            <div class="form-group">
                <label for="THANKS_BTN_DESCARGAR">
                    Botón descarga
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del botón que permite descargar la invitación en PDF. Suele ser 'Descargar invitación (PDF)'.</span>
                    </span>
                </label>
                <input type="text" id="THANKS_BTN_DESCARGAR" name="THANKS_BTN_DESCARGAR" class="form-control" value="<?= htmlspecialchars($config['THANKS_BTN_DESCARGAR'] ?? 'Descargar invitación (PDF)') ?>">
            </div>
            <div class="form-group">
                <label for="WELCOME_BTN_TEXT">
                    Botón bienvenida
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del botón en la sección 'Bienvenida' que invita a continuar explorando la invitación.</span>
                    </span>
                </label>
                <input type="text" id="WELCOME_BTN_TEXT" name="WELCOME_BTN_TEXT" class="form-control" value="<?= htmlspecialchars($config['WELCOME_BTN_TEXT'] ?? 'Descubrir la experiencia') ?>">
            </div>
            <div class="form-group">
                <label for="RSVP_BOTON_ENVIAR">
                    Botón RSVP
                    <span class="tooltip-trigger">
                        <i class="fas fa-info-circle text-[#d4af37] text-xs ml-1"></i>
                        <span class="tooltip-bubble">El texto del botón de confirmación en el formulario RSVP. Es el llamado a la acción principal para los invitados.</span>
                    </span>
                </label>
                <input type="text" id="RSVP_BOTON_ENVIAR" name="RSVP_BOTON_ENVIAR" class="form-control" value="<?= htmlspecialchars($config['RSVP_BOTON_ENVIAR'] ?? 'Confirmar mi asistencia') ?>">
            </div>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- BOTONES DE ACCIÓN -->
    <!-- ========================================================== -->
    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-[rgba(212,175,55,0.06)]">
        <a href="dashboard.php" class="btn btn-ghost">Cancelar</a>
        <button type="submit" class="btn btn-gold" id="saveConfigBtn">
            <i class="fas fa-save"></i> Guardar todos los cambios
        </button>
    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ============================================================
    // 1. PREVIEW DE COLORES EN TIEMPO REAL
    // ============================================================
    document.querySelectorAll('.color-picker').forEach(picker => {
        picker.addEventListener('input', function() {
            const preview = this.parentElement.querySelector('.color-preview');
            if (!preview) return;
            if (this.id === 'COLOR_GOLD' || this.id === 'COLOR_TEXT_PRIMARY' || this.id === 'COLOR_TEXT_SECONDARY') {
                preview.style.color = this.value;
                preview.style.background = 'transparent';
            } else {
                preview.style.background = this.value;
                preview.style.color = this.value === '#0a0a0a' || this.value === '#000000' ? '#f5f0eb' : '#0a0a0a';
            }
        });
    });

    // ============================================================
    // 2. VALIDACIÓN EN TIEMPO REAL
    // ============================================================
    const form = document.getElementById('configForm');
    const requiredFields = form.querySelectorAll('.form-control[required]');
    
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
        field.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });

    // ============================================================
    // 3. CONFIRMACIÓN DE GUARDADO (efecto visual)
    // ============================================================
    const saveBtn = document.getElementById('saveConfigBtn');
    if (saveBtn) {
        saveBtn.addEventListener('click', function(e) {
            this.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Guardando...';
            this.disabled = true;
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-save"></i> Guardar todos los cambios';
                this.disabled = false;
            }, 5000);
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
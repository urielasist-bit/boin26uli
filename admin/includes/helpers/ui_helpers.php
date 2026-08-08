<?php
/**
 * ui_helpers.php - Funciones para renderizar componentes de UI
 * VERSIÓN CON SELECTORES VISUALES RESTAURADOS Y SOPORTE PARA badge_pills
 */

/**
 * Convierte cualquier valor a string de forma segura
 */
function aString($valor)
{
    if (is_array($valor)) {
        return json_encode($valor, JSON_UNESCAPED_UNICODE) ?: '[]';
    } elseif (is_object($valor)) {
        if (method_exists($valor, '__toString')) {
            return (string)$valor;
        }
        return json_encode($valor) ?: '{}';
    } else {
        return (string)$valor;
    }
}

/**
 * Escapa un string para HTML
 */
function escapeHtml($valor)
{
    return htmlspecialchars(aString($valor), ENT_QUOTES, 'UTF-8');
}

/**
 * Renderizar estadísticas (4 tarjetas)
 */
function renderStatsGrid($stats, $seccion)
{
    $html = '<div class="stats-grid-premium">';
    foreach ($stats as $stat) {
        $html .= '<div class="stat-card-premium">';
        $html .= '<span class="stat-icon"><i class="fas ' . escapeHtml($stat['icon']) . '"></i></span>';
        $html .= '<div class="stat-number">' . escapeHtml($stat['value']) . '</div>';
        $html .= '<div class="stat-label">' . escapeHtml($stat['label']) . '</div>';
        if (isset($stat['sub'])) {
            $html .= '<div class="stat-sub">' . escapeHtml($stat['sub']) . '</div>';
        }
        $html .= '</div>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Renderizar barra de herramientas (búsqueda + filtros + vista)
 */
function renderToolbar($opciones = [])
{
    $filtros = isset($opciones['filtros']) ? (array)$opciones['filtros'] : [];
    $busqueda = isset($opciones['busqueda']) ? (bool)$opciones['busqueda'] : true;
    
    $html = '<div class="toolbar" style="display:flex; flex-wrap:wrap; align-items:center; gap:0.8rem; margin-bottom:1.5rem; padding:0.8rem 1rem; background:rgba(255,255,255,0.02); border-radius:12px; border:1px solid rgba(212,175,55,0.06);">';
    
    if ($busqueda) {
        $html .= '<div class="search-wrapper" style="flex:1; min-width:180px; position:relative;">';
        $html .= '<i class="fas fa-search" style="position:absolute; left:0.8rem; top:50%; transform:translateY(-50%); color:#5a554f;"></i>';
        $html .= '<input type="text" id="searchInput" placeholder="Buscar..." oninput="filterItems()" style="width:100%; background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.5rem 0.8rem 0.5rem 2.2rem; color:#f5f0eb; font-size:0.8rem; outline:none; font-family:inherit;">';
        $html .= '</div>';
    }
    
    if (!empty($filtros)) {
        $html .= '<div class="filter-wrapper" style="display:flex; align-items:center; gap:0.5rem;">';
        $html .= '<i class="fas fa-filter text-gray-500 text-xs"></i>';
        $html .= '<select id="filterSelect" onchange="filterItems()" style="background:rgba(255,255,255,0.03); border:1px solid rgba(212,175,55,0.08); border-radius:8px; padding:0.45rem 0.8rem; color:#c8c2bc; font-size:0.75rem; cursor:pointer; font-family:inherit;">';
        $html .= '<option value="all">Todos</option>';
        foreach ($filtros as $key => $label) {
            $html .= '<option value="' . escapeHtml($key) . '">' . escapeHtml($label) . '</option>';
        }
        $html .= '</select>';
        $html .= '</div>';
    }
    
    $html .= '<div class="view-toggle" style="display:flex; gap:0.3rem; margin-left:auto;">';
    $html .= '<button class="active" id="viewCards" onclick="setView(\'cards\')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">';
    $html .= '<i class="fas fa-th-large"></i> Tarjetas</button>';
    $html .= '<button id="viewTable" onclick="setView(\'table\')" style="padding:0.3rem 0.8rem; border-radius:6px; border:1px solid rgba(255,255,255,0.06); background:rgba(255,255,255,0.02); color:#5a554f; cursor:pointer; transition:all 0.2s; font-size:0.7rem;">';
    $html .= '<i class="fas fa-list"></i> Tabla</button>';
    $html .= '</div>';
    
    $html .= '</div>';
    return $html;
}

/**
 * Renderizar modal con pestañas
 */
function renderModal($seccion, $config, $datos = [])
{
    $accion = isset($config['accion']) ? $config['accion'] : $seccion;
    if (substr($accion, -1) === 's') {
        $accion = substr($accion, 0, -1);
    }
    
    $html = '<div id="' . escapeHtml($seccion) . 'Modal" class="modal-overlay">';
    $html .= '<div class="modal-content" style="max-width:1200px; padding:0; overflow:hidden; border-radius:20px; max-height:92vh; display:flex; flex-direction:column; background:#1a1a1a;">';
    
    // Header
    $html .= '<div class="modal-header-premium">';
    $html .= '<h3 id="modalTitle"><i class="fas ' . escapeHtml($config['icono']) . '"></i> Nuevo ' . escapeHtml($config['nombre']) . '</h3>';
    $html .= '<div class="header-actions">';
    $html .= '<span class="status-badge"><i class="fas fa-circle" style="font-size:0.4rem;"></i> Preview en vivo</span>';
    $html .= '<button class="modal-close" onclick="closeModal(\'' . escapeHtml($seccion) . 'Modal\')" style="background:none; border:none; color:#8a8580; font-size:1.4rem; cursor:pointer; padding:0.3rem; transition:color 0.3s;">&times;</button>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Body
    $html .= '<div class="modal-body-flex">';
    $html .= '<div class="modal-form-col">';
    $html .= '<form method="POST" action="actions/save_' . $accion . '.php" id="' . escapeHtml($seccion) . 'Form" enctype="multipart/form-data" novalidate>';
    $html .= '<input type="hidden" name="id" id="' . escapeHtml($seccion) . 'Id" value="0">';
    
    // Pestañas
    $html .= '<div class="admin-tabs" role="tablist">';
    $html .= '<button type="button" class="tab-btn active" data-tab="1" onclick="switchTab(1)"><i class="fas fa-info-circle"></i> <span>Información</span></button>';
    $html .= '<button type="button" class="tab-btn" data-tab="2" onclick="switchTab(2)"><i class="fas fa-palette"></i> <span>Apariencia</span></button>';
    $html .= '<button type="button" class="tab-btn" data-tab="3" onclick="switchTab(3)"><i class="fas fa-images"></i> <span>Servicios y Galería</span></button>';
    $html .= '<button type="button" class="tab-btn" data-tab="4" onclick="switchTab(4)"><i class="fas fa-map-pin"></i> <span>Ubicación</span></button>';
    $html .= '</div>';
    
    // Tab 1: Información
    $html .= '<div class="tab-pane active" id="tab1">';
    $camposInfo = ['nombre', 'ubicacion', 'descripcion', 'descripcion_larga', 'badge', 'badge_class'];
    foreach ($camposInfo as $campo) {
        if (isset($config['campos'][$campo])) {
            $html .= renderCampo($campo, $config['campos'][$campo], $datos);
        }
    }
    $html .= '</div>';
    
    // Tab 2: Apariencia (iconos, gradientes, estrellas)
    $html .= '<div class="tab-pane" id="tab2">';
    $camposApariencia = ['icon', 'gradiente_clave', 'puntuacion'];
    foreach ($camposApariencia as $campo) {
        if (isset($config['campos'][$campo])) {
            $html .= renderCampo($campo, $config['campos'][$campo], $datos);
        }
    }
    $html .= '</div>';
    
    // Tab 3: Servicios y Galería
    $html .= '<div class="tab-pane" id="tab3">';
    $camposServicios = ['servicios', 'galeria'];
    foreach ($camposServicios as $campo) {
        if (isset($config['campos'][$campo])) {
            $html .= renderCampo($campo, $config['campos'][$campo], $datos);
        }
    }
    $html .= '</div>';
    
    // Tab 4: Ubicación
    $html .= '<div class="tab-pane" id="tab4">';
    $camposUbicacion = ['direccion', 'coordenadas', 'telefono', 'email'];
    foreach ($camposUbicacion as $campo) {
        if (isset($config['campos'][$campo])) {
            $html .= renderCampo($campo, $config['campos'][$campo], $datos);
        }
    }
    $html .= '</div>';
    
    $html .= '</form>';
    $html .= '</div>';
    
    // Preview
    $html .= '<div class="modal-preview-col">';
    $html .= '<div class="preview-wrapper">';
    $html .= '<div class="preview-card" id="livePreviewCard">';
    $html .= '<!-- El preview se genera dinámicamente con JS -->';
    $html .= '<div id="previewContent">Cargando preview...</div>';
    $html .= '</div>';
    $html .= '<p style="text-align:center; font-size:0.6rem; color:#5a554f; margin-top:0.8rem; letter-spacing:0.05em;">';
    $html .= '<i class="fas fa-eye" style="color:#d4af37;"></i> Vista previa en tiempo real</p>';
    $html .= '</div>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Footer
    $html .= '<div class="modal-footer-premium">';
    $html .= '<button type="button" onclick="closeModal(\'' . escapeHtml($seccion) . 'Modal\')" class="btn btn-ghost">Cancelar</button>';
    $html .= '<button type="button" onclick="submitFormAndStay()" class="btn btn-ghost" style="border-color:rgba(212,175,55,0.15); color:#c8c2bc;"><i class="fas fa-save"></i> Guardar y continuar</button>';
    $html .= '<button type="button" onclick="submitForm()" class="btn btn-gold" id="saveBtn"><i class="fas fa-check"></i> Guardar cambios</button>';
    $html .= '</div>';
    
    $html .= '</div>';
    $html .= '</div>';
    return $html;
}

/**
 * Renderizar campo de formulario (CON SELECTORES VISUALES RESTAURADOS)
 * MODIFICADO: Añadido tipo 'badge_pills', campo oculto portada_idx en galería,
 * y en 'stars' se agregó id="starSelector" y id="ratingLabel"
 */
function renderCampo($campo, $props, $datos = [])
{
    $valorRaw = isset($datos[$campo]) ? $datos[$campo] : '';
    $valorStr = aString($valorRaw);
    $valorComparar = is_array($valorRaw) ? '' : (string)$valorRaw;
    
    $required = isset($props['required']) && $props['required'] ? 'required' : '';
    $placeholder = isset($props['placeholder']) ? escapeHtml($props['placeholder']) : '';
    
    $html = '<div class="form-group">';
    $html .= '<label for="' . escapeHtml($campo) . '">' . escapeHtml($props['label']) . ($required ? ' <span class="required">*</span>' : '') . '</label>';
    
    switch ($props['tipo']) {
        case 'text':
            $html .= '<input type="text" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" class="form-control" ' . $required . ' placeholder="' . $placeholder . '" value="' . $valorStr . '" oninput="updatePreview()">';
            break;
            
        case 'textarea':
            $html .= '<textarea id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" class="form-control" rows="' . (int)($props['rows'] ?? 3) . '" ' . $required . ' oninput="updatePreview()">' . $valorStr . '</textarea>';
            break;
            
        case 'number':
            $html .= '<input type="number" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" class="form-control" ' . $required . ' min="' . (float)($props['min'] ?? 0) . '" step="' . (float)($props['step'] ?? 1) . '" value="' . $valorStr . '" oninput="updatePreview()">';
            break;
            
        case 'email':
            $html .= '<input type="email" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" class="form-control" placeholder="' . $placeholder . '" value="' . $valorStr . '" oninput="updatePreview()">';
            break;
            
        case 'select':
            $opciones = is_array($props['opciones']) ? $props['opciones'] : (isset($GLOBALS[strtoupper($props['opciones'])]) ? $GLOBALS[strtoupper($props['opciones'])] : []);
            $html .= '<select id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" class="form-control" onchange="updatePreview()">';
            foreach ($opciones as $key => $label) {
                $selected = ($valorComparar == (string)$key) ? 'selected' : '';
                $html .= '<option value="' . escapeHtml($key) . '" ' . $selected . '>' . escapeHtml($label) . '</option>';
            }
            $html .= '</select>';
            break;
            
        case 'icon_selector':
            $iconos = isset($GLOBALS['ICONOS']) ? $GLOBALS['ICONOS'] : [];
            $html .= '<div class="icon-grid" id="iconSelector">';
            foreach ($iconos as $clase => $info) {
                $active = ($valorComparar == $clase) ? 'active' : '';
                $html .= '<div class="icon-option ' . $active . '" data-value="' . escapeHtml($clase) . '" onclick="selectIcon(\'' . escapeHtml($clase) . '\')">';
                $html .= '<span class="icon-preview">' . escapeHtml($info['icon']) . '</span>';
                $html .= '<span class="icon-label">' . escapeHtml($info['label']) . '</span>';
                $html .= '</div>';
            }
            $html .= '</div>';
            $html .= '<input type="hidden" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" value="' . $valorStr . '">';
            break;
            
        case 'gradient_selector':
            $gradientes = isset($GLOBALS['GRADIENTES']) ? $GLOBALS['GRADIENTES'] : [];
            $html .= '<div class="gradient-grid" id="gradientSelector">';
            foreach ($gradientes as $clave => $info) {
                $active = ($valorComparar == $clave) ? 'active' : '';
                $colors = $info['colors'] ?? ['#1a2a3a', '#2a4a5a'];
                $html .= '<div class="gradient-option ' . $active . '" data-value="' . escapeHtml($clave) . '" onclick="selectGradient(\'' . escapeHtml($clave) . '\')">';
                $html .= '<span class="gradient-preview" style="background:linear-gradient(135deg, ' . escapeHtml($colors[0]) . ', ' . escapeHtml($colors[1]) . ');"></span>';
                $html .= '<span class="gradient-label">' . escapeHtml($info['label']) . '</span>';
                $html .= '</div>';
            }
            $html .= '</div>';
            $html .= '<input type="hidden" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" value="' . $valorStr . '">';
            break;
            
        case 'tags':
            $html .= '<div class="tag-input-container" id="tagContainer">';
            $html .= '<div id="tagList" style="display:flex; flex-wrap:wrap; gap:0.3rem;"></div>';
            $html .= '<input type="text" id="serviciosInput" class="tag-input-field" placeholder="Escribe y presiona Enter..." autocomplete="off">';
            $html .= '</div>';
            $html .= '<input type="hidden" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" value="' . $valorStr . '">';
            break;
            
        case 'gallery':
            $html .= '<input type="file" id="galeria_input" name="galeria[]" accept="image/*" multiple class="form-control" style="padding:0.5rem;">';
            $html .= '<p class="text-xs text-gray-500 mt-1">Formatos permitidos: JPG, PNG, WEBP. Tamaño máximo: 2MB por imagen.</p>';
            $html .= '<div id="uploadProgress"><div class="progress-bar" id="uploadProgressBar"></div><span class="progress-text" id="uploadProgressText">0%</span></div>';
            $html .= '<div class="galeria-preview" id="galeriaPreview"></div>';
            $html .= '<input type="hidden" name="' . escapeHtml($campo) . '_actual" id="' . escapeHtml($campo) . 'Actual" value="' . $valorStr . '">';
            // Campo oculto para portada
            $html .= '<input type="hidden" name="portada_idx" id="portadaIdx" value="0">';
            break;
            
        case 'stars':
            $valorEstrellas = is_numeric($valorRaw) ? (int)$valorRaw : 0;
            // --- AÑADIDO id="starSelector" ---
            $html .= '<div class="star-selector" id="starSelector" style="display:flex; gap:0.3rem; font-size:2.2rem; cursor:pointer; user-select:none; margin-top:0.2rem;">';
            for ($i = 1; $i <= 5; $i++) {
                $active = ($i <= $valorEstrellas) ? 'active' : '';
                $color = $active ? '#d4af37' : '#3a3535';
                $shadow = $active ? 'text-shadow:0 0 20px rgba(212,175,55,0.2);' : '';
                $html .= '<span class="star ' . ($active ? 'active' : '') . '" data-value="' . $i . '" onclick="setRating(' . $i . ')" style="color:' . $color . '; ' . $shadow . '">★</span>';
            }
            $label = ($valorEstrellas > 0) ? $valorEstrellas . ' estrella' . ($valorEstrellas > 1 ? 's' : '') : 'Selecciona';
            // --- AÑADIDO id="ratingLabel" ---
            $html .= '<span id="ratingLabel" style="font-size:0.8rem; color:#5a554f; margin-left:0.5rem;">' . $label . '</span>';
            $html .= '</div>';
            $html .= '<input type="hidden" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" value="' . $valorEstrellas . '">';
            break;
            
        case 'badge_pills':
            $badgeClasses = isset($GLOBALS['BADGE_CLASSES']) ? $GLOBALS['BADGE_CLASSES'] : [];
            $html .= '<div class="badge-pills" id="badgeClassSelector">';
            foreach ($badgeClasses as $value => $info) {
                $active = ($valorComparar == $value) ? 'active' : '';
                $html .= '<span class="pill ' . $active . '" data-value="' . escapeHtml($value) . '" style="background:' . escapeHtml($info['bg']) . '; color:' . escapeHtml($info['color']) . ';" onclick="selectBadgeClass(\'' . escapeHtml($value) . '\')">' . escapeHtml($info['label']) . '</span>';
            }
            $html .= '</div>';
            $html .= '<input type="hidden" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" value="' . $valorStr . '">';
            break;
            
        default:
            $html .= '<input type="text" id="' . escapeHtml($campo) . '" name="' . escapeHtml($campo) . '" class="form-control" value="' . $valorStr . '">';
    }
    
    $html .= '</div>';
    return $html;
}
<?php
/**
 * gifts.config.php - Configuración de la sección de Regalos
 * Adaptado al patrón globalizado (igual que hoteles)
 */
return [
    'tabla' => 'regalos',
    'nombre' => 'Regalos',
    'icono' => 'fa-gift',
    'accion' => 'gift', // para save_gift.php, delete_gift.php, etc.
    
    // Campos del formulario (ordenados por pestañas)
    'campos' => [
        // TAB 1: Información
        'titulo' => ['label' => 'Título', 'tipo' => 'text', 'required' => true],
        'categoria' => [
            'label' => 'Categoría', 
            'tipo' => 'select', 
            'required' => true,
            'opciones' => [
                'experiencias' => 'Experiencias',
                'objetos' => 'Objetos',
                'contribuciones' => 'Contribuciones'
            ]
        ],
        'precio' => ['label' => 'Precio (ej: $100)', 'tipo' => 'text'],
        'descripcion' => ['label' => 'Descripción corta', 'tipo' => 'textarea', 'rows' => 2],
        'descripcion_larga' => ['label' => 'Descripción larga', 'tipo' => 'textarea', 'rows' => 3],
        
        // TAB 2: Apariencia
        'badge' => ['label' => 'Badge (etiqueta)', 'tipo' => 'text'],
        'badge_class' => ['label' => 'Clase del Badge', 'tipo' => 'badge_pills'], // reutilizamos el selector visual
        'icon' => ['label' => 'Icono', 'tipo' => 'icon_selector'],
        'gradiente_clave' => ['label' => 'Gradiente de fondo', 'tipo' => 'gradient_selector'],
        'imagen' => ['label' => 'Imagen del regalo', 'tipo' => 'image_upload_single'], // subida de una sola imagen
        'reserved_label' => ['label' => 'Etiqueta de reservados', 'tipo' => 'text'],
        
        // TAB 3: Ubicación y contacto (opcional para regalos físicos)
        'direccion' => ['label' => 'Dirección', 'tipo' => 'text'],
        'coordenadas' => ['label' => 'Coordenadas (lat, lng)', 'tipo' => 'text'],
        'telefono' => ['label' => 'Teléfono de contacto', 'tipo' => 'text'],
        'email' => ['label' => 'Email de contacto', 'tipo' => 'email'],
        'servicios' => ['label' => 'Servicios adicionales', 'tipo' => 'tags'],
    ],
    
    // Columnas del listado (para la vista de tabla)
    'columnas_listado' => [
        'id' => ['label' => '#', 'width' => 50],
        'orden' => ['label' => 'Orden', 'width' => 50],
        'titulo' => ['label' => 'Regalo'],
        'categoria' => ['label' => 'Categoría'],
        'precio' => ['label' => 'Precio'],
        'badge' => ['label' => 'Badge'],
    ],
    
    // Estadísticas (4 tarjetas)
    'estadisticas' => [
        'total' => ['label' => 'Total regalos', 'icon' => 'fa-gift'],
        'precios' => ['label' => 'Rango de precios', 'icon' => 'fa-tag'],
        'categorias' => ['label' => 'Distribución por categoría', 'icon' => 'fa-layer-group'],
        'ultimo' => ['label' => 'Último regalo añadido', 'icon' => 'fa-clock']
    ],
    
    // Preview (para el modal)
    'preview' => [
        'template' => 'gift-card',
        'campos' => ['titulo', 'categoria', 'precio', 'descripcion', 'badge', 'icon', 'gradiente_clave', 'badge_class', 'reserved_label', 'imagen']
    ]
];
<?php
/**
 * hotels.config.php - Configuración de la sección de Hoteles
 * MODIFICADO: badge_class ahora usa 'badge_pills' en lugar de 'select'
 */
return [
    'tabla' => 'hoteles',
    'nombre' => 'Hoteles',
    'icono' => 'fa-hotel',
    'accion' => 'hotel',
    
    // Campos del formulario
    'campos' => [
        'nombre' => ['label' => 'Nombre del hotel', 'tipo' => 'text', 'required' => true],
        'ubicacion' => ['label' => 'Ubicación (ciudad)', 'tipo' => 'text'],
        'descripcion' => ['label' => 'Descripción corta', 'tipo' => 'textarea', 'rows' => 2],
        'descripcion_larga' => ['label' => 'Descripción larga', 'tipo' => 'textarea', 'rows' => 3],
        'precio_num' => ['label' => 'Precio (solo número)', 'tipo' => 'number', 'min' => 0],
        'disponibilidad_num' => ['label' => 'Disponibilidad (solo número)', 'tipo' => 'number', 'min' => 0],
        'badge' => ['label' => 'Badge (etiqueta)', 'tipo' => 'text'],
        // CAMBIO: ahora usamos 'badge_pills' en lugar de 'select'
        'badge_class' => ['label' => 'Clase del Badge', 'tipo' => 'badge_pills'],
        'icon' => ['label' => 'Icono', 'tipo' => 'icon_selector'],
        'gradiente_clave' => ['label' => 'Gradiente de fondo', 'tipo' => 'gradient_selector'],
        'puntuacion' => ['label' => 'Puntuación (estrellas)', 'tipo' => 'stars'],
        'servicios' => ['label' => 'Servicios', 'tipo' => 'tags'],
        'galeria' => ['label' => 'Galería de imágenes', 'tipo' => 'gallery'],
        'direccion' => ['label' => 'Dirección completa', 'tipo' => 'text'],
        'coordenadas' => ['label' => 'Coordenadas (lat, lng)', 'tipo' => 'text', 'pattern' => '^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$'],
        'telefono' => ['label' => 'Teléfono de contacto', 'tipo' => 'text'],
        'email' => ['label' => 'Email de contacto', 'tipo' => 'email']
    ],
    
    // Columnas del listado
    'columnas_listado' => [
        'id' => ['label' => '#', 'width' => 50],
        'orden' => ['label' => 'Orden', 'width' => 50],
        'nombre' => ['label' => 'Hotel'],
        'badge' => ['label' => 'Badge'],
        'precio' => ['label' => 'Precio'],
        'galeria' => ['label' => 'Imágenes']
    ],
    
    // Estadísticas
    'estadisticas' => [
        'total' => ['label' => 'Total hoteles', 'icon' => 'fa-hotel'],
        'precios' => ['label' => 'Rango de precios', 'icon' => 'fa-tag'],
        'distribucion' => ['label' => 'Distribución por tipo', 'icon' => 'fa-layer-group'],
        'ultimo' => ['label' => 'Último hotel añadido', 'icon' => 'fa-clock']
    ],
    
    // Preview
    'preview' => [
        'template' => 'lodging-card',
        'campos' => ['nombre', 'ubicacion', 'precio', 'puntuacion', 'disponibilidad', 'badge', 'descripcion', 'icon', 'gradiente_clave', 'badge_class', 'servicios', 'galeria']
    ]
];
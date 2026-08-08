<?php
/**
 * faq.config.php - Configuración de la sección de Preguntas Frecuentes
 * Adaptado al patrón globalizado (igual que hoteles y regalos)
 */
return [
    'tabla' => 'faq_items',
    'nombre' => 'Preguntas Frecuentes',
    'icono' => 'fa-question-circle',
    'accion' => 'faq',
    
    // Campos del formulario (ordenados por pestañas)
    'campos' => [
        // TAB 1: Información
        'pregunta' => ['label' => 'Pregunta', 'tipo' => 'text', 'required' => true],
        'respuesta' => ['label' => 'Respuesta', 'tipo' => 'quill', 'required' => true],
        
        // TAB 2: Categoría y Tags
        'categoria' => [
            'label' => 'Categoría', 
            'tipo' => 'category_pills', // Selector visual de categorías
            'required' => true,
            'opciones' => [
                'llegada' => 'Llegada',
                'clima' => 'Clima',
                'protocolo' => 'Protocolo',
                'familia' => 'Familia',
                'regalos' => 'Regalos',
                'otros' => 'Otros'
            ]
        ],
        'tags' => ['label' => 'Tags (palabras clave)', 'tipo' => 'tags'],
    ],
    
    // Columnas del listado (para la vista de tabla)
    'columnas_listado' => [
        'id' => ['label' => '#', 'width' => 50],
        'orden' => ['label' => 'Orden', 'width' => 50],
        'pregunta' => ['label' => 'Pregunta'],
        'categoria' => ['label' => 'Categoría'],
        'tags' => ['label' => 'Tags'],
    ],
    
    // Estadísticas (4 tarjetas)
    'estadisticas' => [
        'total' => ['label' => 'Total preguntas', 'icon' => 'fa-question-circle'],
        'categorias' => ['label' => 'Categorías', 'icon' => 'fa-layer-group'],
        'tags' => ['label' => 'Con tags', 'icon' => 'fa-tags'],
        'ultimo' => ['label' => 'Última pregunta', 'icon' => 'fa-clock']
    ],
    
    // Preview (para el modal)
    'preview' => [
        'template' => 'faq-item',
        'campos' => ['pregunta', 'respuesta', 'categoria', 'tags']
    ]
];
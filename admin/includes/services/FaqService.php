<?php
/**
 * FaqService.php - Servicio específico para la gestión de FAQ
 * Extiende BaseService con lógica propia de preguntas frecuentes
 */
require_once __DIR__ . '/../core/BaseService.php';

class FaqService extends BaseService
{
    public function __construct($pdo)
    {
        parent::__construct($pdo, 'faq_items', [
            'pregunta', 'respuesta', 'categoria', 'tags'
        ]);
    }

    /**
     * Sobrescribir save para manejar limpieza HTML de la respuesta
     */
    public function save($data, $files = [])
    {
        // Limpiar HTML de la respuesta (permitir etiquetas seguras)
        if (isset($data['respuesta'])) {
            $data['respuesta'] = strip_tags($data['respuesta'], '<a><strong><em><u><br><p><ul><li><blockquote><ol><span><h1><h2><h3><h4><h5><h6><div>');
        }
        
        // Limpiar tags (eliminar espacios extra)
        if (isset($data['tags'])) {
            $data['tags'] = trim(preg_replace('/\s+/', ' ', $data['tags']));
        }
        
        return parent::save($data, $files);
    }
}
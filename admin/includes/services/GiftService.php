<?php
/**
 * GiftService.php - Servicio específico para la gestión de regalos
 * Extiende BaseService con lógica propia de regalos
 */
require_once __DIR__ . '/../core/BaseService.php';

class GiftService extends BaseService
{
    public function __construct($pdo)
    {
        parent::__construct($pdo, 'regalos', [
            'titulo', 'categoria', 'precio', 'descripcion', 'descripcion_larga',
            'badge', 'badge_class', 'icon', 'gradiente_clave',
            'reserved_label', 'imagen', 'direccion', 'coordenadas',
            'telefono', 'email', 'servicios'
        ]);
        
        // Sobrescribir rutas de subida para regalos (carpeta específica)
        $this->upload_dir = '../../assets/img/regalos/';
        $this->thumb_dir = $this->upload_dir . 'thumbnails/';
    }

    /**
     * Sobrescribir save para manejar la imagen única (no galería)
     */
    public function save($data, $files = [])
    {
        // Obtener ID
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        
        // --- PROCESAR IMAGEN ÚNICA ---
        if (isset($files['imagen']) && $files['imagen']['error'] === UPLOAD_ERR_OK) {
            // Eliminar imagen anterior si existe
            if ($id > 0) {
                $old = $this->getById($id);
                if ($old && !empty($old['imagen'])) {
                    $this->eliminarArchivos([$old['imagen']]);
                }
            }
            
            // Subir nueva imagen
            $imagen_subida = $this->subirImagenUnica($files['imagen']);
            if ($imagen_subida) {
                $data['imagen'] = $imagen_subida;
            }
        } else {
            // Si no se sube nueva, mantener la existente (si es edición)
            if ($id > 0 && isset($data['imagen_actual']) && !empty($data['imagen_actual'])) {
                $data['imagen'] = $data['imagen_actual'];
            }
            unset($data['imagen_actual']);
        }
        
        // --- VALIDAR COORDENADAS ---
        if (isset($data['coordenadas']) && !empty($data['coordenadas'])) {
            if (!preg_match('/^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$/', $data['coordenadas'])) {
                return ['success' => false, 'message' => 'Formato de coordenadas inválido (usa lat, lng)'];
            }
        }
        
        // --- ELIMINAR CAMPOS AUXILIARES ---
        unset($data['imagen_actual']);
        
        // --- LLAMAR AL MÉTODO SAVE DEL PADRE ---
        return parent::save($data, $files);
    }
    
    /**
     * Subir una imagen única (no galería)
     */
    private function subirImagenUnica($file)
    {
        // Validar tipo
        $mime_real = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']);
        if (!in_array($mime_real, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
            return null;
        }
        
        // Validar tamaño
        if ($file['size'] > $this->max_file_size) {
            return null;
        }
        
        // Crear directorios
        if (!file_exists($this->upload_dir)) mkdir($this->upload_dir, 0755, true);
        if (!file_exists($this->thumb_dir)) mkdir($this->thumb_dir, 0755, true);
        
        // Generar nombre
        $extension = match($mime_real) {
            'image/jpeg' => '.jpg',
            'image/png'  => '.png',
            'image/gif'  => '.gif',
            'image/webp' => '.webp',
            default => '.jpg'
        };
        $nombre = uniqid('regalo_', true) . $extension;
        $ruta = $this->upload_dir . $nombre;
        $ruta_thumb = $this->thumb_dir . $nombre;
        
        // Mover archivo
        if (move_uploaded_file($file['tmp_name'], $ruta)) {
            // Generar thumbnail
            $this->generarThumbnail($ruta, $ruta_thumb);
            return 'assets/img/regalos/' . $nombre;
        }
        
        return null;
    }
}
<?php
/**
 * BaseService.php - Servicio base para todas las secciones
 * Proporciona métodos CRUD genéricos, manejo de imágenes, transacciones, logs
 */
abstract class BaseService
{
    protected $pdo;
    protected $tabla;
    protected $campos;
    protected $upload_dir;
    protected $thumb_dir;
    protected $max_file_size;

    public function __construct($pdo, $tabla, $campos = [])
    {
        $this->pdo = $pdo;
        $this->tabla = $tabla;
        $this->campos = $campos;
        $this->upload_dir = '../../assets/img/' . $tabla . '/';
        $this->thumb_dir = $this->upload_dir . 'thumbnails/';
        $this->max_file_size = 2 * 1024 * 1024; // 2MB
    }

    /**
     * Obtener todos los registros ordenados
     */
    public function getAll($orderBy = 'orden ASC')
    {
        $stmt = $this->pdo->query("SELECT * FROM {$this->tabla} ORDER BY {$orderBy}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener un registro por ID (SOLO los campos definidos en $this->campos + id)
     */
    public function getById($id)
    {
        // Seleccionar SOLO los campos definidos en $this->campos + id
        $camposSelect = array_merge(['id'], $this->campos);
        $camposStr = implode(', ', $camposSelect);
        $sql = "SELECT {$camposStr} FROM {$this->tabla} WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($data) {
            return $this->escapeJsonFields($data);
        }
        return null;
    }

    /**
     * Escapar solo campos de texto, preservar JSON
     */
    protected function escapeJsonFields($data)
    {
        $jsonFields = ['servicios', 'galeria', 'paleta_colores', 'horarios'];
        foreach ($data as $key => $value) {
            if (!in_array($key, $jsonFields) && is_string($value)) {
                $data[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        }
        return $data;
    }

    /**
     * Guardar registro (crear o actualizar)
     */
    public function save($data, $files = [])
    {
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        unset($data['id']);

        // FILTRAR CAMPOS: solo los definidos en $this->campos
        $datosFiltrados = [];
        foreach ($this->campos as $campo) {
            if (array_key_exists($campo, $data)) {
                $datosFiltrados[$campo] = $data[$campo];
            }
        }

        // Procesar imágenes
        $imagenes = $this->procesarImagenes($files, $datosFiltrados);

        // Sanitizar datos
        $datos = $this->sanitizar($datosFiltrados);

        // Añadir imágenes si existen
        if (!empty($imagenes)) {
            $datos['galeria'] = json_encode($imagenes);
        }

        try {
            $this->pdo->beginTransaction();

            if ($id > 0) {
                $result = $this->update($id, $datos);
                $mensaje = 'Registro actualizado correctamente';
            } else {
                $result = $this->insert($datos);
                $mensaje = 'Registro creado correctamente';
                $id = $this->pdo->lastInsertId();
            }

            if (!$result) {
                throw new Exception('Error al guardar en la base de datos');
            }

            $this->pdo->commit();
            return ['success' => true, 'message' => $mensaje, 'id' => $id];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            $this->logError($e->getMessage());
            return ['success' => false, 'message' => 'Error al guardar: ' . $e->getMessage()];
        }
    }

    /**
     * Insertar nuevo registro
     */
    protected function insert($data)
    {
        $columns = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $columnsStr = implode(', ', $columns);
        $sql = "INSERT INTO {$this->tabla} ({$columnsStr}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array_values($data));
    }

    /**
     * Actualizar registro existente
     */
    protected function update($id, $data)
    {
        $sets = [];
        $values = [];
        foreach ($data as $key => $value) {
            $sets[] = "$key = ?";
            $values[] = $value;
        }
        $values[] = $id;
        $sql = "UPDATE {$this->tabla} SET " . implode(', ', $sets) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Eliminar registro y archivos asociados
     */
    public function delete($id)
    {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("SELECT galeria FROM {$this->tabla} WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($data && !empty($data['galeria'])) {
                $this->eliminarArchivos(json_decode($data['galeria'], true));
            }

            $stmt = $this->pdo->prepare("DELETE FROM {$this->tabla} WHERE id = ?");
            $result = $stmt->execute([$id]);

            if (!$result || $stmt->rowCount() === 0) {
                throw new Exception('No se pudo eliminar el registro');
            }

            $this->pdo->commit();
            return ['success' => true, 'message' => 'Registro eliminado correctamente'];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            $this->logError($e->getMessage());
            return ['success' => false, 'message' => 'Error al eliminar: ' . $e->getMessage()];
        }
    }

    /**
     * Procesar imágenes subidas
     */
    protected function procesarImagenes($files, &$data)
    {
        if (!isset($files['galeria']) || empty($files['galeria']['name'][0])) {
            return [];
        }

        if (!file_exists($this->upload_dir)) mkdir($this->upload_dir, 0755, true);
        if (!file_exists($this->thumb_dir)) mkdir($this->thumb_dir, 0755, true);

        $imagenes = [];
        $filesData = $files['galeria'];

        for ($i = 0; $i < count($filesData['name']); $i++) {
            if ($filesData['error'][$i] !== UPLOAD_ERR_OK) continue;
            if ($filesData['size'][$i] > $this->max_file_size) continue;

            $mime_real = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $filesData['tmp_name'][$i]);
            if (!in_array($mime_real, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) continue;

            $extension = match($mime_real) {
                'image/jpeg' => '.jpg',
                'image/png'  => '.png',
                'image/gif'  => '.gif',
                'image/webp' => '.webp',
                default => '.jpg'
            };
            $nombre = uniqid($this->tabla . '_', true) . $extension;
            $ruta = $this->upload_dir . $nombre;
            $ruta_thumb = $this->thumb_dir . $nombre;

            if (move_uploaded_file($filesData['tmp_name'][$i], $ruta)) {
                $this->generarThumbnail($ruta, $ruta_thumb);
                $imagenes[] = 'assets/img/' . $this->tabla . '/' . $nombre;
            }
        }

        return $imagenes;
    }

    /**
     * Generar thumbnail con GD
     */
    protected function generarThumbnail($origen, $destino, $ancho = 150, $alto = 150)
    {
        $info = getimagesize($origen);
        if (!$info) return;
        list($origW, $origH, $tipo) = $info;

        $src = match($tipo) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($origen),
            IMAGETYPE_PNG  => imagecreatefrompng($origen),
            IMAGETYPE_GIF  => imagecreatefromgif($origen),
            IMAGETYPE_WEBP => imagecreatefromwebp($origen),
            default => null
        };
        if (!$src) return;

        $ratio = min($ancho / $origW, $alto / $origH);
        $nuevoAncho = round($origW * $ratio);
        $nuevoAlto = round($origH * $ratio);
        $thumb = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
        imagecopyresampled($thumb, $src, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $origW, $origH);

        match($tipo) {
            IMAGETYPE_JPEG => imagejpeg($thumb, $destino, 85),
            IMAGETYPE_PNG  => imagepng($thumb, $destino, 8),
            IMAGETYPE_GIF  => imagegif($thumb, $destino),
            IMAGETYPE_WEBP => imagewebp($thumb, $destino, 85)
        };
        imagedestroy($src);
        imagedestroy($thumb);
    }

    /**
     * Eliminar archivos físicos
     */
    protected function eliminarArchivos($imagenes)
    {
        if (!is_array($imagenes)) return;
        foreach ($imagenes as $ruta) {
            $archivo = '../../' . $ruta;
            if (file_exists($archivo)) unlink($archivo);
            $thumb = str_replace('/' . $this->tabla . '/', '/' . $this->tabla . '/thumbnails/', $ruta);
            $archivo_thumb = '../../' . $thumb;
            if (file_exists($archivo_thumb)) unlink($archivo_thumb);
        }
    }

    /**
     * Sanitizar datos antes de guardar
     */
    protected function sanitizar($data)
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                if (in_array($key, ['servicios', 'galeria', 'paleta_colores', 'horarios'])) {
                    continue;
                }
                $data[$key] = strip_tags(trim($value));
            }
        }
        return $data;
    }

    /**
     * Registrar error en log
     */
    protected function logError($mensaje)
    {
        $logDir = __DIR__ . '/../../logs/';
        if (!file_exists($logDir)) mkdir($logDir, 0755, true);
        $fecha = date('Y-m-d H:i:s');
        $entrada = "[$fecha] [ERROR] $mensaje" . PHP_EOL;
        file_put_contents($logDir . 'admin_errors.log', $entrada, FILE_APPEND);
    }
}
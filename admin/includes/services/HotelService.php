<?php
/**
 * HotelService.php - Servicio específico para la gestión de hoteles
 * Extiende BaseService con lógica propia de hoteles
 */
require_once __DIR__ . '/../core/BaseService.php';

class HotelService extends BaseService
{
    public function __construct($pdo)
    {
        parent::__construct($pdo, 'hoteles', [
            'nombre', 'badge', 'badge_class', 'icon', 'gradiente_clave',
            'disponibilidad', 'ubicacion', 'descripcion', 'descripcion_larga',
            'precio', 'puntuacion', 'direccion', 'coordenadas', 'servicios',
            'telefono', 'email', 'galeria', 'portada'
        ]);
    }

    /**
     * Sobrescribir save para manejar campos específicos de hoteles
     */
    public function save($data, $files = [])
    {
        // Obtener ID para saber si es edición o creación
        $id = isset($data['id']) ? (int)$data['id'] : 0;

        // --- LIMPIAR Y FORMATEAR PRECIO ---
        if (array_key_exists('precio_num', $data)) {
            $precio_raw = $data['precio_num'];
            if ($precio_raw === '' || $precio_raw === null) {
                if ($id > 0) {
                    unset($data['precio']);
                } else {
                    $data['precio'] = '';
                }
            } else {
                $precio_limpio = preg_replace('/[^0-9,.]/', '', $precio_raw);
                $precio_limpio = str_replace(',', '', $precio_limpio);
                $precio_num = floatval($precio_limpio);
                if ($precio_num > 0) {
                    $data['precio'] = 'Desde $' . number_format($precio_num, 0, '.', ',') . ' por noche';
                } else {
                    $data['precio'] = '';
                }
            }
        } else {
            if ($id > 0) {
                unset($data['precio']);
            }
        }
        unset($data['precio_num']);

        // --- LIMPIAR Y FORMATEAR DISPONIBILIDAD ---
        if (array_key_exists('disponibilidad_num', $data)) {
            $disp_raw = $data['disponibilidad_num'];
            if ($disp_raw === '' || $disp_raw === null) {
                if ($id > 0) {
                    unset($data['disponibilidad']);
                } else {
                    $data['disponibilidad'] = '';
                }
            } else {
                $disp_limpio = preg_replace('/[^0-9,.]/', '', $disp_raw);
                $disp_limpio = str_replace(',', '', $disp_limpio);
                $disp_num = intval(floatval($disp_limpio));
                $data['disponibilidad'] = $disp_num > 0 ? '⭐ ' . $disp_num . ' habitaciones disponibles' : '';
            }
        } else {
            if ($id > 0) {
                unset($data['disponibilidad']);
            }
        }
        unset($data['disponibilidad_num']);

        // --- VALIDAR COORDENADAS ---
        if (isset($data['coordenadas']) && !empty($data['coordenadas'])) {
            if (!preg_match('/^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$/', $data['coordenadas'])) {
                return ['success' => false, 'message' => 'Formato de coordenadas inválido (usa lat, lng)'];
            }
        }

        // --- PROCESAR PORTADA ---
        if (isset($data['portada_idx'])) {
            $data['portada'] = (int)$data['portada_idx'];
            unset($data['portada_idx']);
        }

        // --- ELIMINAR CAMPOS AUXILIARES ---
        unset($data['galeria_actual']);
        unset($data['imagenes_eliminar']);
        unset($data['puntuacion_num']); // <--- NUEVO: eliminar campo numérico para que no sobrescriba

        // --- LLAMAR AL MÉTODO SAVE DEL PADRE ---
        return parent::save($data, $files);
    }
}
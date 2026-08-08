<?php
/**
 * BaseController.php - Controlador base para todas las secciones
 * Maneja la lógica común de las vistas: listado, formulario, preview
 */
abstract class BaseController
{
    protected $service;
    protected $config;
    protected $seccion;

    public function __construct($service, $config, $seccion)
    {
        $this->service = $service;
        $this->config = $config;
        $this->seccion = $seccion;
    }

    /**
     * Renderizar listado de registros
     */
    public function renderListado()
    {
        $data = $this->service->getAll();
        return $this->renderPartial('listado', ['data' => $data]);
    }

    /**
     * Renderizar formulario (modal)
     */
    public function renderFormulario($id = null)
    {
        $datos = $id ? $this->service->getById($id) : [];
        return $this->renderPartial('formulario', ['datos' => $datos, 'id' => $id]);
    }

    /**
     * Renderizar estadísticas
     */
    public function renderEstadisticas()
    {
        $stats = $this->calcularEstadisticas();
        return $this->renderPartial('estadisticas', ['stats' => $stats]);
    }

    /**
     * Calcular estadísticas (debe ser implementado por cada sección)
     */
    abstract protected function calcularEstadisticas();

    /**
     * Renderizar una vista parcial
     */
    protected function renderPartial($vista, $datos = [])
    {
        // Esta función sería implementada por el sistema de vistas
        // En este caso, retornamos los datos para que la sección los use
        return $datos;
    }

    /**
     * Obtener configuración de la sección
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Obtener nombre de la sección
     */
    public function getSeccion()
    {
        return $this->seccion;
    }
}
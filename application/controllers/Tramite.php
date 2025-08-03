<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controlador de Trámites
 * 
 * Maneja la visualización y gestión de trámites disponibles para el usuario
 * según su sector y permisos asignados.
 * 
 * @author Sistema de Derivador de Inhibiciones
 * @version 1.0
 */
class Tramite extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['auth', 'url', 'layout']);
        $this->load->model(['user_model', 'tramite_model','rol_model']);
        
        // Requiere que el usuario esté autenticado
        require_login();
    }

    /**
     * Muestra la plantilla de trámite con contenido dinámico
     * 
     * Valida que el trámite exista y que el usuario tenga acceso al mismo
     * según su sector. Carga la configuración necesaria y renderiza la vista.
     * 
     * @param string|null $tramite_id ID del trámite a mostrar
     * @return void
     */
    public function show($tramite_id = null)
    {
        if (empty($tramite_id) || !is_numeric($tramite_id)) {
            show_404();
            return;
        }

        $logon = current_user_logon();
        $sector_id = current_user_sector_id();

        if (empty($sector_id)) {
            log_message('error', 'Tramite::show() - No se pudo get el sector del usuario');
            show_error('Error al get información del usuario', 500); 
            return;
        }

        $tramites = $this->tramite_model->get_tramites_usuario($logon, $sector_id);

        if (empty($tramites) || !array_key_exists($tramite_id, $tramites)) {
            show_404();
            return;
        }

        $roles = $this->user_model->get_usuario_roles();
        $tramite_data = $this->_get_tramite_data($tramite_id, $tramites);
        $distribuidor = $this->rol_model->is_distribuidor($logon, $sector_id);

        $data = [
            'title' => 'titleTramiteShow()',
            'current_page' => 'tramite',
            'current_tramite' => $tramite_id,
            'tramites' => $tramites,
            'tramite_info' => $tramite_data,
            'distribuidor' => $distribuidor,
            'roles' => $roles
        ];

        render_layout('tramites/content', $data);
    }

    /**
     * Get configuración de datos del trámite
     * 
     * Retorna la configuración específica para cada tipo de trámite,
     * incluyendo título, descripción e ícono.
     * 
     * @param string $tramite_id ID del trámite
     * @param string $tramite_name Nombre del trámite
     * @return array Configuración del trámite
     */
    private function _get_tramite_data($tramite_id, $tramite_name)
    {
        $tramite_configs = [
            'solicitud' => [
                'title' => $tramite_name,
                'description' => 'Gestión de solicitudes de inhibición',
                'icon' => 'bi-file-earmark-plus'
            ],
            'consulta' => [
                'title' => $tramite_name,
                'description' => 'Consulta del estado de trámites',
                'icon' => 'bi-search'
            ],
            'reclamo' => [
                'title' => $tramite_name,
                'description' => 'Gestión de reclamos y seguimiento',
                'icon' => 'bi-exclamation-triangle'
            ],
            'levantamiento' => [
                'title' => $tramite_name,
                'description' => 'Solicitud de levantamiento de inhibiciones',
                'icon' => 'bi-arrow-up-circle'
            ]
        ];

        return isset($tramite_configs[$tramite_id]) ? $tramite_configs[$tramite_id] : [
            'title' => $tramite_name,
            'description' => 'Gestión',
            'icon' => 'bi-file-earmark'
        ];
    }
}

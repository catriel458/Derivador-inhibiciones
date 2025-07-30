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
        $this->load->model('user_model');
        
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
        // Validar que se proporcione un ID de trámite válido
        if (empty($tramite_id) || !is_string($tramite_id)) {
            show_404();
            return;
        }

        // Get el sector del usuario actual
        $sector_id = current_user_sector_id();
        if (empty($sector_id)) {
            log_message('error', 'Tramite::show() - No se pudo get el sector del usuario');
            show_error('Error al get información del usuario', 500); 
            return;
        }

        // Get trámites disponibles para el usuario según su sector
        $available_tramites = $this->user_model->getUsuarioTramites($sector_id);
        
        // Verificar que el trámite existe y el usuario tiene acceso
        if (empty($available_tramites) || !array_key_exists($tramite_id, $available_tramites)) {
            show_404();
            return;
        }

        // Get configuraciones necesarias
        $roles = $this->_get_roles();
        $tramite_data = $this->_get_tramite_data($tramite_id, $available_tramites[$tramite_id]);

        // Preparar datos para la vista
        $data = [
            'title' => $tramite_data['title'],
            'current_page' => 'tramite',
            'current_tramite' => $tramite_id,
            'tramites' => $available_tramites,
            'tramite_info' => $tramite_data,
            'roles' => $roles
        ];

        // Renderizar la vista con el layout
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

    /**
     * @deprecated Get configuración de cajas para cada trámite
     * 
     * Retorna la configuración de las cajas de acciones disponibles
     * para cada tipo de trámite según los roles.
     * 
     * @param string $tramite_id ID del trámite
     * @param array $roles Array de roles disponibles
     * @return array Configuración de cajas
     */
    private function _get_boxes_config($tramite_id, $roles)
    {
        // Configuraciones específicas por trámite (actualmente no implementadas)
        $configs = [];
        
        // Configuración por defecto basada en roles
        return isset($configs[$tramite_id]) ? $configs[$tramite_id] : [
            [
                'title' => 'Para ' . $roles[0]['nombre'],
                'color' => '#009AAE'
            ],
            [
                'title' => 'Para ' . $roles[1]['nombre'],
                'color' => '#00B8CC'
            ],
            [
                'title' => 'Para ' . $roles[2]['nombre'],
                'color' => '#00B8CC'
            ]
        ];
    }

    /**
     * Get roles disponibles en el sistema
     * 
     * Retorna un array con los roles predefinidos del sistema.
     * En el futuro, esto debería moverse a un modelo o base de datos.
     * 
     * @return array Array de roles con id y nombre
     */
    private function _get_roles()
    {
        $roles = [
            [
                'id' => 2,
                'nombre' => 'calificar'
            ],
            [
                'id' => 3,
                'nombre' => 'volcar'
            ],
            [
                'id' => 4,
                'nombre' => 'verificar'
            ]
        ];

        return $roles;
    }

    /**
     * Muestra la tabla de documentos para un trámite específico
     * 
     * Renderiza la vista de tabla con documentos PDF de ejemplo,
     * filtros predeterminados y funcionalidad de selección.
     * 
     * @param string|null $tramite_id ID del trámite a mostrar
     * @return void
     */
    public function tabla($tramite_id = null)
    {
        // Validar que se proporcione un ID de trámite válido
        if (empty($tramite_id) || !is_string($tramite_id)) {
            show_404();
            return;
        }

        // Get el sector del usuario actual
        $sector_id = current_user_sector_id();
        if (empty($sector_id)) {
            log_message('error', 'Tramite::tabla() - No se pudo get el sector del usuario');
            show_error('Error al get información del usuario', 500);
            return;
        }

        // Get trámites disponibles para el usuario según su sector
        $available_tramites = $this->user_model->getUsuarioTramites($sector_id);
        
        // Verificar que el trámite existe y el usuario tiene acceso
        if (empty($available_tramites) || !array_key_exists($tramite_id, $available_tramites)) {
            show_404();
            return;
        }

        // Get configuraciones necesarias
        $roles = $this->_get_roles();
        $tramite_data = $this->_get_tramite_data($tramite_id, $available_tramites[$tramite_id]);

        // Preparar datos para la vista
        $data = [
            'title' => $tramite_data['title'] . ' - Documentos',
            'current_page' => 'tramite',
            'current_tramite' => $tramite_id,
            'tramites' => $available_tramites,
            'tramite_info' => $tramite_data,
            'roles' => $roles
        ];

        // Renderizar la vista con la tabla de documentos
        render_layout('tramites/tabla_documentos', $data);
    }
}

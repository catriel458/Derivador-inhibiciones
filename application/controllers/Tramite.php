<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tramite extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('auth'); // Helper de autenticacion y/o sesión
        $this->load->helper('url'); // Helper para enmascarar URI's
        $this->load->model('user_model'); // Modelo usuario
        // Session y db tienen autoload
        require_login(); // Requiero login
    }

    /**
     * Show tramite template with dynamic content
     */
    public function show($tramite_id = null)
    {
        // Get available tramites from database based on user's sector
        $sector_id = current_user_sector_id();
        $available_tramites = $this->user_model->getUsuarioTramite($sector_id);

        // Check if tramite exists and user has access
        if (!$tramite_id || !array_key_exists($tramite_id, $available_tramites)) {
            show_404();
        }

        // Get tramite configuration
        $tramite_data = $this->get_tramite_data($tramite_id, $available_tramites[$tramite_id]);
        $boxes_config = $this->get_boxes_config($tramite_id);

        $data = [
            'title' => $tramite_data['title'],
            'nombre' => current_user_name(),
            'sector' => current_user_sector(),
            'user_id' => current_user_logon(),
            'tramites' => $available_tramites,
            'current_tramite' => $tramite_id,
            'tramite_info' => $tramite_data,
            'boxes_config' => $boxes_config
        ];

        $this->load->view('templates/header');
        $this->load->view('tramites/tramite_template', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Get tramite data configuration
     */
    private function get_tramite_data($tramite_id, $tramite_name)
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
            'description' => 'Gestión de trámite',
            'icon' => 'bi-file-earmark'
        ];
    }

    /**
     * Get boxes configuration for each tramite
     */
    private function get_boxes_config($tramite_id)
    {
        $configs = [
            'solicitud' => [
                [
                    'title' => 'Nueva Solicitud',
                    'icon' => 'bi-plus-circle',
                    'color' => '#009AAE'
                ],
                [
                    'title' => 'Mis Solicitudes',
                    'icon' => 'bi-list-ul',
                    'color' => '#00B8CC'
                ],
                [
                    'title' => 'Reportes',
                    'icon' => 'bi-graph-up',
                    'color' => '#007A8A'
                ]
            ],
            'consulta' => [
                [
                    'title' => 'Buscar Trámite',
                    'icon' => 'bi-search',
                    'color' => '#009AAE'
                ],
                [
                    'title' => 'Consultas Recientes',
                    'icon' => 'bi-clock-history',
                    'color' => '#00B8CC'
                ],
                [
                    'title' => 'Estado Masivo',
                    'icon' => 'bi-table',
                    'color' => '#007A8A'
                ]
            ],
            'reclamo' => [
                [
                    'title' => 'Nuevo Reclamo',
                    'icon' => 'bi-exclamation-triangle',
                    'color' => '#009AAE'
                ],
                [
                    'title' => 'Mis Reclamos',
                    'icon' => 'bi-folder',
                    'color' => '#00B8CC'
                ],
                [
                    'title' => 'Seguimiento',
                    'icon' => 'bi-eye',
                    'color' => '#007A8A'
                ]
            ],
            'levantamiento' => [
                [
                    'title' => 'Solicitar Levantamiento',
                    'icon' => 'bi-arrow-up-circle',
                    'color' => '#009AAE'
                ],
                [
                    'title' => 'Mis Levantamientos',
                    'icon' => 'bi-check-circle',
                    'color' => '#00B8CC'
                ],
                [
                    'title' => 'Historial',
                    'icon' => 'bi-archive',
                    'color' => '#007A8A'
                ]
            ]
        ];

        return isset($configs[$tramite_id]) ? $configs[$tramite_id] : [
            [
                'title' => 'Acción 1',
                'icon' => 'bi-circle',
                'color' => '#009AAE'
            ],
            [
                'title' => 'Acción 2',
                'icon' => 'bi-circle',
                'color' => '#00B8CC'
            ],
            [
                'title' => 'Acción 3',
                'icon' => 'bi-circle',
                'color' => '#007A8A'
            ]
        ];
    }
}

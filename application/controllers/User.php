<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['auth', 'url']);
        $this->load->model(array(
            'user_model' => 'usuarios',
            'documento_model' => 'documentos',
            'tramite_model' => 'tramites',
            'rol_model' => 'roles',
        ));
        require_login();
    }

    /**
     * Dashboard homepage
     */
		public function index() 
		{ 
			$layout_data = $this->_build_layout();

			$data = [ 
				'title' => 'Inicio', 
				'current_page' => 'dashboard', 
				'current_tramite' => null, 
				'is_distribuidor' => $layout_data->is_distribuidor,
				'is_admin' => $layout_data->is_admin,
				'tramites' => $layout_data->tramites, 
				'roles' => $layout_data->roles 
			];

			render_layout('dashboard/content', $data); 
		}

    /**
     * Handle distribuidor view
     */
    public function distribuidor()
    {
        $documentos = $this->documentos->get_documentos_from_folder();

        $layout_data = $this->_build_layout();

        $data = [
            'title' => 'Inicio',
            'current_page' => 'distribuidores',
            'current_tramite' => null,
            'is_distribuidor' => $layout_data->is_distribuidor,
            'is_admin' => $layout_data->is_admin,
            'tramites' => $layout_data->tramites,
            'roles' => $layout_data->roles,
            'documentos' => $documentos
        ];

        render_layout('dashboard/distribuidores', $data);
    }

    /**
     * Buildea datos comunes al layout de la aplicación
     */
    private function _build_layout()
    {
        $logon = $this->session->logon;
        $sector_id = $this->session->sector_id;
        $tramites = $this->tramites->get_tramites_usuario($logon, $sector_id);
        $roles = $this->roles->get_roles_usuario($logon, $sector_id);

        // Roles especiales
        foreach($roles as $key => $rol) {
            if ($rol->nombre == 'admin') {
                $admin = $rol;
                unset($roles[$key]);
                continue;
            }

            if ($rol->nombre == 'Distribuidor') {
                $distribuidor = $rol;
                unset($roles[$key]);
                continue;
            }
        }

        return (object) array(
            'logon' => $logon,
            'sector_id' => $sector_id,
            'roles' => $roles,
            'distribuidor' => $distribuidor ?? null,
            'admin' => $admin ?? null,
            'tramites' => $tramites,
            'is_distribuidor' => is_distribuidor(),
            'is_admin' => is_admin()
        );
    }
}
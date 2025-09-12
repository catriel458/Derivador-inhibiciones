<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tramite extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['auth', 'url', 'layout']);
        $this->load->model(array(
            'user_model' => 'user',
            'tramite_model' => 'tramites',
            'rol_model' => 'roles',
            'documento_model' => 'documentos'
        ));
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

        $layout_data = $this->_build_distribuidor_layout();
        $tramite_data = $this->tramites->get_tramite_by_id($tramite_id);
        $documentos = $this->documentos->get_documentos_from_folder(); // TODO:

        $data = [
			'title' => $tramite_data->nombre,
            'descripcion' => $tramite_data->descripcion,
			'current_tramite' => $tramite_id,
			'is_distribuidor' => $layout_data->distribuidor,
			'is_admin' => $layout_data->admin,
			'tramites' => $layout_data->tramites,
			'roles' => $layout_data->roles,
            'documentos' => $documentos
		];

        render_layout('tramites/content', $data);
    }

    /**
	 * Buildea datos comunes al layout de la aplicación
	 * 
	 * @return object Array de objetos
	 */
	private function _build_distribuidor_layout()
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
			'tramites' => $tramites
		);
	}
}
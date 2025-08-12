<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
		$this->load->helper(['auth', 'url']); // Helper de autenticacion y url
        $this->load->model(array(
			'user_model' => 'usuarios',
			'documento_model' => 'documentos', // Aliases
			'tramite_model' => 'tramites',
			'rol_model' => 'roles',
		));
		// Session y db tienen autoload
        require_login(); // Requiero login
    }

	/**
	 * Dashboard home page
	 */
	public function index()
	{
		$layout_data = $this->_build_layout();

		$data = [
			'title' => 'Inicio',
			'current_page' => 'dashboard',
			'current_tramite' => null,
			'distribuidor' => $layout_data->distribuidor,
			'tramites' => $layout_data->tramites,
			'logon' => $layout_data->logon,
			'sector_id' => $layout_data->sector_id
		];
        
        render_layout('dashboard/content', $data);
	}

	/**
	 * Handle distribuidor view
	 * 
	 */
	public function distribuidor()
	{
		$logon = current_user_logon();
		$sector_id = current_user_sector_id();
		$tramites = $this->tramites->get_tramites_usuario($logon, $sector_id);
		$distribuidor = $this->roles->is_distribuidor($logon, $sector_id);
		$documentos = $this->documentos->get_documentos_from_folder();

		$data = [
			'title' => 'Distribuir',
			'current_page' => 'distribuidores',
			'current_tramite' => 'id de tramite',
			'distribuidor' => $distribuidor,
			'tramites' => $tramites,
			'documentos' => $documentos
		];
        
        render_layout('tramites/distribuidor_content', $data);
	}

	/**
	 * Buildea datos comunes al layout de la aplicación
	 * 
	 * @return object Objeto con tramites, current_tramite, roles
	 */
	private function _build_layout()
	{
		$logon = current_user_logon();
		$sector_id = current_user_sector_id();
		$distribuidor = $this->roles->is_distribuidor($logon, $sector_id);
		$tramites = $this->tramites->get_tramites_usuario($logon, $sector_id);
		$roles = $this->roles->get_roles_usuario($logon, $sector_id);

		return (object) array(
			'logon' => $logon,
			'sector_id' => $sector_id,
			'distribuidor' => $distribuidor,
			'tramites' => $tramites,
			'roles' => $roles
		);
	}

}

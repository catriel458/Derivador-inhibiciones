<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
		$this->load->helper(['auth', 'url']); // Helper de autenticacion y/o sesión
		$this->load->model(['user_model','documento_model', 'tramite_model','rol_model']); // Modelox usuario
        // Session y db tienen autoload
        require_login(); // Requiero login
    }

	/**
	 * Dashboard home page
	 */
	public function index()
	{
		$logon = current_user_logon();
		$sector_id = current_user_sector_id();
		$distribuidor = $this->rol_model->is_distribuidor($logon, $sector_id);
		$tramites = $this->tramite_model->get_tramites_usuario($logon, $sector_id);
		$documentos = $this->documento_model->get_documentos_from_folder();

		$data = [
			'title' => 'Inicio',
			'current_page' => 'dashboard',
			'current_tramite' => null,
			'distribuidor' => $distribuidor,
			'tramites' => $tramites,
			'documentos' => $documentos,
			'logon' => $logon,
			'sector_id' => $sector_id
		];
        
        render_layout('dashboard/content', $data);
	}

	/**
	 * Handle tramite pages
	 * 
	 * @param int|null $tramite_id Tramite ID
	 */
	public function tramites($tramite_id = null)
	{
		$logon = current_user_logon();
		$sector_id = current_user_sector_id();
		$tramites = $this->tramite_model->get_tramites_usuario($logon, $sector_id);

		if (!$tramite_id || !array_key_exists($tramite_id, $tramites)) {
			show_404();
		}

		$data = [
			'title' => 'titleUser',
			'current_page' => 'tramite',
			'current_tramite' => $tramite_id,
			'tramites' => $tramites,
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
		$tramites = $this->tramite_model->get_tramites_usuario($logon, $sector_id);
		$distribuidor = $this->rol_model->is_distribuidor($logon, $sector_id);
		$documentos = $this->documento_model->get_documentos_from_folder();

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

}

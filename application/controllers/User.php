<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
		$this->load->helper(['auth', 'url']); // Helper de autenticacion y/o sesión
		$this->load->model(['user_model','documento_model']); // Modelox usuario
        // Session y db tienen autoload
        require_login(); // Requiero login
    }

	/**
	 * Dashboard home page
	 */
	public function index()
	{
        // Get tramites from database based on user's sector
		$sector_id = current_user_sector_id();
		$tramites = $this->user_model->getUsuarioTramites($sector_id);
		$documentos = $this->documento_model->get_documentos_from_folder();

		$data = [
			'title' => 'Inicio',
			'current_page' => 'dashboard',
			'current_tramite' => null,
			'tramites' => $tramites,
			'documentos' => $documentos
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
		// Get available tramites from database based on user's sector
		$sector_id = current_user_sector_id();
		$tramites = $this->user_model->getUsuarioTramites($sector_id);

		// Check if tramite exists
		if (!$tramite_id || !array_key_exists($tramite_id, $tramites)) {
			show_404();
		}

		$data = [
			'title' => $tramites[$tramite_id],
			'current_page' => 'tramite',
			'current_tramite' => $tramite_id,
			'tramites' => $tramites
		];
        
        render_layout('dashboard/content', $data);
	}

}

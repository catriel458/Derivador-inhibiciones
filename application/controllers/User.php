<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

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
	 * User dashboard
	 */
	public function index()
	{
		$data['title'] = 'Inicio';
		$data['nombre'] = current_user_name();
		$data['sector'] = current_user_sector();
		$data['user_id'] = current_user_logon();
        
        // Get tramites from database based on user's sector
		$sector_id = current_user_sector_id();
		$data['tramites'] = $this->user_model->getUsuarioTramite($sector_id);
		
		$data['current_tramite'] = null; // No tramite selected on main dashboard
        
        $this->load->view('templates/header');
        $this->load->view('dashboard/user_dashboard', $data);
        $this->load->view('templates/footer');
	}

	/**
	 * Handle tramite-specific pages
	 */
	public function tramites($tramite_id = null)
	{
		// Get available tramites from database based on user's sector
		$sector_id = current_user_sector_id();
		$tramites = $this->user_model->getUsuarioTramite($sector_id);

		// Check if tramite exists
		if (!$tramite_id || !array_key_exists($tramite_id, $tramites)) {
			show_404();
		}

		$data['title'] = $tramites[$tramite_id];
		$data['nombre'] = current_user_name();
		$data['sector'] = current_user_sector();
		$data['user_id'] = current_user_logon();
		$data['tramites'] = $tramites;
		$data['current_tramite'] = $tramite_id;
        
        $this->load->view('templates/header');
        $this->load->view('dashboard/user_dashboard', $data);
        $this->load->view('templates/footer');
	}

}

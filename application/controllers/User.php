<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
		$this->load->helper('auth'); // Helper de autenticacion y/o sesión
		$this->load->helper('url'); // Helper para enmascarar URI's
		$this->load->model('user_model'); // Modelo usuario
        require_login(); // Requiero login
    }

	/**
	 * User dashboard
	 */
	public function index()
	{
		$data['title'] = 'Titulo';
		$data['nombre'] = current_user_name();
		$data['entorno'] = current_user_roles();
		$data['user_id'] = current_user_logon();
        
        // Get sector y tramites
		$data['sector'] = $this->user_model->getSector();
		$data['tramites'] = $this->user_model->getUsuarioTramites();
        
        $this->load->view('templates/header');
        $this->load->view('dashboard/user_dashboard', $data);
        $this->load->view('templates/footer');
	}
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sectores extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
		$this->load->helper('auth'); // Helper de autenticacion y/o sesión
		$this->load->helper('url'); // Helper para enmascarar URI's
		$this->load->model('user_model'); // Modelo usuario
        // Session y db tienen autoload
        require_login(); // Requiero login
    }
}
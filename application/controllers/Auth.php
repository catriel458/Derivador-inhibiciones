<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    /**
     * Default login page
     */
    public function index()
    {
        // If already logged in, redirect to appropriate dashboard
        if ($this->session->userdata('logged_in')) {
            redirect($this->_get_dashboard_url());
        }
        
        $this->load->view('templates/header');
        $this->load->view('auth/login');
        $this->load->view('templates/footer');
    }

    /**
     * Process login form
     */
    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header');
            $this->load->view('auth/login');
            $this->session->set_flashdata('error', 'Error al ingresar');
            $this->load->view('templates/footer');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            // $user = $this->user_model->ldap_login($username, $password);
            $user = $this->user_model->no_login(); //TODO passthru
            
            if ($user) {
                // Set session data
                $session_data = array(
                    'logon' => $user['logon'],
                    'nombre' => $user['nombre'],
                    'apellido' => $user['apellido'],
                    'entorno' => $user['entorno'],
                    'logged_in' => TRUE
                );
                
                $this->session->set_userdata($session_data);
                
                // Redirect to appropriate dashboard
                redirect($this->_get_dashboard_url());
                // print_r('login succeeded');
            } else {
                $this->session->set_flashdata('error', 'Invalid username or password');
                redirect('auth');
            }
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        // Unset user session data
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('role_id');
        $this->session->unset_userdata('logged_in');
        
        $this->session->set_flashdata('success', 'Ha cerrado sesión con éxito');
        redirect('auth');
    }

    /**
     * Obtiene URL del panel principal dependiendo de si sea admin o usuario
     * 
     * @return string Dashboard URL
     */
    private function _get_dashboard_url()
    {
        $role_id = $this->session->userdata('role_id');
        
        if ($role_id == 1) { // Admin
            return 'admin';
        } else { // User
            return 'user';
        }
    }

    /**
     * Checkea que el usuario esté logueado
     * 
     * @return bool TRUE si lo está, FALSE en cualquier otro caso
     */
    public function is_logged_in()
    {
        return $this->session->userdata('logged_in') === TRUE;
    }

    /**
     * Check if user has admin role
     * 
     * @return bool True if admin, false otherwise
     */
    public function is_admin() {
        return $this->session->userdata('role_id') == 1;
    }
}

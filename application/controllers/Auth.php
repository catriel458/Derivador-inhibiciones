<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('user_model','sector_model'));
        $this->load->helper('url');
        $this->load->library('form_validation');
        // Session y db tienen autoload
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

        $data['sectores'] = $this->sector_model->getSectores();
        
        $this->load->view('templates/header');
        $this->load->view('auth/login', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Process login form
     */
    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('sector', 'Sector', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'No se pudo validar');
            redirect('auth');
            return;
        } else {
            $logon = strtoupper($this->input->post('username'));
            $password = $this->input->post('password');
            $sector_id = $this->input->post('sector');
            
            try {
                $user_data = $this->user_model->getUsuarioValido($logon);

                if (!$user_data) {
                    $this->session->set_flashdata('error', 'Usuario no encontrado en el sistema.');
                    redirect('auth');
                    return;
                }

                $valido_sector = $this->sector_model->has_sector($logon,$sector_id);

                if (!$valido_sector) {
                    $this->session->set_flashdata('error', 'El usuario no tiene permisos para ingresar al sector seleccionado');
                    redirect('auth');
                    return;
                }

                if ($this->ldap_login($logon, $password)) {

                    $session_data = array(
                        'logon' => $user_data->logon,
                        'nombre' => $user_data->nombre,
                        'apellido' => $user_data->apellido,
                        'sector_id' => $valido_sector->sector_id,
                        'logged_in' => TRUE
                    );
                    
                    $this->session->set_userdata($session_data);
                    
                    // Update last login timestamp
                    $this->User_model->update_last_login($user_data->id);
                    
                    $this->session->set_flashdata('success', 'Bienvenido al sistema.');
                    redirect('dashboard'); // Adjust redirect URL as needed
                    
                } else {
                    $this->session->set_flashdata('error', 'Credenciales LDAP incorrectas.');
                    redirect('auth');
                }
            } catch (Exception $err) {
                log_message('error', 'Login error: ' . $err->getMessage());
                $this->session->set_flashdata('error', 'Error interno del sistema. Intente nuevamente.');
                redirect('auth');
            }
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Ha cerrado sesión correctamente.');
        redirect('auth');
    }

    /**
     * LDAP authentication method
     * 
     * @param string $user Username
     * @param string $pass Password
     * @return bool Authentication result
     */
    private function ldap_login($logon, $pass)
    {
        try {
            $ds = ldap_connect('ldapmaster');
            
            if (!$ds) {
                log_message('error', 'LDAP server connection failed');
                return FALSE;
            }

            ldap_set_option($ds, LDAP_OPT_PROTOCOL_VERSION, 3);
            ldap_set_option($ds, LDAP_OPT_NETWORK_TIMEOUT, 10); // Timeout
            
            $ldap_uri = 'dc=rpba,dc=gov,dc=ar';
            $ldap_uid = 'uid=' . $logon;
            $ldap_filter = array('dn');
            
            $user_search = ldap_search($ds, $ldap_uri, $ldap_uid, $ldap_filter);
            
            if (!$user_search) {
                log_message('error', 'LDAP search failed for user: ' . $logon);
                ldap_close($ds);
                return FALSE;
            }
            
            $user_res = ldap_get_entries($ds, $user_search);
            
            if ($user_res['count'] == 0) {
                log_message('info', 'LDAP user not found: ' . $logon);
                ldap_close($ds);
                return FALSE;
            }
            
            $dn = $user_res[0]['dn'];
            $bind_result = ldap_bind($ds, $dn, $pass);
            
            ldap_close($ds);
            
            return $bind_result;
            
        } catch (Exception $e) {
            log_message('error', 'LDAP authentication error: ' . $e->getMessage());
            return FALSE;
        }
    }

    /**
     * No LDAP
     * 
     * Salta login con contraseña y solo valida usuario en base.
     * Desarrollo only!
     */
    private function no_ldap()
    {
        $session_data = array(
            'logon' => 'LP2076',
            'nombre' => 'Bruno',
            'apellido' => 'Mariani',
            'sector_id' => 1,
            'logged_in' => TRUE
        );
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
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array(
            'user_model' => 'user',
            'sector_model' => 'sector'
        ));
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    /**
     * Pagina login, por defecto
     */
    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('user');
        }

        $data['sectores'] = $this->sector->get_listado_sectores();
        
        $this->load->view('templates/header');
        $this->load->view('auth/login', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Process login form
     */
    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('sector', 'Sector', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Error de formato en los datos ingresados. Reintente');
            redirect('auth');
            return;
        } else {
            $logon = $this->input->post('username');
            $password = $this->input->post('password');
            $sector_id = $this->input->post('sector');
            
            try {
                $user_data = $this->user->get_usuario_valido($logon);

                if (!$user_data) {
                    $this->session->set_flashdata('error', 'El usuario imgresado no se encuentra registrado en el sistema.');
                    redirect('auth');
                    return;
                }

                $valido_sector = $this->sector->has_sector($logon,$sector_id);

                if (!$valido_sector) {
                    $this->session->set_flashdata('error', 'El usuario ingresado no posee permisos para el sector seleccionado');
                    redirect('auth');
                    return;
                }

                if ($this->no_ldap($logon, $password)) { // TODO: Reemplazar por ldap_login()

                    $session_data = array(
                        'logon' => $user_data->logon,
                        'nombre' => $user_data->nombre,
                        'apellido' => $user_data->apellido,
                        'sector_id' => $sector_id,
                        'logged_in' => TRUE
                    );

                    $this->session->set_userdata($session_data);
                    $this->user->update_last_login($user_data->logon);

                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Error en LDAP');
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
     * Logout user, destruye session
     */
    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Ha cerrado sesión correctamente.');
        redirect('auth');
    }

    /**
     * Cambia entorno con sesión iniciada
     */
    public function cambiar_entorno()
    {
        print_r('F');
    }

    /**
     * LDAP Auth
     * 
     * Valida credenciales en servidor LDAP.
     * Heredado de validausuario.php (poseidon).
     * 
     * @param string $user Username
     * @param string $pass Password
     * @return bool TRUE si pasó, FALSE en cualquier otro caso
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
     * Salta login
     * @todo Desarrollo only!
     */
    private function no_ldap($user,$pass)
    {
        $session_data = array(
            'logon' => 'lp2076',
            'nombre' => 'Bruno',
            'apellido' => 'Mariani',
            'sector_id' => 1,
            'logged_in' => TRUE
        );

        return $session_data;
    }

    /**
     * @deprecated Checkea que el usuario esté logueado
     * 
     * @return bool TRUE si lo está, FALSE en cualquier otro caso
     */
    public function is_logged_in()
    {
        return $this->session->userdata('logged_in') === TRUE;
    }
}

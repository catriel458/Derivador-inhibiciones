<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    public function __construct() {
        $this->load->database();
    }

    /**
     * Get sectores
     */
    public function getSector() {
        $this->db->get('sectores');
        return array('Medidas Cautelares', 'Cesiones', 'Certificaciones');
    }

    /**
     * Get tramites
     */
    public function getUsuarioTramites($usuario, $sector) {
        $this->db->get('usuario_tramites');
        $array = array('sector_id' => $sector, 'usuario_id' => $usuario);
        $this->db->where($array);
        return array('Trabas', 'Movimientos', 'Levantamientos', 'Otros');
    }

    /**
     * Login tablas y LDAP
     */
    

    /**
     * Passthru login - test
     */
    public function no_login() {
        $user = array(
            'nombre' => 'Bruno',
            'apellido' => 'Mariani',
            'logon' => 'LP2076',
            'entorno' => array(
                1 => 'cesiones',
                2 => 'certificados'
            ),
            'rol' => array(
                'derivador' => TRUE,
                'calificador' => TRUE
            )
        );

        return $user; //PASSTHRU
    }

    /**
     * Login LDAP - Heredado de validausuario.php
     * 
     * @return bool TRUE si se pudo validar, FALSE en caso contrario
     */
    public function ldap_login($user, $pass) {
        $ds = ldap_connect('ldapmaster');
        ldap_set_option($ds, LDAP_OPT_PROTOCOL_VERSION, 3);
        $ldap_uri = 'dc=rpba,dc=gov,dc=ar';
        $ldap_uid = 'uid=' . $user;
        $ldap_filter = array('dn');
        $user_search = ldap_search($ds, $ldap_uri, $ldap_uid, $ldap_filter);
        $user_res = ldap_get_entries($ds, $user_search);
        $dn = $user_res[0]['dn'];
        return ldap_bind($ds, $dn, $pass);
    }
}
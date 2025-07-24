<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tramite_model extends CI_Model {

    /**
     * Get tramites por usuario
     * @return array trámites asignados por usuario y sector
     */
    public function get_tramites_usuario($user,$sector)
    {
        $this->db->get('usuario_tramites');
    }
}
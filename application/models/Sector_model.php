<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sector_model extends CI_Model {

    private $table = 'sectores';
    private $usuario_roles_table = 'usuario_roles';
    
    public function __construct() {
        parent::__construct(); 
        $this->load->database();
    }

    /**
     * Get listado de todos los sectores activos y/o habilitados
     * 
     * @param string $logon Logon del usuario, opcional para traer sectores habilitados
     * @return array Array asociativo con claves 'id' y 'nombre'
     */
    public function get_listado_sectores($logon = null)
    {
        $this->db->select('s.id, s.nombre, s.descripcion');
        $this->db->from($this->table . ' s');

        if ($logon != null) {
            $this->db->join($this->usuario_roles_table . ' ur', 'ur.sector_id = s.id');
            $this->db->distinct('ur');
            $this->db->where('');
        }

        $this->db->where('s.activo', TRUE);
        $this->db->order_by('s.id', 'ASC');

        $query = $this->db->get();

        if ($query === FALSE) {
            log_message('error', 'Error al obtener listado de sectores disponibles');
            return array();
        }

        return $query->result_array();
    }

    /**
     * Verificar si el usuario tiene permisos al sector
     * 
     * @param string $logon Logon de usuario
     * @param int $sector Sector a validar
     * @return int|bool $sector_id si tiene permiso, FALSE en caso contrario
     */
    public function has_sector($logon, $sector_id)
    {
        $this->db->select('ur.usuario_id, ur.rol_id, ur.sector_id');
        $this->db->from($this->usuario_roles_table . ' ur');
        $this->db->where(array(
            'ur.usuario_id' => $logon,
            'ur.sector_id' => $sector_id,
            'ur.activo' => TRUE
        ));

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sector_model extends CI_Model {

    private $table = 'sectores';
    private $usuario_roles_table = 'usuario_roles';
    
    public function __construct() {
        parent::__construct(); 
        // Session y db tienen autoload
    }

    /**
     * Get listado de todos los sectores activos
     * 
     * @return array Array asociativo con claves 'id' y 'nombre'
     */
    public function get_listado_sectores()
    {
        $this->db->select('id, nombre');
        $this->db->from($this->table);
        $this->db->where('activo', TRUE);
        $this->db->order_by('id', 'ASC');
        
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
        $this->db->select('us.usuario_id, us.rol_id, us.sector_id');
        $this->db->from($this->usuario_roles_table . ' us');
        $this->db->where(array(
            'us.usuario_id' => $logon,
            'us.sector_id' => $sector_id,
            'us.activo' => TRUE
        ));

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }
}
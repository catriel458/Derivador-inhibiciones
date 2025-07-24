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
     * Get all active sectors ordered by ID
     * 
     * Retrieves all records from the sectors table where 'activo' is true,
     * returning only 'id' and 'nombre' fields ordered by 'id' ascending.
     * 
     * @return array Array asociativo con claves 'id' y 'nombre'
     * @throws Database_exception Cuando falla la conexion a la bd
     * 
     * @example
     * $sectores = $this->Sector_model->getSectores();
     * foreach ($sectores as $sector) {
     *     echo $sector['id'] . ' - ' . $sector['nombre'];
     * }
     */
    public function getSectores()
    {
        $this->db->select('id, nombre');
        $this->db->from($this->table);
        $this->db->where('activo', TRUE);
        $this->db->order_by('id', 'ASC');
        
        $query = $this->db->get();
        
        if ($query === FALSE) {
            log_message('error', 'Database query failed in getSectores() method');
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
    public function has_sector($logon, $sector)
    {
        $this->db->select('us.usuario_id, us.rol_id, us.sector_id');
        $this->db->from($this->usuario_roles_table . ' us');
        $this->db->where(array(
            'us.usuario_id' => $logon,
            'us.sector_id' => $sector,
            'us.activo' => TRUE
        ));

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result()->sector_id;
        } else {
            return false;
        }
    }
}
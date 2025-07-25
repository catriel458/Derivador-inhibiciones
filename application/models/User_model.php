<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'usuarios';
    private $tramites_table = 'tramites';
    private $usuario_tramites_table = 'usuario_tramites';
    
    public function __construct() {
        parent::__construct(); 
        // Session y db tienen autoload
    }

    /**
     * Get datos de usuario válido (en base) por Logon.
     * 
     * No valida password
     * 
     * @param string $logon Nombre de usuario
     * @return object|false Datos de usuario o falso si no existe
     */
    public function getUsuarioValido($logon)
    {
        $this->db->where('logon', $logon);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() == 1) {
            return $query->row();
        }
        
        return FALSE;
    }

    /**
     * Get tramites disponibles para el usuario por sector
     * 
     * @param int $sector_id ID del sector
     * @return array Asociativo con tramite_id como clave y nombre como valor
     */
    public function getUsuarioTramite($sector_id)
    {
        $logon = current_user_logon(); // Get current user's logon
        
        // Validate input parameters
        if (empty($logon) || empty($sector_id)) {
            return array();
        }
        
        // First, get the user ID from the usuarios table using logon
        $this->db->select('logon');
        $this->db->where('logon', $logon);
        $user_query = $this->db->get($this->table);
        
        if ($user_query->num_rows() == 0) {
            return array(); // User not found
        }
        
        $user_id = $user_query->row()->logon;
        
        // Build query using CodeIgniter Query Builder with proper joins
        $this->db->select('ut.usuario_id, ut.tramite_id, t.nombre as tramite_nombre, ut.sector_id, s.nombre as sector_nombre');
        $this->db->from($this->usuario_tramites_table . ' ut');
        $this->db->join($this->tramites_table . ' t', 'ut.tramite_id = t.id', 'inner');
        $this->db->join('sectores s', 'ut.sector_id = s.id', 'inner');
        $this->db->where('ut.usuario_id', $user_id); // Use the actual user ID from database
        $this->db->where('ut.sector_id', $sector_id);
        $this->db->order_by('t.nombre', 'ASC'); // Order tramites alphabetically
        
        $query = $this->db->get();
        
        $result = array();
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $result[$row->tramite_id] = $row->tramite_nombre;
            }
        }

        return $result;
    }

    /**
     * Get roles habilitados para un usuario
     * 
     * @param string $logon Logon de usuario
     * @return array Array asociativo con claves $rol_id y $nombre_rol
     */
    public function getUsuarioRoles($logon)
    {

    }

    /**
     * Actualiza la fecha de ultimo ingreso del usuario
     * 
     * @param string $logon Logon de usuario
     * @return bool TRUE si se pudo actualizar, FALSE en caso contrario
     */
    public function updateLastLogin($logon)
    {
        if (empty($logon)) {
            log_message('error', 'User_model::updateLastLogin() - Empty logon provided');
            return false;
        }
        
        // Prepare update data with current timestamp
        $update_data = array(
            'ultimo_ingreso' => date('Y-m-d H:i:s')
        );
        
        // Update the user's last login timestamp
        $this->db->where('logon', $logon);
        $this->db->update($this->table, $update_data);
        
        // Check if update was successful
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'User_model::updateLastLogin() - Failed to update last login for user: ' . $logon);
            return false;
        }
    }
}

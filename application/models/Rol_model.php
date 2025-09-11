<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Trámite
 * 
 * Maneja las operaciones relacionadas con trámites del sistema,
 * incluyendo consultas, asignaciones y gestión de estados.
 * 
 * @author Sistema de Derivador de Inhibiciones
 * @version 1.0
 */
class Rol_model extends CI_Model {

    private $table = 'roles';
    private $usuario_roles_table = 'usuario_roles';

    public function __construct() 
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get roles habilitados para un usuario
     * 
     * @param string $logon User ID
     * @param int $sector_id ID de sector.
     * @return object Array de objetos con ID y nombre de cada rol
     */
    public function get_roles_usuario($logon, $sector_id)
    {
        $this->db->select('r.id, r.nombre, r.descripcion');
        $this->db->from($this->table . ' r');
        $this->db->join($this->usuario_roles_table . ' ur', 'r.id = ur.rol_id', 'inner');
        $this->db->where(array(
            'ur.usuario_id' => $logon,
            'ur.sector_id' => $sector_id
        ));
        $this->db->order_by('r.id', 'asc');

        $query = $this->db->get();

        if($query->num_rows() > 0) {
            return $query->result();
        }

        return false;
    }

    /**
     * Verifica que el usuario ingresado sea o no distribuidor
     * 
     * @param string $logon User ID
     * @param int|null $sector_id ID de sector. NULL es solo para distribuidores
     * @return true|false Retorna TRUE o FALSE
     */
    public function is_distribuidor($logon, $sector_id = null)
    {
        $this->db->select('ur.rol_id, r.id, r.nombre, r.descripcion');
        $this->db->from($this->table . ' r');
        $this->db->join($this->usuario_roles_table . ' ur', 'r.id = ur.rol_id', 'inner');
        $this->db->where(array(
            'ur.usuario_id' => $logon,
            'ur.sector_id' => $sector_id,
            'r.nombre' => 'Distribuidor'
        ));

        $query = $this->db->get();

        if($query->num_rows() > 0) {
            return true;
        }

        return false;
    }
}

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
class Tramite_model extends CI_Model {

    private $table = 'tramites';
    private $usuario_tramites_table = 'usuario_tramites';
    
    public function __construct() 
    {
        parent::__construct(); 
    }

    /**
     * Get trámites asignados por usuario y sector
     * 
     * Obtiene los trámites asignados a un usuario específico
     * dentro de un sector determinado.
     * 
     * @param string $user_id ID del usuario
     * @param int $sector_id ID del sector
     * @return array Array de trámites asignados
     */
    public function get_tramites_usuario($user_id, $sector_id)
    {
        // Validar parámetros de entrada
        if (empty($user_id) || empty($sector_id)) {
            return [];
        }
        
        // Construir consulta con joins
        $this->db->select('ut.*, t.nombre as tramite_nombre, t.descripcion');
        $this->db->from($this->usuario_tramites_table . ' ut');
        $this->db->join($this->table . ' t', 'ut.tramite_id = t.id', 'inner');
        $this->db->where('ut.usuario_id', $user_id);
        $this->db->where('ut.sector_id', $sector_id);
        $this->db->order_by('t.nombre', 'ASC');
        
        $query = $this->db->get();
        
        return $query->result_array();
    }

    /**
     * Get información de un trámite específico
     * 
     * Obtiene los datos completos de un trámite por su ID.
     * 
     * @param string $tramite_id ID del trámite
     * @return object|false Objeto con datos del trámite o false si no existe
     */
    public function get_tramite_by_id($tramite_id)
    {
        // Validar parámetro de entrada
        if (empty($tramite_id)) {
            return false;
        }
        
        $this->db->where('id', $tramite_id);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() === 1) {
            return $query->row();
        }
        
        return false;
    }

    /**
     * Get todos los trámites disponibles
     * 
     * Obtiene la lista completa de trámites del sistema.
     * 
     * @return array Array de todos los trámites
     */
    public function get_all_tramites()
    {
        $this->db->order_by('nombre', 'ASC');
        $query = $this->db->get($this->table);
        
        return $query->result_array();
    }
}

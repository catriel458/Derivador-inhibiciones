<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tramite_model extends CI_Model {

    private $table = 'tramites';
    private $usuario_tramites_table = 'usuario_tramites';
    
    public function __construct() 
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get trámites asignados por usuario y sector
     * 
     * Obtiene los trámites asignados a un usuario específico
     * dentro de un sector determinado.
     * 
     * @param string $logon ID del usuario
     * @param int $sector_id ID del sector
     * @return array Array de trámites asignados
     */
    public function get_tramites_usuario($logon, $sector_id)
    {
        if (empty($logon) || empty($sector_id)) {
            return [];
        }

        $this->db->select('t.id, t.nombre');
        $this->db->from($this->usuario_tramites_table . ' ut');
        $this->db->join($this->table . ' t', 'ut.tramite_id = t.id', 'inner');
        $this->db->where('ut.usuario_id', $logon);
        $this->db->where('ut.sector_id', $sector_id);
        $this->db->order_by('ut.tramite_id', 'ASC');
        
        $query = $this->db->get();

        if($query->num_rows() > 0) {
            return $query->result();
        }

        return [];
    }

    /**
     * Get información de un trámite específico
     * 
     * Obtiene los datos completos de un trámite por su ID.
     * 
     * @param int $tramite_id ID del trámite
     * @return object|false Objeto con datos del trámite o false si no existe
     */
    public function get_tramite_by_id($tramite_id)
    {
        if (empty($tramite_id)) {
            return false;
        }

        $logon = $this->session->logon;
        $sector_id = $this->session->sector_id;
        
        $this->db->select('t.nombre, t.descripcion');
        $this->db->from($this->table . ' t');
        $this->db->join($this->usuario_tramites_table . ' ut', 't.id = ut.tramite_id', 'inner');
        $this->db->where(array(
            't.id' => $tramite_id,
            'ut.usuario_id' => $logon,
            'ut.sector_id' => $sector_id,
            't.activo' => TRUE
        ));

        $query = $this->db->get();
        
        if ($query->num_rows() === 1) {
            return $query->row(); // Pruebo row()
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

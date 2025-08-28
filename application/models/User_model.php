<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Usuario
 * 
 * Maneja las operaciones relacionadas con usuarios, incluyendo
 * autenticación, trámites asignados y gestión de sesiones.
 * 
 * @author Sistema de Derivador de Inhibiciones
 * @version 1.0
 */
class User_model extends CI_Model {

    private $table = 'usuarios';
    private $tramites_table = 'tramites';
    private $usuario_tramites_table = 'usuario_tramites';
    private $usuario_roles_table = 'usuario_roles';
    private $roles_table = 'roles';
    
    public function __construct() 
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get datos de usuario válido por logon
     * 
     * Busca un usuario en la base de datos por su logon.
     * No valida contraseña, solo verifica existencia.
     * 
     * @param string $logon Nombre de usuario (logon)
     * @return object|false Objeto con datos del usuario o false si no existe
     */
    public function get_usuario_valido($logon)
    {
        // Validar parámetro de entrada
        if (empty($logon)) {
            return false;
        }
        
        $this->db->select('logon, nombre, apellido');
        $this->db->from($this->table);
        $this->db->where('logon', $logon);
        $query = $this->db->get();
        
        if ($query->num_rows() === 1) {
            return $query->row();
        }
        
        return false;
    }

    /**
     * @deprecated Get trámites disponibles para el usuario por sector
     * 
     * Obtiene los trámites asignados al usuario actual según su sector.
     * Utiliza joins para optimizar la consulta y retorna un array asociativo.
     * 
     * @param int $sector_id ID del sector del usuario
     * @return array Array asociativo con tramite_id como clave y nombre como valor
     */
    public function getUsuarioTramites($sector_id)
    {
        $logon = current_user_logon();
        
        if (empty($logon) || empty($sector_id)) {
            return [];
        }

        $this->db->select('ut.tramite_id, t.nombre as tramite_nombre');
        $this->db->from($this->usuario_tramites_table . ' ut');
        $this->db->join($this->tramites_table . ' t', 'ut.tramite_id = t.id', 'inner');
        $this->db->where('ut.usuario_id', $logon);
        $this->db->where('ut.sector_id', $sector_id);
        $this->db->order_by('t.nombre', 'ASC');
        
        $query = $this->db->get();

        $result = [];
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
     * @return array|null Array asociativo con rol_id y nombre_rol. Vacío si no tiene rol.
     */
    public function get_usuario_roles()
    {
        $logon = current_user_logon();
        $sector = current_user_sector_id();

        $this->db->select('ur.rol_id, r.nombre, r.descripcion');
        $this->db->from($this->usuario_roles_table . ' ur');
        $this->db->join($this->roles_table . ' r', 'ur.rol_id = r.id', 'inner');
        $this->db->where(array(
            'ur.activo' => true,
            'ur.usuario_id' => $logon,
            'ur.sector_id' => $sector
        ));
        
        $this->db->order_by('ur.rol_id', 'asc');

        $query = $this->db->get();

        if($query->num_rows() > 0) {
            return $query->result();
        }

        return array();
    }

    /**
     * Actualiza la fecha de último ingreso del usuario
     * 
     * Registra la fecha y hora actual como último ingreso del usuario
     * en la base de datos.
     * 
     * @param string $logon Logon del usuario
     * @return bool true si se actualizó correctamente, false en caso contrario
     */
    public function update_last_login($logon)
    {
        if (empty($logon)) {
            log_message('error', 'User_model::update_last_login() - Empty logon!!');
            return false;
        }

        $update_data = [
            'ultimo_ingreso' => date('Y-m-d H:i:s')
        ];

        $this->db->where('logon', $logon);
        $this->db->update($this->table, $update_data);

        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'User_model::update_last_login() - Falló al actualizar último ingreso para usuario: ' . $logon);
            return false;
        }
    }
}

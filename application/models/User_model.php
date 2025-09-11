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

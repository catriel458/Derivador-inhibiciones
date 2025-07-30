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
    
    public function __construct() 
    {
        parent::__construct(); 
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
    public function getUsuarioValido($logon)
    {
        // Validar parámetro de entrada
        if (empty($logon)) {
            return false;
        }
        
        $this->db->where('logon', $logon);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() === 1) {
            return $query->row();
        }
        
        return false;
    }

    /**
     * Get trámites disponibles para el usuario por sector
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
        
        // Validar parámetros de entrada
        if (empty($logon) || empty($sector_id)) {
            return [];
        }
        
        // Construir consulta optimizada con joins
        $this->db->select('ut.tramite_id, t.nombre as tramite_nombre');
        $this->db->from($this->usuario_tramites_table . ' ut');
        $this->db->join($this->tramites_table . ' t', 'ut.tramite_id = t.id', 'inner');
        $this->db->where('ut.usuario_id', $logon);
        $this->db->where('ut.sector_id', $sector_id);
        $this->db->order_by('t.nombre', 'ASC');
        
        $query = $this->db->get();
        
        // Procesar resultados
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
     * Obtiene los roles asignados a un usuario específico desde la base de datos.
     * Método pendiente de implementación según estructura de roles del sistema.
     * 
     * @param string $logon Logon del usuario
     * @return array Array asociativo con rol_id y nombre_rol
     * @todo Implementar consulta a tabla de roles cuando esté definida la estructura
     */
    public function getUsuarioRoles($logon)
    {
        // Validar parámetro de entrada
        if (empty($logon)) {
            return [];
        }
        
        // TODO: Implementar consulta a tabla de roles
        // Esta funcionalidad requiere definir la estructura de roles en la base de datos
        
        return [];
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
    public function updateLastLogin($logon)
    {
        // Validar parámetro de entrada
        if (empty($logon)) {
            log_message('error', 'User_model::updateLastLogin() - Logon vacío proporcionado');
            return false;
        }
        
        // Preparar datos de actualización con timestamp actual
        $update_data = [
            'ultimo_ingreso' => date('Y-m-d H:i:s')
        ];
        
        // Actualizar el timestamp de último ingreso del usuario
        $this->db->where('logon', $logon);
        $this->db->update($this->table, $update_data);
        
        // Verificar si la actualización fue exitosa
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'User_model::updateLastLogin() - Falló al actualizar último ingreso para usuario: ' . $logon);
            return false;
        }
    }
}

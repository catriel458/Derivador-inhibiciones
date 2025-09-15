<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_admin_model extends CI_Model {

    // Configurar nombres de tablas según tu esquema derivador
    private $tabla_usuario = 'derivador.usuarios';
    private $tabla_usuario_rol = 'derivador.usuario_roles';
    private $tabla_sector = 'derivador.sectores';
    private $tabla_tramite = 'derivador.tramites';
    private $tabla_rol = 'derivador.roles';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtener todos los usuarios LP del distribuidor
     */
    public function get_usuarios_distribuidor()
{
    $sql = "SELECT logon, apellido, nombre, 
            CASE WHEN activo = true THEN 1 ELSE 0 END as activo
            FROM derivador.usuarios 
            WHERE logon ILIKE 'lp%' 
            ORDER BY apellido, nombre";
    
    $query = $this->db->query($sql);
    return $query->result();
}

/**
 * Obtener usuario por logon
 * CORREGIDO: Convierte booleanos correctamente
 */
public function get_usuario_by_logon($logon)
{
    $sql = "SELECT logon, apellido, nombre, 
            CASE WHEN activo = true THEN 1 ELSE 0 END as activo
            FROM derivador.usuarios 
            WHERE logon = ?";
    
    $query = $this->db->query($sql, array($logon));
    return $query->row();
}
    /**
     * Cambiar estado del usuario
     */
    public function cambiar_estado_usuario($logon, $nuevo_estado, $motivo = null)
{
    $this->db->trans_start();
    
    // Convertir explícitamente a string 't' o 'f' que PostgreSQL entiende
    $estado_pg = ($nuevo_estado == 1) ? 't' : 'f';
    
    $sql = "UPDATE derivador.usuarios 
            SET activo = ?, fecha_modificado = NOW() 
            WHERE logon = ?";
    
    $this->db->query($sql, array($estado_pg, $logon));
    
    $this->_crear_tabla_log_estado();
    
    $log_data = array(
        'logon_usuario' => $logon,
        'logon_modificador' => $this->session->logon,
        'accion' => ($nuevo_estado == 1) ? 'HABILITAR' : 'SUSPENDER',
        'motivo' => $motivo,
        'fecha' => date('Y-m-d H:i:s')
    );
    
    $this->db->insert('derivador.usuario_log_estado', $log_data);
    
    $this->db->trans_complete();
    
    return $this->db->trans_status();
}

    /**
     * Obtener estructura de sectores con trámites y roles
     */
        public function get_estructura_sectores()
    {
        // Obtener sectores activos
        $this->db->select('id, nombre, descripcion');
        $this->db->from($this->tabla_sector);
        $this->db->where('activo', true);
        $this->db->order_by('nombre');
        $sectores = $this->db->get()->result();
        
        foreach ($sectores as &$sector) {
            // Obtener trámites del sector
            $this->db->select('id, nombre, descripcion');
            $this->db->from($this->tabla_tramite);
            $this->db->where('sector_id', $sector->id);
            $this->db->where('activo', true);
            $this->db->order_by('nombre');
            $sector->tramites = $this->db->get()->result();
            
            foreach ($sector->tramites as &$tramite) {
                // Obtener todos los roles EXCEPTO admin
                $this->db->select('id, nombre, descripcion');
                $this->db->from($this->tabla_rol);
                $this->db->where('activo', true);
                $this->db->where('nombre !=', 'admin'); // EXCLUIR ROL ADMIN
                $this->db->order_by('nombre');
                $tramite->roles = $this->db->get()->result();
            }
        }
        
        return $sectores;
    }

    /**
     * Obtener perfil actual del usuario
     */
        public function get_perfil_usuario($logon)
    {
        $this->db->select('ur.sector_id, ur.rol_id');
        $this->db->from($this->tabla_usuario_rol . ' ur');
        $this->db->join($this->tabla_rol . ' r', 'ur.rol_id = r.id');
        $this->db->where('ur.usuario_id', $logon);
        $this->db->where('ur.activo', true);
        $this->db->where('r.nombre !=', 'admin'); // EXCLUIR ROL ADMIN
        
        $query = $this->db->get();
        $permisos = $query->result();
        
        // Organizar permisos por estructura
        $perfil = array();
        foreach ($permisos as $permiso) {
            $key = $permiso->sector_id . '_0_' . $permiso->rol_id;
            $perfil[$key] = true;
        }
        
        return $perfil;
    }

    /**
     * Actualizar perfil del usuario
     */
    /**
 * Actualizar perfil del usuario - MÉTODO CORREGIDO
 */
        public function actualizar_perfil_usuario($logon, $permisos_seleccionados)
        {
            $this->db->trans_start();
            
            // PASO 1: Eliminar SOLO los registros NO-admin del usuario
            $this->db->where('usuario_id', $logon);
            $this->db->where('rol_id NOT IN (SELECT id FROM ' . $this->tabla_rol . ' WHERE nombre = \'admin\')');
            $this->db->delete($this->tabla_usuario_rol);
            
            // PASO 2: Insertar TODOS los permisos nuevos (sin admin)
            if (!empty($permisos_seleccionados)) {
                foreach ($permisos_seleccionados as $permiso) {
                    $partes = explode('_', $permiso);
                    if (count($partes) == 3) {
                        // Verificar que no sea rol admin
                        $this->db->select('nombre');
                        $this->db->from($this->tabla_rol);
                        $this->db->where('id', $partes[2]);
                        $rol = $this->db->get()->row();
                        
                        if ($rol && $rol->nombre !== 'admin') {
                            $data = array(
                                'usuario_id' => $logon,
                                'sector_id' => $partes[0],
                                'rol_id' => $partes[2],
                                'activo' => true,
                                'fecha_creado' => date('Y-m-d H:i:s'),
                                'fecha_modificado' => date('Y-m-d H:i:s')
                            );
                            
                            $this->db->insert($this->tabla_usuario_rol, $data);
                        }
                    }
                }
            }
            
            // PASO 3: Registrar log
            $this->_crear_tabla_log_perfil();
            
            $log_data = array(
                'logon_usuario' => $logon,
                'logon_modificador' => $this->session->logon,
                'accion' => 'CAMBIO_PERFIL',
                'detalle' => json_encode($permisos_seleccionados),
                'fecha' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('derivador.usuario_log_perfil', $log_data);
            
            $this->db->trans_complete();
            
            return $this->db->trans_status();
        }
    public function actualizar_perfil_usuario_alternativo($logon, $permisos_seleccionados)
    {
        $this->db->trans_start();
        
        // PASO 1: Eliminar TODOS los registros existentes del usuario
        $this->db->where('usuario_id', $logon);
        $this->db->delete($this->tabla_usuario_rol);
        
        // PASO 2: Insertar TODOS los permisos nuevos
        if (!empty($permisos_seleccionados)) {
            foreach ($permisos_seleccionados as $permiso) {
                $partes = explode('_', $permiso);
                if (count($partes) == 3) {
                    $data = array(
                        'usuario_id' => $logon,
                        'sector_id' => $partes[0],
                        'rol_id' => $partes[2],
                        'activo' => true,
                        'fecha_creado' => date('Y-m-d H:i:s'),
                        'fecha_modificado' => date('Y-m-d H:i:s')
                    );
                    
                    $this->db->insert($this->tabla_usuario_rol, $data);
                }
            }
        }
        
        // PASO 3: Registrar log
        $this->_crear_tabla_log_perfil();
        
        $log_data = array(
            'logon_usuario' => $logon,
            'logon_modificador' => $this->session->logon,
            'accion' => 'CAMBIO_PERFIL',
            'detalle' => json_encode($permisos_seleccionados),
            'fecha' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('derivador.usuario_log_perfil', $log_data);
        
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }

    /**
     * Crear tabla de log de estados si no existe
     */
        private function _crear_tabla_log_estado()
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS derivador.usuario_log_estado (
                id SERIAL PRIMARY KEY,
                logon_usuario VARCHAR(50) NOT NULL,
                logon_modificador VARCHAR(50) NOT NULL,
                accion VARCHAR(20) NOT NULL,
                motivo TEXT,
                fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ";
        $this->db->query($sql);
    }

    /**
     * Crear tabla de log de perfil si no existe
     */
        private function _crear_tabla_log_perfil()
    {
        // Verificar con consulta SQL directa en lugar de table_exists()
        $sql_check = "SELECT to_regclass('derivador.usuario_log_perfil')";
        $result = $this->db->query($sql_check)->row_array();
        
        if ($result['to_regclass'] === null) {
            $sql = "
                CREATE TABLE derivador.usuario_log_perfil (
                    id SERIAL PRIMARY KEY,
                    logon_usuario VARCHAR(50) NOT NULL,
                    logon_modificador VARCHAR(50) NOT NULL,
                    accion VARCHAR(30) NOT NULL,
                    detalle TEXT,
                    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ";
            $this->db->query($sql);
        }
    }
    /**
     * Verificar si un usuario tiene rol de Distribuidor
     */
    public function es_distribuidor($logon)
    {
        $this->db->select('ur.id');
        $this->db->from($this->tabla_usuario_rol . ' ur');
        $this->db->join($this->tabla_rol . ' r', 'ur.rol_id = r.id');
        $this->db->where('ur.usuario_id', $logon);
        $this->db->where('ur.activo', true);
        $this->db->where('r.nombre', 'Distribuidor');
        
        $query = $this->db->get();
        return $query->num_rows() > 0;
    }

    /**
     * Debug: Ver estructura de tablas
     */
    public function debug_info()
    {
        $info = array();
        
        // Contar usuarios LP
        $this->db->like('logon', 'lp', 'after');
        $this->db->or_like('logon', 'LP', 'after');
        $info['usuarios_lp'] = $this->db->count_all_results($this->tabla_usuario);
        
        // Contar roles
        $info['total_roles'] = $this->db->count_all($this->tabla_rol);
        
        // Contar sectores
        $info['total_sectores'] = $this->db->count_all($this->tabla_sector);
        
        return $info;
    }
}
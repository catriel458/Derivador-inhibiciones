<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_admin extends CI_Controller {

        public function __construct()
    {
        parent::__construct();
        $this->load->helper(['auth', 'url', 'form']); // AGREGAR 'form'
        $this->load->model(array(
            'user_model' => 'usuarios',
            'tramite_model' => 'tramites',
            'rol_model' => 'roles',
            'usuario_admin_model' => 'usuario_admin'
        ));
        
        require_login();
        require_distribuidor();
    }

    /**
     * Lista de usuarios para administrar
     */
    public function index()
    {
        $layout_data = $this->_build_layout();
        
        // Obtener todos los usuarios LP del distribuidor
        $usuarios = $this->usuario_admin->get_usuarios_distribuidor();
        
        $data = [
            'title' => 'Administración de Usuarios',
            'current_page' => 'admin_usuarios',
            'current_tramite' => null,
            'is_distribuidor' => $layout_data->is_distribuidor,
            'is_admin' => $layout_data->is_admin,
            'tramites' => $layout_data->tramites,
            'roles' => $layout_data->roles,
            'usuarios' => $usuarios
        ];
        
        render_layout('usuario_admin/lista', $data);
    }

    /**
     * Cambiar estado del usuario (suspender/habilitar)
     */
    public function cambiar_estado($logon = null)
    {
        if (!$logon) {
            show_404();
        }

        $usuario = $this->usuario_admin->get_usuario_by_logon($logon);
        if (!$usuario) {
            show_404();
        }

        if ($this->input->method() == 'post') {
            $motivo = $this->input->post('motivo');
            $accion = $this->input->post('accion');
            
            $nuevo_estado = ($accion == 'suspender') ? 0 : 1;
            
            $resultado = $this->usuario_admin->cambiar_estado_usuario($logon, $nuevo_estado, $motivo);
            
            if ($resultado) {
                $this->session->set_flashdata('success', 'Estado del usuario actualizado correctamente');
            } else {
                $this->session->set_flashdata('error', 'Error al actualizar el estado del usuario');
            }
            
            redirect('usuario_admin');
        }

        $layout_data = $this->_build_layout();
        
        $data = [
            'title' => 'Cambiar Estado Usuario',
            'current_page' => 'admin_usuarios',
            'current_tramite' => null,
            'is_distribuidor' => $layout_data->is_distribuidor,
            'is_admin' => $layout_data->is_admin,
            'tramites' => $layout_data->tramites,
            'roles' => $layout_data->roles,
            'usuario' => $usuario
        ];
        
        render_layout('usuario_admin/cambiar_estado', $data);
    }

    /**
     * Configurar perfil del usuario
     */
    public function configurar_perfil($logon = null)
    {
        if (!$logon) {
            show_404();
        }

        $usuario = $this->usuario_admin->get_usuario_by_logon($logon);
        if (!$usuario) {
            show_404();
        }

        if ($this->input->method() == 'post') {
            $permisos_seleccionados = $this->input->post('permisos');
            
            $resultado = $this->usuario_admin->actualizar_perfil_usuario($logon, $permisos_seleccionados);
            
            if ($resultado) {
                $this->session->set_flashdata('success', 'Perfil del usuario actualizado correctamente');
            } else {
                $this->session->set_flashdata('error', 'Error al actualizar el perfil del usuario');
            }
            
            redirect('usuario_admin');
        }

        // Obtener estructura de sectores, trámites y roles
        $sectores = $this->usuario_admin->get_estructura_sectores();
        $perfil_actual = $this->usuario_admin->get_perfil_usuario($logon);
        
        $layout_data = $this->_build_layout();
        
        $data = [
            'title' => 'Configurar Perfil Usuario',
            'current_page' => 'admin_usuarios',
            'current_tramite' => null,
            'is_distribuidor' => $layout_data->is_distribuidor,
            'is_admin' => $layout_data->is_admin,
            'tramites' => $layout_data->tramites,
            'roles' => $layout_data->roles,
            'usuario' => $usuario,
            'sectores' => $sectores,
            'perfil_actual' => $perfil_actual
        ];
        
        render_layout('usuario_admin/configurar_perfil', $data);
    }

    /**
     * Buildea datos comunes al layout de la aplicación
     */
    private function _build_layout()
    {
        $logon = $this->session->logon;
        $sector_id = $this->session->sector_id;
        $tramites = $this->tramites->get_tramites_usuario($logon, $sector_id);
        $roles = $this->roles->get_roles_usuario($logon, $sector_id);

        // Roles especiales
        foreach($roles as $key => $rol) {
            if ($rol->nombre == 'admin') {
                $admin = $rol;
                unset($roles[$key]);
                continue;
            }

            if ($rol->nombre == 'Distribuidor') {
                $distribuidor = $rol;
                unset($roles[$key]);
                continue;
            }
        }

        return (object) array(
            'logon' => $logon,
            'sector_id' => $sector_id,
            'roles' => $roles,
            'distribuidor' => $distribuidor ?? null,
            'admin' => $admin ?? null,
            'tramites' => $tramites,
            'is_distribuidor' => is_distribuidor(),
            'is_admin' => is_admin()
        );
    }
}
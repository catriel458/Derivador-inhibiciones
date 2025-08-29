<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tramite extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['auth', 'url', 'layout']);
        $this->load->model(array(
            'user_model' => 'user',
            'tramite_model' => 'tramite',
            'rol_model' => 'rol',
            'documento_model' => 'documento'
        ));
        require_login();
    }

    /**
     * Muestra la plantilla de trámite con contenido dinámico
     * 
     * Valida que el trámite exista y que el usuario tenga acceso al mismo
     * según su sector. Carga la configuración necesaria y renderiza la vista.
     * 
     * @param string|null $tramite_id ID del trámite a mostrar
     * @return void
     */
    public function show($tramite_id = null)
    {
        if (empty($tramite_id) || !is_numeric($tramite_id)) {
            show_404();
            return;
        }

        $logon = $this->session->logon;
        $sector_id = $this->session->sector_id;

        if (empty($sector_id)) {
            log_message('error', 'Tramite::show()->sector');
            show_error('Error al obtener información del usuario', 500);
            return;
        }

        $tramite = $this->tramite->get_tramite_by_id($tramite_id);

        $roles = $this->user->get_usuario_roles();
        $distribuidor = $this->rol->is_distribuidor($logon, $sector_id);
        $documentos = $this->documento->get_documentos_from_folder(); // TODO:

        $sidebar = $this->tramite->get_tramites_usuario($logon, $sector_id);

        $data = [
            'title' => $tramite->nombre,
            'descripcion' => $tramite->descripcion,
            'current_page' => 'tramite',
            'current_tramite' => $tramite_id, // Resalta seleccionado en la sidebar
            'sidebar' => $sidebar, // Sidebar
            'distribuidor' => $distribuidor,
            'roles' => $roles,
            'documentos' => $documentos
        ];

        render_layout('tramites/content', $data);
    }
}
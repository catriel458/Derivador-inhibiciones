<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Modelo de Documentos
 * 
 * Maneja las operaciones relacionadas con documentos
 * 
 * @author lp2076
 * @version 1.0
 */
class Documento_model extends CI_Model {

    private $tabla = 'documentos';
    
    public function __construct() 
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get todos los documentos o filtrados por trámite
     * 
     * @param int|null $id_tramite ID de trámite (levantamiento, traba, etc.)
     * @return array|false Array asociativo con todos los documentos y su data
     */
    public function get_documentos($id_tramite = null)
    {
        $this->db->select('*');
        $this->db->from($this->tabla);
        
        if ($id_tramite !== null && is_numeric($id_tramite)) {
            $this->db->where('tramite_id', $id_tramite);
        }

        $this->db->order_by('id', 'desc');

        $query = $this->db->get();

        if($query->num_rows() > 0) {
            return $query->result();
        }

        return array();
    }

    /**
     * Get todos los documentos por usuario
     * 
     * @param int|null $id_tramite ID de trámite (levantamiento, traba, etc.)
     * @return array Array asociativo con todos los documentos de un usuario
     */
    public function get_documentos_usuario($id_tramite = null)
    {
        $logon = current_user_logon();

        if (empty($logon)) {
            log_message('error', 'No se pudo obtener el logon del usuario en Documento_model::get_documentos_usuario()');
            return array();
        }

        $this->db->select('*');
        $this->db->from($this->tabla);
        $this->db->where('usuario_logon', $logon);

        if($id_tramite !== null && is_numeric($id_tramite)) {
            $this->db->where('tramite_id', $id_tramite);
        }

        $this->db->order_by('id', 'desc');

        $query = $this->db->get();

        if($query->num_rows() > 0) {
            return $query->result();
        }

        return array();
    }

    /**
     * @deprecated Get documentos de la ruta '/files/distribuidor-mc/'
     * 
     * @return array Array asociativo con data de los documentos
     */
    public function get_documentos_from_folder()
    {
        $path = FCPATH . 'files/distribuidor-mc/';
        $docs = array();

        $archivos = scandir($path);

        if ($archivos === false) {
            log_message('error', 'Error al escanear la carpeta: ' . $path);
            return false;
        }
        
        $id_doc = 0;

        foreach ($archivos as $archivo) {
            if (pathinfo($archivo, PATHINFO_EXTENSION) !== 'pdf') {
                continue; // Skip directorios
            }

            $id_doc = $id_doc + 1;

            $full_path = $path . $archivo;
            $docs[] = (object) array(
                'name' => $archivo,
                'id' => $id_doc,
                'acto' => 20,
                'trabajado' => 'lp1859',
                'asignado' => 'lp2076',
                'estado' => 'Pendiente calif.',
                'origen' => 'Telegestión',
                'full_path' => $full_path
            );
        }
        return $docs;
    }

    /**
     * Get documentos para distribuir
     * 
     * Se carga por defecto en la vista de distribuidores
     * 
     * @return object|false Objeto con los documentos disponibles y su data. False si no hay nada
     */
    public function get_documentos_distribuir() {
        $this->db->select('*');
        $this->db->from($this->tabla);
        $this->db->where(array(
            '' => ''
        ));
    }

    /**
     * Cargar documentos en base
     * 
     * Carga los documentos descargados desde telegestión/minutas en el sistema
     * para poder ser derivados y luego trabajados.
     */
    public function save_documentos_distribuir() {
        $path = FCPATH . 'files/distribuidor-mc/';
        $archivos = scandir($path);

        if ($archivos === false) {
            log_message('error', 'Error al escanear la carpeta: ' . $path);
            return false;
        }

        // TODO: revisar logica, select a todos los registros para no pisar los de la carpeta.
        //      Puede ser que haya que deprecar este método y arrancar desde que se califica en adelante.
        // $this->db->select('file_name');
        // $this->db->from($this->tabla);
        
        // $query = $this->db->get();

        // if($query->num_rows() > 0) {
        //     $loaded = $query->result();
        // }
        
        foreach ($archivos as $archivo) {
            if (pathinfo($archivo, PATHINFO_EXTENSION) !== 'pdf') {
                continue;
            }

            $data = array(
                'file_name' => $archivo,
                'file_path' => pathinfo($archivo, PATHINFO_DIRNAME),
                'file_size' => filesize($archivo),
                'sector_id' => null,
                'tramite_id' => null,
                'estado_id' => 1,
                'usuario_logon' => null
            );
            
            $this->db->insert($this->tabla, $data);
        }

    }

    /** Default adabas
     * 
     * Prueba conexion en application/config/database.php
     * @return object
     * 
     * @todo probar en Poseidon
     */
    public function basic_adabas()
    {
        $adabas = $this->load->database('adabas', TRUE);

        // No tiene métodos de Query Builder, las consultas se hacen con query()
        // base32.dbo.{tabla} se puede tomar como prefijo, para real, testing y desa
        $query = $adabas->query('select * from base32.dbo.REGLIDI_TRAMITE');

        return $query->result();
    }
}
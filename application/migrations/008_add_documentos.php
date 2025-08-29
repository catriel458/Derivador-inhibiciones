<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_documentos extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'SERIAL',
                'null' => FALSE,
            ),
            'file_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => FALSE,
            ),
            'file_path' => array(
                'type' => 'VARCHAR',
                'constraint' => '500',
                'null' => FALSE,
            ),
            'file_size' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'sector_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'tramite_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'estado_id' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'usuario_logon' => array(
                'type' => 'VARCHAR',
                'constraint' => '6',
                'null' => TRUE,
            ),
        ));

        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('documentos', TRUE);
        
        // FK constraints
        $this->db->query('ALTER TABLE documentos DROP CONSTRAINT IF EXISTS documentos_sector_id_fkey');
        $this->db->query('ALTER TABLE documentos DROP CONSTRAINT IF EXISTS documentos_tramite_id_fkey');
        $this->db->query('ALTER TABLE documentos DROP CONSTRAINT IF EXISTS documentos_estado_id_fkey');
        
        $this->db->query('ALTER TABLE documentos ADD CONSTRAINT documentos_sector_id_fkey FOREIGN KEY (sector_id) REFERENCES sectores (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->db->query('ALTER TABLE documentos ADD CONSTRAINT documentos_tramite_id_fkey FOREIGN KEY (tramite_id) REFERENCES tramites (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->db->query('ALTER TABLE documentos ADD CONSTRAINT documentos_estado_id_fkey FOREIGN KEY (estado_id) REFERENCES estados (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }

    public function down()
    {
        
        $this->dbforge->drop_table('documentos');
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_usuario_tramites extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'SERIAL',
                'null' => FALSE,
            ),
            'usuario_id' => array(
                'type' => 'VARCHAR',
                'constraint' => '6',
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
            'activo' => array(
                'type' => 'BOOLEAN',
                'default' => TRUE,
                'null' => TRUE,
            ),
            'fecha_creado' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE,
                'default' => 'CURRENT_TIMESTAMP',
            ),
            'fecha_modificado' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE,
                'default' => 'CURRENT_TIMESTAMP',
            ),
        ));

        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('usuario_tramites', TRUE);
        
        // Add foreign key constraints
        $this->db->query('ALTER TABLE usuario_tramites DROP CONSTRAINT IF EXISTS usuario_tramites_usuario_id_fkey');
        $this->db->query('ALTER TABLE usuario_tramites DROP CONSTRAINT IF EXISTS usuario_tramites_sector_id_fkey');
        $this->db->query('ALTER TABLE usuario_tramites DROP CONSTRAINT IF EXISTS usuario_tramites_tramite_id_fkey');
        
        $this->db->query('ALTER TABLE usuario_tramites ADD CONSTRAINT usuario_tramites_usuario_id_fkey FOREIGN KEY (usuario_id) REFERENCES usuarios (logon) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->db->query('ALTER TABLE usuario_tramites ADD CONSTRAINT usuario_tramites_sector_id_fkey FOREIGN KEY (sector_id) REFERENCES sectores (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->db->query('ALTER TABLE usuario_tramites ADD CONSTRAINT usuario_tramites_tramite_id_fkey FOREIGN KEY (tramite_id) REFERENCES tramites (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }

    public function down()
    {
        $this->dbforge->drop_table('usuario_tramites');
    }
}
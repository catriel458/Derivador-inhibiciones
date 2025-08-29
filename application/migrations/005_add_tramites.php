<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_tramites extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'SERIAL',
                'null' => FALSE,
            ),
            'nombre' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => FALSE,
            ),
            'descripcion' => array(
                'type' => 'VARCHAR',
                'null' => FALSE,
            ),
            'sector_id' => array(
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
        $this->dbforge->create_table('tramites', TRUE);
        
        // FK constraint
        $this->db->query('ALTER TABLE tramites DROP CONSTRAINT IF EXISTS tramites_sector_id_fkey');
        $this->db->query('ALTER TABLE tramites ADD CONSTRAINT tramites_sector_id_fkey FOREIGN KEY (sector_id) REFERENCES sectores (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }

    public function down()
    {
        $this->dbforge->drop_table('tramites');
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_estados extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'SERIAL',
                'null' => FALSE,
            ),
            'nombre' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE,
            ),
            'descripcion' => array(
                'type' => 'VARCHAR',
                'null' => FALSE,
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
        $this->dbforge->create_table('estados', TRUE);
        
        // Add unique constraint for nombre field
        $this->db->query('ALTER TABLE estados DROP CONSTRAINT IF EXISTS estados_nombre_key');
        $this->db->query('ALTER TABLE estados ADD CONSTRAINT estados_nombre_key UNIQUE (nombre)');
    }

    public function down()
    {
        $this->dbforge->drop_table('estados');
    }
}
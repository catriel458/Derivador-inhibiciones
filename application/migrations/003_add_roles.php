<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_roles extends CI_Migration {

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
        $this->dbforge->create_table('roles', TRUE);
        
        // Unique constraint
        $this->db->query('ALTER TABLE roles DROP CONSTRAINT IF EXISTS roles_nombre_key');
        $this->db->query('ALTER TABLE roles ADD CONSTRAINT roles_nombre_key UNIQUE (nombre)');
    }

    public function down()
    {
        $this->dbforge->drop_table('roles');
    }
}
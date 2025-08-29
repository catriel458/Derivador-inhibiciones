<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_usuarios extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field(array(
            'logon' => array(
                'type' => 'VARCHAR',
                'constraint' => '6',
                'null' => FALSE,
            ),
            'nombre' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => FALSE,
            ),
            'apellido' => array(
                'type' => 'VARCHAR',
                'constraint' => '50',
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
            'ultimo_ingreso' => array(
                'type' => 'TIMESTAMP',
                'null' => TRUE,
            ),
        ));

        $this->dbforge->add_key('logon', TRUE);
        $this->dbforge->create_table('usuarios', TRUE);
    }

    public function down()
    {
        $this->dbforge->drop_table('usuarios');
    }
}
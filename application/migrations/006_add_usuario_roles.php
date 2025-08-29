<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_usuario_roles extends CI_Migration {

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
            'rol_id' => array(
                'type' => 'INT',
                'null' => TRUE,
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
        $this->dbforge->create_table('usuario_roles', TRUE);
        
        // FK constraints
        $this->db->query('ALTER TABLE usuario_roles DROP CONSTRAINT IF EXISTS usuario_roles_usuario_id_fkey');
        $this->db->query('ALTER TABLE usuario_roles DROP CONSTRAINT IF EXISTS usuario_roles_rol_id_fkey');
        $this->db->query('ALTER TABLE usuario_roles DROP CONSTRAINT IF EXISTS usuario_roles_sector_id_fkey');
        
        $this->db->query('ALTER TABLE usuario_roles ADD CONSTRAINT usuario_roles_usuario_id_fkey FOREIGN KEY (usuario_id) REFERENCES usuarios (logon) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->db->query('ALTER TABLE usuario_roles ADD CONSTRAINT usuario_roles_rol_id_fkey FOREIGN KEY (rol_id) REFERENCES roles (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->db->query('ALTER TABLE usuario_roles ADD CONSTRAINT usuario_roles_sector_id_fkey FOREIGN KEY (sector_id) REFERENCES sectores (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }

    public function down()
    {
        $this->dbforge->drop_table('usuario_roles');
    }
}
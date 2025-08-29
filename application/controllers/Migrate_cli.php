<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Migrations
 * 
 * Como no hay composer, hubo que hacer este helper para poder correr migraciones desde consola.
 * Corre migraciones para que la bdd se corresponda a todo el mundo. Desarrollo only!!!
 * 
 * Las versiones están en su tabla en base
 * 
 * @example (parado en el root del proyecto)
 *      php index.php migrate_cli latest >> trae la ultima versión (en base)
 * 
 *      php index.php migrate_cli version 1 >> trae una versión 'x'
 * 
 * 
 * @todo: necesita un refactor, esto y las migraciones individuales
 */
class Migrate_cli extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        
        // Solo por terminal
        if (!is_cli()) {
            show_404();
        }
        
        $this->load->library('migration');
    }

    public function latest() {
        echo "Migrating db tables to latest version...\n";
        
        if ($this->migration->latest() === FALSE) {
            echo "Error: " . $this->migration->error_string() . "\n";
            exit(1);
        } else {
            echo "Db tables successfully migrated to latest version\n";
            echo "Current version: " . $this->migration->current() . "\n";
        }
    }

    public function version($version) {
        echo "Migrating db tables to version $version...\n";
        
        if ($this->migration->version($version) === FALSE) {
            echo "Error: " . $this->migration->error_string() . "\n";
            exit(1);
        } else {
            echo "Db tables successfully migrated to version $version \n";
            echo "Current version: " . $this->migration->current() . "\n";
        }
    }
}
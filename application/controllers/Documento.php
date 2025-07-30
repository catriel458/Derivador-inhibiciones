<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Documento extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('documento_model');
        $this->load->helper('url');
        // Session y db tienen autoload
    }




}

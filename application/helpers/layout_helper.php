<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Get datos de layout (menus, sidebar) usando userdata();
 * 
 * @return array Datos de laytout desde 'session'
 */
function get_layout_data() {
    $user = userdata();
    
    return [
        'nombre' => $user['nombre'],
        'apellido' => $user['apellido'],
        'logon' => $user['logon'],
        'sector_id' => $user['sector_id'],
        'ultimo_ingreso' => $user['ultimo_ingreso']
    ];
}

/**
 * Render paginas autenticadas con sidebard estático
 * Los controladores requieren pasar $data
 * 
 * @param string $content_view Vista a cargar
 * @param array $page_data Page-specific data (debe incluir 'tramites')
 */
function render_layout($content_view, $page_data = []) {
    $CI =& get_instance();
    
    // Merge common user data with page-specific data
    $data = array_merge(get_layout_data(), $page_data);
    $data['content_view'] = $content_view;
    
    $CI->load->view('templates/header');
    $CI->load->view('layouts/app_layout', $data);
    $CI->load->view('templates/footer');
}

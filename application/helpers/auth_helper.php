<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Checkea que el usuario esté logueado
 *
 * @return bool TRUE si lo está, FALSE en caso contrario
 */
function is_logged_in() {
    $CI =& get_instance();
    return $CI->session->userdata('logged_in') === TRUE;
}

/**
 * Checkea si el usuario es admin
 *
 * @return bool TRUE si lo es, FALSE en caso contrario
 */
function is_admin() {
    $CI =& get_instance();
    return $CI->session->userdata('role_id') == 1;
}

/**
 * Checkea si el usuario es distribuidor
 *
 * @return bool TRUE si lo es, FALSE en caso contrario
 */
function is_distribuidor() {
    $CI =& get_instance();
    
    if (!is_logged_in()) {
        return false;
    }
    
    // Cargar modelo para verificar rol en base de datos
    $CI->load->model('usuario_admin_model', 'usuario_admin');
    $logon = $CI->session->userdata('logon');
    
    return $CI->usuario_admin->es_distribuidor($logon);
}

/**
 * Requerir login para acceder a una pagina/seccion
 *
 * @param string $redirect_url URL a la que redirige si no está logueado
 */
function require_login($redirect_url = 'auth') {
    if (!is_logged_in()) {
        $CI =& get_instance();
        $CI->session->set_flashdata('error', 'Necesita estar registrado para ver esta página');
        redirect($redirect_url);
    }
}

/**
 * Requerir rol de admin para acceder a una pagina/seccion
 *
 * @param string $redirect_url URL a la que redirige si no es admin
 */
function require_admin($redirect_url = 'user') {
    require_login();
    
    if (!is_admin()) {
        $CI =& get_instance();
        $CI->session->set_flashdata('error', 'No tiene permisos para acceder a esta página');
        redirect($redirect_url);
    }
}

/**
 * Requerir rol de distribuidor para acceder a una pagina/seccion
 *
 * @param string $redirect_url URL a la que redirige si no es distribuidor
 */
function require_distribuidor($redirect_url = 'user') {
    require_login();
    
    if (!is_distribuidor()) {
        $CI =& get_instance();
        $CI->session->set_flashdata('error', 'No tiene permisos para acceder a esta funcionalidad');
        redirect($redirect_url);
    }
}

/**
 * Get usuario ID (logon)
 *
 * @return int|null Logon o NULL si no está logueado
 */
function current_user_logon() {
    $CI =& get_instance();
    return $CI->session->userdata('logon');
}

/**
 * Get nombre de usuario
 *
 * @return string|null username o NULL si no existe
 */
function current_user_name() {
    $CI =& get_instance();
    return $CI->session->userdata('nombre');
}

/**
 * Get sector ID
 *
 * @return int|null sector_id o NULL si no existe
 */
function current_user_sector_id() {
    $CI =& get_instance();
    return $CI->session->userdata('sector_id');
}

/**
 * Get datos de usuario desde 'session'
 *
 * @return array Objeto de datos de usuario con toda la info de sesión
 */
function userdata() {
    $CI =& get_instance();
    
    return [
        'nombre' => $CI->session->userdata('nombre'),
        'apellido' => $CI->session->userdata('apellido'),
        'logon' => $CI->session->userdata('logon'),
        'sector_id' => $CI->session->userdata('sector_id'),
        'ultimo_ingreso' => $CI->session->userdata('ultimo_ingreso') // If this exists in session
    ];
}
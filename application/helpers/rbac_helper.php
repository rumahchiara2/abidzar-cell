<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RBAC Helper for Controllers
 * 
 * Provides utility functions for role-based access control checks
 * Usage in controllers:
 * 
 * public function __construct() {
 *     parent::__construct();
 *     $this->load->library('Role');
 *     
 *     // Require specific role
 *     $this->role->require_role('admin');
 *     
 *     // OR require specific permission
 *     $this->role->require_permission('manage_products');
 * }
 */

if (!function_exists('check_role')) {
    /**
     * Check if current user has specific role (convenience function)
     * @param string $role Role to check
     * @return boolean TRUE if user has role, FALSE otherwise
     */
    function check_role($role) {
        $CI =& get_instance();
        $CI->load->library('Role');
        return $CI->role->is_role($role);
    }
}

if (!function_exists('check_permission')) {
    /**
     * Check if current user has specific permission (convenience function)
     * @param string $permission Permission to check
     * @return boolean TRUE if user has permission, FALSE otherwise
     */
    function check_permission($permission) {
        $CI =& get_instance();
        $CI->load->library('Role');
        return $CI->role->has_permission($permission);
    }
}

if (!function_exists('user_role')) {
    /**
     * Get current user's role (convenience function)
     * @return string|FALSE User's role or FALSE if not logged in
     */
    function user_role() {
        $CI =& get_instance();
        $CI->load->library('Role');
        return $CI->role->get_user_role();
    }
}
?>

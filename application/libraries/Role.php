<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Role Library
 * Manages role-based access control (RBAC) for the application
 * 
 * Roles:
 * - admin: Can create users and assign roles. Cannot make transactions.
 * - owner: Can add/edit/delete products and view transaction history. Cannot make transactions.
 * - cashier: Can handle all transactions. Cannot add/edit/delete products.
 */
class Role {
    
    private $CI;
    
    // Define role permissions
    private $permissions = array(
        'admin' => array(
            'manage_users',
            'view_dashboard'
        ),
        'owner' => array(
            'manage_products',
            'view_transactions',
            'view_dashboard'
        ),
        'cashier' => array(
            'make_transaction',
            'view_dashboard'
        )
    );
    
    public function __construct() {
        $this->CI =& get_instance();
    }
    
    /**
     * Get current user's role from session
     * @return string|FALSE User's role or FALSE if not logged in
     */
    public function get_user_role() {
        $id_pegawai = $this->CI->session->userdata('id_pegawai');
        
        if (!$id_pegawai) {
            return FALSE;
        }
        
        $this->CI->load->model('Pegawai');
        $user = $this->CI->Pegawai->get_user_role($id_pegawai);
        
        return $user ? $user['role'] : FALSE;
    }
    
    /**
     * Check if user has a specific permission
     * @param string $permission Permission to check
     * @return boolean TRUE if user has permission, FALSE otherwise
     */
    public function has_permission($permission) {
        $role = $this->get_user_role();
        
        if (!$role) {
            return FALSE;
        }
        
        if (!isset($this->permissions[$role])) {
            return FALSE;
        }
        
        return in_array($permission, $this->permissions[$role]);
    }
    
    /**
     * Check if user has a specific role
     * @param string $role Role to check
     * @return boolean TRUE if user has the role, FALSE otherwise
     */
    public function is_role($role) {
        return $this->get_user_role() === $role;
    }
    
    /**
     * Check if user is admin
     * @return boolean TRUE if user is admin, FALSE otherwise
     */
    public function is_admin() {
        return $this->is_role('admin');
    }
    
    /**
     * Check if user is owner
     * @return boolean TRUE if user is owner, FALSE otherwise
     */
    public function is_owner() {
        return $this->is_role('owner');
    }
    
    /**
     * Check if user is cashier
     * @return boolean TRUE if user is cashier, FALSE otherwise
     */
    public function is_cashier() {
        return $this->is_role('cashier');
    }
    
    /**
     * Redirect user if they don't have required role
     * @param string $required_role Role required to access resource
     * @return void
     */
    public function require_role($required_role) {
        if (!$this->is_role($required_role)) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }
    }
    
    /**
     * Redirect user if they don't have required permission
     * @param string $permission Permission required to access resource
     * @return void
     */
    public function require_permission($permission) {
        if (!$this->has_permission($permission)) {
            show_error('Anda tidak memiliki izin untuk mengakses resource ini.', 403);
        }
    }
    
    /**
     * Get all available roles
     * @return array List of available roles
     */
    public function get_all_roles() {
        return array_keys($this->permissions);
    }
    
    /**
     * Get permissions for a specific role
     * @param string $role Role name
     * @return array|FALSE Permissions for the role or FALSE if role doesn't exist
     */
    public function get_role_permissions($role) {
        return isset($this->permissions[$role]) ? $this->permissions[$role] : FALSE;
    }
}
?>

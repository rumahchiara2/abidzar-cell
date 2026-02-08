<?php
class Pegawai extends CI_Model {
	
	public function login($username, $password) {
		$options = ['cost' => 10];
		$this->db->where('username', $username);
		$query = $this->db->get('tbl_pegawai');
		$data = $query->row_array();
		if ($query->num_rows() == 1 && password_verify($password, $data['password'])) {
			return $data['id_pegawai'];
		} else {
			return false;
		}
	}
	public function dataku($idgue) {
		$query = $this->db->get_where('tbl_pegawai', array('id_pegawai' => $idgue), 1);
        return $query->row_array();
	}
	
	public function get_all_pegawai()
	{
		$this->db->select('*');
        $this->db->from('tbl_pegawai');
        $query = $this->db->get();
        return $query->result();
	}
	
	/**
	 * Get user's role by ID
	 * @param int $id_pegawai Employee ID
	 * @return array|FALSE User data with role or FALSE if not found
	 */
	public function get_user_role($id_pegawai) {
		$this->db->select('id_pegawai, username, role');
		$this->db->where('id_pegawai', $id_pegawai);
		$query = $this->db->get('tbl_pegawai');
		return $query->num_rows() > 0 ? $query->row_array() : FALSE;
	}
	
	/**
	 * Update user's role
	 * @param int $id_pegawai Employee ID
	 * @param string $role New role (admin, owner, cashier)
	 * @return boolean TRUE if successful, FALSE otherwise
	 */
	public function update_role($id_pegawai, $role) {
		// Validate role
		$valid_roles = array('admin', 'owner', 'cashier');
		if (!in_array($role, $valid_roles)) {
			return FALSE;
		}
		
		$data = array('role' => $role);
		$this->db->where('id_pegawai', $id_pegawai);
		return $this->db->update('tbl_pegawai', $data);
	}
	
	/**
	 * Get all users with a specific role
	 * @param string $role Role to filter by
	 * @return array List of users with the specified role
	 */
	public function get_by_role($role) {
		$this->db->select('*');
		$this->db->from('tbl_pegawai');
		$this->db->where('role', $role);
		$query = $this->db->get();
		return $query->result();
	}

}

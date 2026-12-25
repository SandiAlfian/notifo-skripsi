<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth_m extends MY_Model
{
	public $table = 'users'; // you MUST mention the table name

	public function get_user($user)
	{
		// Cek apakah inputan berupa email
		if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
			$this->db->where('email', $user);
		} else {
			$this->db->where('username', $user);
		}
		$this->db->where('active', 1);
		$this->db->where('deleted_at', null);
		$query = $this->db->get($this->table);

		if ($query->num_rows() > 0) {
			return $query->row('password');
		} else {
			return false;
		}
	}

	public function get_userID($user)
	{
		// Cek apakah inputan berupa email
		if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
			$this->db->where('email', $user);
		} else {
			$this->db->where('username', $user);
		}
		$this->db->where('active', 1);
		$this->db->where('deleted_at', null);
		$query = $this->db->get($this->table);

		if ($query->num_rows() > 0) {
			return $query->row('id');
		} else {
			return false;
		}
	}

	public function get_username($user)
	{
		// Cek apakah inputan berupa email
		if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
			$this->db->where('email', $user);
		} else {
			$this->db->where('username', $user);
		}
		$this->db->where('active', 1);
		$this->db->where('deleted_at', null);
		$query = $this->db->get($this->table);

		if ($query->num_rows() > 0) {
			return $query->row('username');
		} else {
			return false;
		}
	}

	public function get_fullname($user)
	{
		// Cek apakah inputan berupa email
		if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
			$this->db->where('email', $user);
		} else {
			$this->db->where('username', $user);
		}
		$this->db->where('active', 1);
		$this->db->where('deleted_at', null);
		$query = $this->db->get($this->table);

		if ($query->num_rows() > 0) {
			return $query->row('fullname');
		} else {
			return false;
		}
	}

	public function get_level($user)
	{
		// Cek apakah inputan berupa email
		if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
			$this->db->where('email', $user);
		} else {
			$this->db->where('username', $user);
		}
		$this->db->where('active', 1);
		$this->db->where('deleted_at', null);
		$query = $this->db->get($this->table);

		if ($query->num_rows() > 0) {
			return $query->row('level');
		} else {
			return false;
		}
	}

}

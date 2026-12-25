<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Autorun_m extends MY_Model
{
    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    // CRUD
    public function update_gangguan($data = null, $id = null)
    {
        $data['tutup'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('id', $id);
        $this->db->update('gangguan', $data);
        return $this->db->affected_rows();
    }


    public function update_informasi($data = null, $gangguan_id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('gangguan_id', $gangguan_id);
        $this->db->update('informasi', $data);
        return $this->db->affected_rows();
    }

    // GET DATA
    public function get_gangguan()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '1');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('gangguan');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

    public function get_wa2l_abaikan($gangguan_id = null)
    {
        $this->db->where('gangguan_id', $gangguan_id);
        $this->db->where('deleted_at', NULL);
        $this->db->limit(1);
        $query = $this->db->get('informasi');
        if ($query->num_rows() > 0) {
            return $query->row('wa2l_abaikan');
        } else {
            return FALSE;
        }
    }

    public function get_users_informasi()
    {

        $this->db->where('deleted_at', NULL);
        $this->db->where('pic_id !=', NULL);
        $query = $this->db->get('users');
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

    // CEK DATA
    function cek_penyulang_tidak_nyala($gangguan_id = null)
    {
        $this->db->where('gangguan_id', $gangguan_id);
        $this->db->where('deleted_at', null);
        $this->db->where('progress !=', 4);

        $query = $this->db->get('penyulang_terdampak');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}

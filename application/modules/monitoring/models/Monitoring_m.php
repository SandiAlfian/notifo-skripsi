<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoring_m extends MY_Model
{

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    // Get
    public function get_kategori_gangguan()
    {
        $this->db->select('b.kategori, COUNT(a.id) as jumlah');
        $this->db->from('kategori_gangguan b');
        $this->db->join('gangguan a', 'a.kategori_gangguan_id = b.id AND a.deleted_at IS NULL', 'LEFT');
        $this->db->where('b.deleted_at IS NULL', null, false);
        $this->db->group_by('b.id');
        $this->db->order_by('jumlah', 'DESC');

        $query = $this->db->get();
        return ($query->num_rows() > 0) ? $query->result() : false;
    }
}

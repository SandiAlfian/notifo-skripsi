<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_m extends MY_Model
{
    public $table = 'pelanggan'; // you MUST mention the table name
    public $primary_key = 'b.id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('a.nama', 'a.idpel', 'a.tarif', 'a.daya', null, null, null, null, null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('a.nama', 'a.idpel'); //set kolom field database pada datatable untuk pencarian
    public $order = array('a.id' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    // Get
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

    public function get_up3()
    {
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->order_by('up3', 'ASC')->get('up3');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Semua Unit UP3';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->up3;
            }
            return $dropdown;
        } else {
            $dropdown['0'] = 'Tidak ada data';
            return $dropdown;
        }
    }

    public function get_up3_terdampak($gangguan_id = null, $up3 = null)
    {
        if($up3){
            $this->db->where('b.up3', $up3);
        }

        $this->db->distinct();
        $this->db->select('b.*');
        $this->db->from('informasi a');
        $this->db->join('pelanggan b', 'a.pelanggan_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->where('a.gangguan_id', $gangguan_id);
        $this->db->group_by('b.up3');

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }
    
    public function get_ulp_terdampak($gangguan_id = null, $up3 = null)
    {
        if($up3){
            $this->db->where('b.up3', $up3);
        }

        $this->db->distinct();
        $this->db->select('b.*');
        $this->db->from('informasi a');
        $this->db->join('pelanggan b', 'a.pelanggan_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->where('a.gangguan_id', $gangguan_id);
        $this->db->group_by('b.ulp');

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

}

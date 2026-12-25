<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Informasi_m extends MY_Model
{
    public $table = 'gangguan'; // you MUST mention the table name
    public $primary_key = 'a.id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('b.penyulang', null, null, null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('b.penyulang'); //set kolom field database pada datatable untuk pencarian
    public $order = array('a.id' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
        $this->load->helper('my_helper');
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $ulp_id = cek_ulp_id($this->session->userdata('username'))->id;

        $this->db->where('a.progress', 1);
        $this->db->where('b.ulp', $ulp_id);

        $this->db->select('a.*, b.up3, b.ulp, b.beban');
        $this->db->from('penyulang_terdampak a');
        $this->db->join('penyulang b', 'a.penyulang_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);

        $i = 0;
        foreach ($this->column_search as $item) // loop column 
        {
            if ($_POST['search']['value']) // if datatable send POST for search
            {
                if ($i === 0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function count_filtered()
    {
        $this->_get_datatables_query();

        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $ulp_id = cek_ulp_id($this->session->userdata('username'))->id;

        $this->db->where('a.progress', 1);
        $this->db->where('b.ulp', $ulp_id);

        $this->db->from('penyulang_terdampak a');
        $this->db->join('penyulang b', 'a.penyulang_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);

        return $this->db->count_all_results();
    }

    //urusan lawan ambil data
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->where('a.deleted_at', NULL);
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function get_id($id = null)
    {
        $this->db->where('id', $id);
        $this->db->where('deleted_at', NULL);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    public function insert_data($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }


    public function update_data($data = null, $id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
        return $this->db->affected_rows();
    }



    public function update_terdampak_pelanggan_penyulang($data = null, $penyulang_id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('penyulang_id', $penyulang_id);
        $this->db->update('pelanggan', $data);
        return $this->db->affected_rows();
    }


    public function update_penyulang_tutup($data = null, $id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('id', $id);
        $this->db->update('penyulang_terdampak', $data);
        return $this->db->affected_rows();
    }

    public function delete_data($id = null)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

}

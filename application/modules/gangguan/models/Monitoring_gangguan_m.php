<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoring_gangguan_m extends MY_Model
{
    public $table = 'pelanggan'; // you MUST mention the table name
    public $primary_key = 'a.id'; // you MUST mention the primary key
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

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $gangguan_id = isset($_POST['gangguan_id']) ? $_POST['gangguan_id'] : NULL;

        $this->db->select('a.*, b.gangguan_id');
        $this->db->from('pelanggan a');
        $this->db->join('penyulang_terdampak b', 'b.penyulang_id = a.penyulang_id', 'LEFT');
        $this->db->where('a.deleted_at', null);
        $this->db->where('b.deleted_at', null);
        $this->db->where('b.gangguan_id', $gangguan_id);

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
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
        $gangguan_id = isset($_POST['gangguan_id']) ? $_POST['gangguan_id'] : NULL;

        $this->db->from('pelanggan a');
        $this->db->join('penyulang_terdampak b', 'b.penyulang_id = a.penyulang_id', 'LEFT');
        $this->db->where('a.deleted_at', null);
        $this->db->where('b.deleted_at', null);
        $this->db->where('b.gangguan_id', $gangguan_id);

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

    public function insert_users($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('users', $data);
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

    public function update_gangguan($data = null, $id = null)
    {
        $data['tutup'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('id', $id);
        $this->db->update('gangguan', $data);
        return $this->db->affected_rows();
    }

    public function delete_data($id = null)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

    // Get
    public function get_kategori_pelanggan_filter()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->group_by('id');

        $sql = $this->db->get('kategori_pelanggan');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Kategori Pelanggan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->kategori;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Tidak ada data';
            return $dropdown;
        }
    }

    public function get_penyulang()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->group_by('id');

        $sql = $this->db->get('penyulang');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Penyulang';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->penyulang;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Tidak ada data';
            return $dropdown;
        }
    }
}

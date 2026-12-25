<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_m extends MY_Model
{
    public $table = 'gangguan'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('gangguan', null, null, null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('gangguan'); //set kolom field database pada datatable untuk pencarian
    public $order = array('id' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    public function get_new()
    {
        $record = new stdClass();
        $record->id = '';
        $record->tanggal = '';
        $record->buka = '';
        $record->gangguan = '';
        $record->kategori_gangguan_id = '';
        $record->tipe = 1;
        $record->status = 1;

        return $record;
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        // $this->db->where('status', 1);
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('buka', 'DESC');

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
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        // $this->db->where('status', 1);

        return $this->db->count_all_results();
    }

    //urusan lawan ambil data
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->where('deleted_at', NULL);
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

    public function insert_gangguan($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('gangguan', $data);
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
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('id', $id);
        $this->db->update('gangguan', $data);
        return $this->db->affected_rows();
    }

    public function update_last_gangguan()
    {
        $this->db->select_max('id');
        $this->db->where('status', 1);
        $result = $this->db->get('gangguan')->row();

        if (!empty($result) && $result->id) {
            $this->db->where('id', $result->id);
            $this->db->update('gangguan', ['status' => 0]);

            return true;
        }
        return false;
    }

    public function update_pelanggan($data = null, $gangguan_id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('gangguan_id', $gangguan_id);
        $this->db->update('pelanggan', $data);
        return $this->db->affected_rows();
    }

    public function update_terdampak_pelanggan($data = null, $penyulang_id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where_in('penyulang_id', $penyulang_id);

        $this->db->update('pelanggan', $data);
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

    public function update_penyulang_terdampak($data = null, $id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('gangguan_id', $id);
        $this->db->update('penyulang_terdampak', $data);
        return $this->db->affected_rows();
    }

    public function update_pelanggan_terdampak($data = null, $id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('gangguan_id', $id);
        $this->db->update('pelanggan_terdampak', $data);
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

    public function delete_pelanggan_terdampak($id = null)
    {
        $this->db->where('id', $id);
        $this->db->update('pelanggan_terdampak', array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

    public function insert_penyulang_terdampak_batch($data = null)
    {
        return $this->db->insert_batch('penyulang_terdampak', $data);
    }

    public function insert_penyulang_terdampak($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('penyulang_terdampak', $data);
        return $this->db->insert_id();
    }

    public function insert_pelanggan_terdampak_batch($data = null)
    {
        return $this->db->insert_batch('pelanggan_terdampak', $data);
    }

    public function insert_pelanggan_terdampak($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('pelanggan_terdampak', $data);
        return $this->db->insert_id();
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

    public function get_gangguan_id($gangguan_id)
    {
        $this->db->where('id', $gangguan_id);
        $this->db->where('deleted_at', NULL);
        $query = $this->db->get('gangguan');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

    public function get_kategori_gangguan()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('kategori', 'asc');
        $sql = $this->db->get('kategori_gangguan');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = '-- Pilih Kategori Penyebab Gangguan';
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
        $this->db->order_by('penyulang', 'asc');
        $sql = $this->db->get('penyulang');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_penyulang_gangguan_id($gangguan_id)
    {
        $this->db->select('a.*, b.progress');
        $this->db->from('penyulang a');
        $this->db->join('penyulang_terdampak b', 'a.id = b.penyulang_id', 'LEFT');
        $this->db->where('b.gangguan_id', $gangguan_id);
        $this->db->where('a.deleted_at', NULL);

        $this->db->order_by('a.penyulang', 'asc');

        $sql = $this->db->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_penyulang_terdampak_id($gangguan_id = null)
    {
        $this->db->where('gangguan_id', $gangguan_id);

        $this->db->where('deleted_at', NULL);
        $this->db->where('progress', 1);
        $query = $this->db->get('penyulang_terdampak');
        if ($query->num_rows() > 0) {
            $penyulang = [];
            foreach ($query->result() as $row) {
                $penyulang[] = $row->penyulang_id;
            }
            return $penyulang;
        } else {
            return FALSE;
        }
    }

    public function get_pelanggan_penyulang($penyulang_id = null)
    {
        $this->db->where_in('penyulang_id', $penyulang_id);

        $this->db->where('deleted_at', NULL);
        $query = $this->db->get('pelanggan');
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

    public function get_pelanggan_terdampak($gangguan_id = null)
    {
        $this->db->select('a.*');
        $this->db->from('pelanggan a');
        $this->db->join('pelanggan_terdampak b', 'a.id = b.pelanggan_id', 'LEFT');
        $this->db->where('b.gangguan_id', $gangguan_id);
        $this->db->where('a.deleted_at', NULL);

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

    // CEK DATA
    public function cek_penyulang_terdampak_data($id = null)
    {
        if ($id) {
            $this->db->where('gangguan_id !=', $id);
        }

        $result = $this->db->select('penyulang_id')
            ->where('deleted_at', null)
            ->where('progress', 1)
            ->get('penyulang_terdampak')
            ->result();

        return array_column($result, 'penyulang_id');
    }

    public function cek_penyulang_terdampak($gangguan_id = null)
    {
        $this->db->where('gangguan_id', $gangguan_id);
        $this->db->where('progress', 1);

        $existing_data = $this->db->get('penyulang_terdampak')->result_array();
        return array_column($existing_data, 'penyulang_id');
    }


    public function cek_pelanggan_terdampak($gangguan_id = null)
    {
        $this->db->where('gangguan_id', $gangguan_id);

        $existing_data = $this->db->get('pelanggan_terdampak')->result_array();
        return array_column($existing_data, 'pelanggan_id');
    }

    public function cek_pelanggan_sudah_terdampak($gangguan_id = null, $pelanggan_id = null)
    {
        $this->db->where('gangguan_id', $gangguan_id);
        $this->db->where('pelanggan_id', $pelanggan_id);
        $query = $this->db->count_all_results('pelanggan_terdampak') > 0;

        return $query;
    }

    public function cek_pelanggan_tidak_terdampak($penyulang_id = null)
    {
        $this->db->where_not_in('penyulang_id', $penyulang_id);

        $existing_data = $this->db->get('pelanggan')->result_array();
        return array_column($existing_data, 'id');
    }
}

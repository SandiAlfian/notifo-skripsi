<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar_m extends MY_Model
{
    public $table = 'pelanggan'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array(null, 'nama', null, null, 'tarif', 'hp', 'uid', 'up3', 'ulp', null, null, null, null, null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('nama', 'idpel', 'hp'); //set kolom field database pada datatable untuk pencarian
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
        $record->nama = '';
        $record->idpel = '';
        $record->tarif = '';
        $record->daya = '';
        $record->hp = '';
        $record->zona = '';
        $record->uid = '';
        $record->up3 = '';
        $record->ulp = '';
        $record->penyulang_id = '';
        $record->gardu = '';
        $record->segmen_id = '';
        $record->kategori_pelanggan_id = '';
        $record->kategori_unit_id = '';
        $record->pic_id = '';

        return $record;
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $up3  = isset($_POST['up3']) ? $_POST['up3'] : NULL;
        $ulp  = isset($_POST['ulp']) ? $_POST['ulp'] : NULL;
        $penyulang  = isset($_POST['penyulang']) ? $_POST['penyulang'] : NULL;
        $kategori_pelanggan  = isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

        // Array untuk menampung semua kondisi
        $filters = array();

        // Tambahkan kondisi sesuai dengan variabel yang ada
        if ($up3) {
            $filters['up3'] = $up3;
        }

        if ($ulp) {
            $filters['ulp'] = $ulp;
        }

        if ($penyulang) {
            $filters['penyulang_id'] = $penyulang;
        }

        if ($kategori_pelanggan) {
            $filters['kategori_pelanggan_id'] = $kategori_pelanggan;
        }

        // Tambahkan filter tambahan untuk kombinasi tertentu
        if ($up3 && $ulp && $kategori_pelanggan && $penyulang) {
            $filters['up3'] = $up3;
            $filters['ulp'] = $ulp;
            $filters['kategori_pelanggan_id'] = $kategori_pelanggan;
            $filters['penyulang_id'] = $penyulang;
        }

        // Terapkan semua filter ke query
        foreach ($filters as $key => $value) {
            $this->db->where($key, $value);
        }


        $this->db->from($this->table);
        $this->db->where('deleted_at', null);
        $this->db->order_by('idpel', 'asc');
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

    public function insert_daya($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('daya', $data);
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

    public function delete_data($id = null)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

    // Get
    public function get_up3_filter()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('up3', 'asc');
        $this->db->order_by('id', 'asc');
        $sql = $this->db->get('up3');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Unit UP3';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->up3;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Data belum tersedia';
            return $dropdown;
        }
    }

    public function get_ulp_filter()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('ulp', 'asc');
        $this->db->order_by('id', 'asc');
        $sql = $this->db->get('ulp');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Unit ULP';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->ulp;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Data belum tersedia';
            return $dropdown;
        }
    }

    public function get_penyulang_filter()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('penyulang', 'asc');
        $this->db->order_by('id', 'asc');
        $sql = $this->db->get('penyulang');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Penyulang';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->penyulang;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Data belum tersedia';
            return $dropdown;
        }
    }

    public function get_kategori_pelanggan_filter()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('segmen_id', 'ASC');
        $this->db->group_by('id');

        $sql = $this->db->get('kategori_pelanggan');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Kategori Pelanggan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->kategori;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Data belum tersedia';
            return $dropdown;
        }
    }

    public function get_tarif()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('tarif', 'asc');

        $sql = $this->db->get('tarif');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Tarif';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->tarif;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Data belum tersedia';
            return $dropdown;
        }
    }


    public function get_up3()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('up3', 'asc');

        $sql = $this->db->get('up3');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Unit UP3';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->up3;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Data belum tersedia';
            return $dropdown;
        }
    }

    public function get_ulp($up3_id = null)
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('up3_id', $up3_id);
        $sql = $this->db->get('ulp');

        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_ulp_id($ulp_id = null)
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('id', $ulp_id);
        $sql = $this->db->get('ulp');

        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    public function get_penyulang($ulp = null)
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('ulp', $ulp);
        $this->db->order_by('penyulang', 'asc');
        $sql = $this->db->get('penyulang');

        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_penyulang_id($penyulang_id = null)
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('id', $penyulang_id);
        $sql = $this->db->get('penyulang');

        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    public function get_tahap_id($penyulang_id)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('id', $penyulang_id);
        $sql = $this->db->get('penyulang');
        if ($sql->num_rows() > 0) {
            return $sql->row('tahap_id');
        } else {
            return FALSE;
        }
    }

    public function get_segmen($segmen)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('segmen', $segmen);
        $this->db->order_by('id', 'asc');
        $sql = $this->db->get('segmen');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_daya()
    {
        $this->db->where('deleted_at', null);
        $this->db->order_by('daya', 'asc');
        $sql = $this->db->get('daya');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_segmen_id($segmen_id)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('id', $segmen_id);
        $this->db->order_by('id', 'asc');
        $sql = $this->db->get('segmen');
        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    public function get_kategori_pelanggan($segmen_id)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('segmen_id', $segmen_id);
        $this->db->order_by('segmen_id', 'asc');
        $this->db->order_by('kategori', 'asc');
        $sql = $this->db->order_by('segmen_id', 'ASC')->get('kategori_pelanggan');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_kategori_pelanggan_id($kategori_pelanggan_id)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('id', $kategori_pelanggan_id);
        $sql = $this->db->order_by('kategori', 'ASC')->get('kategori_pelanggan');
        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    // CEK DATA
    public function cek_daya($daya)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('daya', $daya);
        $sql = $this->db->get('daya');
        if ($sql->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    // REKAP
    public function get_rekap_data($up3 = null, $ulp = null, $penyulang = null, $kategori_pelanggan = null)
    {
        $up3  = isset($_POST['up3']) ? $_POST['up3'] : NULL;
        $ulp  = isset($_POST['ulp']) ? $_POST['ulp'] : NULL;
        $penyulang  = isset($_POST['penyulang']) ? $_POST['penyulang'] : NULL;
        $kategori_pelanggan  = isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

        // Array untuk menampung semua kondisi
        $filters = array();

        // Tambahkan kondisi sesuai dengan variabel yang ada
        if ($up3) {
            $filters['up3'] = $up3;
        }

        if ($ulp) {
            $filters['ulp'] = $ulp;
        }

        if ($penyulang) {
            $filters['penyulang_id'] = $penyulang;
        }

        if ($kategori_pelanggan) {
            $filters['kategori_pelanggan_id'] = $kategori_pelanggan;
        }

        // Tambahkan filter tambahan untuk kombinasi tertentu
        if ($up3 && $ulp && $kategori_pelanggan && $penyulang) {
            $filters['up3'] = $up3;
            $filters['ulp'] = $ulp;
            $filters['kategori_pelanggan_id'] = $kategori_pelanggan;
            $filters['penyulang_id'] = $penyulang;
        }

        // Terapkan semua filter ke query
        foreach ($filters as $key => $value) {
            $this->db->where($key, $value);
        }


        $this->db->from($this->table);
        $this->db->where('deleted_at', null);
        $this->db->order_by('idpel', 'asc');

        $sql = $this->db->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
}

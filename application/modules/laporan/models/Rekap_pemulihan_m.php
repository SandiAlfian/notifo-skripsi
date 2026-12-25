<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_pemulihan_m extends MY_Model
{
    public $table = 'gangguan'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('kategori_gangguan_id', null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('kategori_gangguan_id'); //set kolom field database pada datatable untuk pencarian
    public $order = array('id' => 'desc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
        $tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;

        if ($bulan) {
            $this->db->where('MONTH(tanggal)', $bulan);
        }

        if ($tahun) {
            $this->db->where('YEAR(tanggal)', $tahun);
        }

        $this->db->select('*, count(id) as jumlah_terdampak');
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '0');
        $this->db->order_by('jumlah_terdampak', 'DESC');
        $this->db->order_by('kategori_gangguan_id', 'ASC');
        $this->db->group_by('kategori_gangguan_id');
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
        $this->db->select('COUNT(DISTINCT kategori_gangguan_id) as total', false);
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '0');

        $query = $this->db->get();
        return $query->row()->total;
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

    public function get_all_data()
    {
        $bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
        $tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;

        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '0');

        if ($bulan) {
            $this->db->where('MONTH(tanggal)', $bulan);
        }
        if ($tahun) {
            $this->db->where('YEAR(tanggal)', $tahun);
        }

        return $this->db->get()->result();
    }


    // GET
    public function get_rekap_data($tanggal = null)
    {
        $bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
        $tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;
        $kategori_pelanggan  = isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

        if ($bulan) {
            $this->db->where('MONTH(tanggal)', $bulan);
        }

        if ($tahun) {
            $this->db->where('YEAR(tanggal)', $tahun);
        }

        if ($kategori_pelanggan) {
            $this->db->where('a.kategori_pelanggan_id', $kategori_pelanggan);
        }

        $this->db->select('*, count(id) as jumlah_terdampak');
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '0');
        $this->db->order_by('jumlah_terdampak', 'DESC');
        $this->db->order_by('kategori_gangguan_id', 'ASC');
        $this->db->group_by('kategori_gangguan_id');

        $sql = $this->db->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function filter_tahun()
    {
        $this->db->select('DISTINCT YEAR(tanggal) AS tahun', false);
        $this->db->from('gangguan');
        $query = $this->db->get();
        return $query->result();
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
            $dropdown[''] = 'Tidak ada data';
            return $dropdown;
        }
    }
}

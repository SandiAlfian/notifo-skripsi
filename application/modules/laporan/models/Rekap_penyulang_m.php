<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_penyulang_m extends MY_Model
{
    public $table = 'penyulang'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('a.penyulang', null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('a.penyulang'); //set kolom field database pada datatable untuk pencarian
    public $order = array('a.penyulang' => 'asc'); //order baku 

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
        $up3    = isset($_POST['up3']) ? $_POST['up3'] : NULL;

        if ($bulan) {
            $this->db->where('MONTH(b.created_at)', $bulan);
        }

        if ($tahun) {
            $this->db->where('YEAR(b.created_at)', $tahun);
        }

        if ($up3) {
            $this->db->where('a.up3', $up3);
        }

        $this->db->select('a.*, count(b.id) as jumlah_terdampak, b.penyulang_id');
        $this->db->from('penyulang a');
        $this->db->join('penyulang_terdampak b', 'a.id = b.penyulang_id', 'RIGHT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->group_by('b.penyulang_id');
        $this->db->order_by('jumlah_terdampak', 'DESC');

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
        $this->db->select('COUNT(DISTINCT b.penyulang_id) as total', false);
        $this->db->from('penyulang a');
        $this->db->join('penyulang_terdampak b', 'a.id = b.penyulang_id', 'INNER');
        $this->db->where('a.deleted_at', NULL);

        $query = $this->db->get();
        return $query->row()->total;
    }


    //urusan lawan ambil data
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->where('a.deleted_at', NULL);
        // $this->db->where('status', '0');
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

        if ($bulan) {
            $this->db->where('MONTH(created_at)', $bulan);
        }

        if ($tahun) {
            $this->db->where('YEAR(created_at)', $tahun);
        }


        $this->db->from('penyulang_terdampak');
        $this->db->where('deleted_at', NULL);
        $this->db->where('progress', '0');

        return $this->db->get()->result();
    }

    // GET
    public function get_rekap_data($tanggal = null)
    {
        $bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
        $tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;
        $up3    = isset($_POST['up3']) ? $_POST['up3'] : NULL;

        if ($bulan) {
            $this->db->where('MONTH(b.created_at)', $bulan);
        }

        if ($tahun) {
            $this->db->where('YEAR(b.created_at)', $tahun);
        }

        if ($up3) {
            $this->db->where('a.up3', $up3);
        }

        $this->db->select('a.*, count(b.id) as jumlah_terdampak, b.penyulang_id');
        $this->db->from('penyulang a');
        $this->db->join('penyulang_terdampak b', 'a.id = b.penyulang_id', 'RIGHT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->group_by('b.penyulang_id');
        $this->db->order_by('jumlah_terdampak', 'DESC');
        $this->db->order_by('a.penyulang', 'asc');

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

    public function get_up3_filter()
    {
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('id', 'ASC');
        $this->db->group_by('id');

        $sql = $this->db->get('up3');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Unit UP3';
            foreach ($sql->result() as $row) {
                $dropdown[$row->id] = $row->up3;
            }
            return $dropdown;
        } else {
            $dropdown[''] = 'Tidak ada data';
            return $dropdown;
        }
    }
}

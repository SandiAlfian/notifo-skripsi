<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_wilayah_m extends MY_Model
{
    public $table = 'laporan_masyarakat'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('provinsi', 'kab_kota', 'kecamatan', null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('provinsi', 'kab_kota', 'kecamatan'); //set kolom field database pada datatable untuk pencarian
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
        $provinsi  = isset($_POST['provinsi']) ? $_POST['provinsi'] : NULL;
        $kab_kota  = isset($_POST['kab_kota']) ? $_POST['kab_kota'] : NULL;
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;

        if ($provinsi) {
            $this->db->where('provinsi', $provinsi);
        }

        if ($kab_kota) {
            $this->db->where('kab_kota', $kab_kota);
        }
        
        if ($kecamatan) {
            $this->db->where('kecamatan', $kecamatan);
        }

        $this->db->select('*, count(id) as jumlah_terdampak');
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '1');
        $this->db->order_by('jumlah_terdampak', 'DESC');
        $this->db->order_by('provinsi', 'ASC');
        $this->db->order_by('kab_kota', 'ASC');
        $this->db->order_by('kecamatan', 'ASC');
        $this->db->group_by('kecamatan');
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
        $this->db->select('COUNT(DISTINCT kecamatan) as total', false);
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->where('status', '1');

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

    // GET
    public function get_rekap_data($provinsi = null, $kab_kota = null, $kecamatan = null)
    {
         if ($provinsi) {
            $this->db->where('provinsi', $provinsi);
        }

        if ($kab_kota) {
            $this->db->where('kab_kota', $kab_kota);
        }
        
        if ($kecamatan) {
            $this->db->where('kecamatan', $kecamatan);
        }

        $this->db->select('*, count(id) as jumlah_terdampak');
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);
        $this->db->order_by('jumlah_terdampak', 'DESC');
        $this->db->order_by('provinsi', 'ASC');
        $this->db->order_by('kab_kota', 'ASC');
        $this->db->order_by('kecamatan', 'ASC');
        $this->db->group_by('kecamatan');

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

    public function provinsi()
    {
        $jsonData = file_get_contents(FCPATH . 'assets/json/provinsi.json');
        $data = json_decode($jsonData, true);

        return $data;
    }

    public function kab_kota($provinsi_id = null)
    {
        // Membaca file JSON Kabupaten/Kota
        $jsonData = file_get_contents(FCPATH . 'assets/json/kab_kota.json');
        $data = json_decode($jsonData, true);

        // Filter data kecamatan berdasarkan provinsi_id
        $filteredData = array_filter($data, function ($kecamatan) use ($provinsi_id) {
            return $kecamatan['provinsi_id'] == $provinsi_id;
        });

        return array_values($filteredData); // Mengembalikan array yang telah difilter
    }

    public function kecamatan($kab_kota_id = null)
    {
        // Membaca file JSON kecamatan
        $jsonData = file_get_contents(FCPATH . 'assets/json/kecamatan.json');
        $data = json_decode($jsonData, true);

        // Filter data kecamatan berdasarkan kab_kota_id
        $filteredData = array_filter($data, function ($kecamatan) use ($kab_kota_id) {
            return $kecamatan['kab_kota_id'] == $kab_kota_id;
        });

        return array_values($filteredData); // Mengembalikan array yang telah difilter
    }
}

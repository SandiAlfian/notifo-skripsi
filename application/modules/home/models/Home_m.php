<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home_m extends MY_Model
{
	public $table = 'laporan_masyarakat';

	public function __construct()
	{
		parent::__construct();
	}

	public function cek_pelanggan($idpel, $nama)
	{
		$this->db->where('idpel', $idpel);
		$this->db->where('nama', $nama);
		return $this->db->get('pelanggan')->num_rows() > 0;
	}

	public function simpan_laporan($data)
	{
		return $this->db->insert('laporan_masyarakat', $data);
	}

	public function simpan_foto_base64($base64, $idpel)
	{
		if (empty($base64)) return null;

		// Buat nama file unik
		$nama_file = 'laporan_' . time() . '_' . $idpel . '.jpg';
		$path = FCPATH . 'uploads/laporan/' . $nama_file;

		// Hapus prefix data:image
		$base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
		$base64 = str_replace(' ', '+', $base64);

		$data_image = base64_decode($base64);

		// Pastikan folder tersedia
		$folder = FCPATH . 'uploads/laporan/';
		if (!is_dir($folder)) {
			mkdir($folder, 0755, true);
		}

		file_put_contents($path, $data_image);

		return $nama_file;
	}

	public function get_kategori_gangguan()
	{
		$this->db->where('deleted_at', NULL);
		$this->db->where_in('id', array('3', '4', '6', '7', '8'));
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

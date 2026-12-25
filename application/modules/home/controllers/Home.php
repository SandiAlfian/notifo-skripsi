<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'home/home/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('home_m', 'data');
	}

	public function index()
	{
		//echo password_hash('admin', PASSWORD_BCRYPT);

		$data['title'] 		= 'LAPORAN GANGGUAN LISTRIK OLEH MASYARAKAT';
		$data['record'] 	= FALSE;

		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$data['kategori_gangguan'] 	= $this->data->get_kategori_gangguan();
		$data['provinsi'] 			= $this->data->provinsi();

		$this->load->view($data['content'], $data);
	}

	public function cek_pelanggan()
	{
		$idpel = $this->input->post('idpel');
		$nama = $this->input->post('nama');

		$valid = $this->data->cek_pelanggan($idpel, $nama);
		echo json_encode(['valid' => $valid]);
	}

	public function kirim_laporan()
	{
		$idpel = $this->input->post('idpel');
		$foto_base64 = $this->input->post('foto_base64');

		// Simpan gambar & dapatkan nama file
		$nama_file = $this->data->simpan_foto_base64($foto_base64, $idpel);

		$data = [
			'waktu_lapor' 			=> date('Y-m-d H:i:s'),
			'idpel'      			=> $idpel,
			'nama'       			=> $this->input->post('nama'),
			'no_hp'       			=> $this->input->post('hp'),
			'kategori_gangguan_id'  => $this->input->post('kategori'),
			'provinsi'     			=> $this->input->post('provinsi'),
			'kab_kota'     			=> $this->input->post('kab_kota'),
			'kecamatan'     		=> $this->input->post('kecamatan'),
			'alamat'     			=> $this->input->post('alamat'),
			'foto'       			=> $nama_file,
			'latitude'   			=> $this->input->post('latitude'),
			'longitude'  			=> $this->input->post('longitude'),
			'created_at' 			=> date('Y-m-d H:i:s')
		];

		$this->data->simpan_laporan($data);

		echo json_encode(['success' => true]);
	}

	public function kab_kota()
	{
		$provinsi_id = $this->input->post('provinsi_id');

		$kab_kota = $this->data->kab_kota($provinsi_id);

		echo json_encode($kab_kota);
	}

	public function kecamatan()
	{
		$kab_kota_id = $this->input->post('kab_kota_id');

		$kecamatan = $this->data->kecamatan($kab_kota_id);

		echo json_encode($kecamatan);
	}
}

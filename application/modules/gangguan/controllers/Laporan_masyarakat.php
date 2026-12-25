<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_masyarakat extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'gangguan/laporan_masyarakat/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('laporan_masyarakat_m', 'data');
		$this->load->helper('my_helper');
		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 			= 'Laporan Terdampak Gangguan Dari Masyarakat';
		$data['record'] 		= $this->data->get_gangguan();
		$data['content'] 		= $this->folder . 'default';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 		 	= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function detail($id = null)
	{

		$data['id'] 				 = $id;

		$data['record'] 			 = $this->data->get_id($id);
		$data['head'] 				 = 'Detail Laporan Masyarakat';
		$data['content'] 			 = $this->folder . '/detail';
		$data['style'] 			 	 = $this->folder . '/style';
		$data['js'] 				 = $this->folder . '/js';

		$this->load->view('template/default', $data);
	}

	public function ajax_list()
	{
		ini_set('memory_limit', '-1');
		$record	= $this->data->get_datatables();
		$data 	= array();
		$no 	= $_POST['start'];

		foreach ($record as $row) {
			$no++;

			$col = array();
			$col[] = $no;
			$col[] = ddMMMyyyy(date_only($row->waktu_lapor)) . '</br> <b> Jam : </b>' . time_only($row->waktu_lapor);
			$col[] = $row->nama . '<br>' . '<b>IDPEL : </b>' . $row->idpel . '<br>' . '<b>No.HP : </b>' . $row->no_hp;
			$col[] = kategori_gangguan($row->kategori_gangguan_id)->kategori;
			$col[] = status_laporan($row->status);
			$col[] = '<a class="btn btn-sm btn-flat btn-info" data-id="' . $row->id . '" data-toggle="modal" data-target="#modal-lokasi" id="getLokasi" title="Titik Lokasi Gangguan"><i class="fa fa-map-marker"></i> Titik Lokasi</a>';
			$col[] = '<a class="btn btn-sm btn-flat btn-info"  href="' . site_url('gangguan/laporan_masyarakat/detail/' . $row->id) . '" data-toggle="tooltip" title="Detail Laporan"><i class="fa fa-warning"></i> Detail Laporan</a>';


			$data[] = $col;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->data->count_all(),
			"recordsFiltered" => $this->data->count_filtered(),
			"data" => $data,
		);

		echo json_encode($output);
	}

	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}

	public function ajax_save()
	{
		$data = array(
			'tanggal' => date('Y-m-d'),
			'buka' => date('Y-m-d') . ' ' . $this->input->post('buka'),
			'gangguan' => $this->input->post('gangguan'),
			'kategori_gangguan_id' => $this->input->post('kategori_gangguan_id'),
			'tipe' => 2,
			'pelapor_id' => $this->input->post('pelapor_id'),
			'status' => 1,
		);

		if ($this->validation()) {
			$insert = $this->data->insert_gangguan($data);
			if ($insert) {
				if (array_key_exists("penyulang", $_POST)) {
					$penyulang = $this->input->post('penyulang');
					$pelanggan = $this->data->get_pelanggan_penyulang($this->input->post('penyulang'));

					$update_pelanggan_terdampak = $this->data->update_terdampak_pelanggan(array('terdampak' => '1'), $penyulang);

					if (!empty($penyulang)) {
						// Mengonversi data ke dalam format yang sesuai untuk insert_batch
						$penyulang_data = [];
						foreach ($penyulang as $check) {
							$penyulang_data[] = array('gangguan_id' => $insert, 'penyulang_id' => $check, 'buka' => date('Y-m-d') . ' ' . $this->input->post('buka'), 'progress' => 1, 'created_at' => date('Y-m-d H:i:s'));
						}
						$this->data->insert_penyulang_terdampak_batch($penyulang_data);
					}

					if ($pelanggan) {
						$pelanggan_data = [];
						foreach ($pelanggan as $idx) {
							$pelanggan_data[] = array('gangguan_id' => $insert, 'pelanggan_id' => $idx->id, 'created_at' => date('Y-m-d H:i:s'));
						}
						$this->data->insert_pelanggan_terdampak_batch($pelanggan_data);
					}


					$this->kirim_pesan_gangguan($insert);
					helper_log("add", "Menambah Data Laporan Gangguan");
				}
			}
		}
	}


	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Laporan Gangguan");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Laporan Gangguan");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		$data = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules("buka", "Waktu Gangguan", "trim|required");
		$this->form_validation->set_rules("gangguan", "Penyebab Gangguan", "trim|required");
		$this->form_validation->set_rules("kategori_gangguan_id", "Kategori Penyebab Gangguan", "trim|required");

		$this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');

		if ($this->form_validation->run()) {
			$data['success'] = true;
		} else {
			foreach ($_POST as $key => $value) {
				$data['messages'][$key] = form_error($key);
			}
		}
		echo json_encode($data);
		return $this->form_validation->run();
	}


	public function form_buat_laporan()
	{
		$id = $this->input->post('id');

		$data['id'] 	 			 = $id;
		$data['record'] 	 		 = $this->data->get_id($id);

		$data['kategori_gangguan'] 		= $this->data->get_kategori_gangguan();
		$data['penyulang'] 				= $this->data->get_penyulang();
		$data['penyulang_terdampak']	= $this->data->cek_penyulang_terdampak_data();

		$this->load->view('gangguan/laporan_masyarakat/form_laporan', $data);
	}

	public function titik_lokasi()
	{
		$id = $this->input->post('id');

		$data['id'] 	 			 = $id;
		$data['record'] 	 		 = $this->data->get_id($id);

		$this->load->view('gangguan/laporan_masyarakat/titik_lokasi', $data);
	}

	public function update_validasi()
	{
		$id     = $this->input->post('id');
		$status = $this->input->post('status');

		if (!$id || !in_array($status, ['1', '2'])) {
			echo json_encode(['success' => false, 'message' => 'Input tidak valid.']);
			return;
		}

		$update = $this->data->update_validasi($id, $status);

		echo json_encode([
			'success' => $update,
			'status' => $status,
			'message' => $update ? 'Status validasi diperbarui.' : 'Gagal memperbarui status.'
		]);
	}

	public function batalkan_validasi()
	{
		$id = $this->input->post('id');

		$update = $this->data->update_validasi($id, '0');

		echo json_encode([
			'success' => $update,
			'message' => $update ? 'Status validasi diperbarui.' : 'Gagal memperbarui status.'
		]);
	}

	public function kirim_pesan_gangguan($gangguan_id = null)
	{
		$gangguan = $this->data->get_gangguan_id($gangguan_id);
		$pelanggan = $this->data->get_pelanggan_terdampak($gangguan_id);

		if ($gangguan) {
			foreach ($pelanggan as $row) {
				date_default_timezone_set('Asia/Makassar');

				$pesan =
					"INFORMASI GANGGUAN JARINGAN LISTRIK\n\n" .

					"Tanggal : " . ddMMMyyyy($gangguan->tanggal) . "\n" .
					"Waktu   : " . ($row->zona == 'WITA' ? time_only($gangguan->buka) : time_only_wib($gangguan->buka)) . " " . ($row->zona == 'WITA' ? 'WITA' : 'WIB') . "\n\n" .

					"Kepada Yth.\n" .
					"Pelanggan PLN atas nama: " . $row->nama . "\n" .
					"IDPEL               : " . $row->idpel . "\n" .
					"Daya                : " . $row->daya . " kVA\n\n" .

					"Dengan hormat,\n\n" .

					"Kami sampaikan bahwa pada tanggal " . ddMMMyyyy($gangguan->tanggal) . " pukul " .
					($row->zona == 'WITA' ? time_only($gangguan->buka) : time_only_wib($gangguan->buka)) . " " .
					($row->zona == 'WITA' ? 'WITA' : 'WIB') . ", telah terjadi gangguan kelistrikan akibat " .
					$gangguan->gangguan . ". Gangguan ini berdampak pada pasokan listrik di lokasi Anda.\n\n" .

					"Saat ini, petugas PLN sedang melakukan penanganan dan upaya penormalan pasokan listrik secara bertahap guna meminimalkan durasi padam dan dampak yang ditimbulkan.\n\n" .

					"Hingga informasi ini diterbitkan, proses penanganan masih berlangsung. Kami mohon maaf atas ketidaknyamanan yang ditimbulkan dan terganggunya aktivitas Anda akibat kejadian ini.\n\n" .

					"Demikian informasi yang dapat kami sampaikan. Informasi lebih lanjut akan kami sampaikan pada kesempatan pertama.\n\n" .

					"Hormat kami,\n" .
					"Humas\n" .
					"PLN UID Kalselteng";


				$data = [
					"target" => $row->hp,
					"message" => $pesan,
				];

				// var_dump($data);

				$this->KirimPesan($data); // panggil fungsi kirim
			}
		} else {
			return false;
		}
	}

	// KIRIM PESAN
	private function KirimPesan($data)
	{
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://api.fonnte.com/send',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => array(
				'target' => $data['target'],
				'message' => $data['message'],
				'delay' => '2',
				'countryCode' => '62', //optional
			),
			CURLOPT_HTTPHEADER => array(
				'Authorization: 9ndEP9xQGod2AaYswKKz' //change TOKEN to your actual token
			),
		));

		$response = curl_exec($curl);
		curl_close($curl);

		// Jangan echo atau print apa pun
		$result = json_decode($response, true);
		return isset($result['status']) && $result['status'] == true;
	}
}

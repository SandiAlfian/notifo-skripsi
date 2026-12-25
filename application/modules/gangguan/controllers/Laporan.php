<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'gangguan/laporan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('laporan_m', 'data');
		$this->load->helper('my_helper');

		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 			= 'Laporan Terdampak Gangguan';
		$data['content'] 		= $this->folder . 'default';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 		 	= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function monitoring_gangguan($id = null)
	{

		$data['id'] 			 	 = $id;

		$data['record'] 			 = $this->data->get_id($id);
		$data['penyulang'] 			 = $this->data->get_penyulang_gangguan_id($id);
		$data['head'] 				 = 'Monitoring Dampak Gangguan';
		$data['content'] 			 = 'monitoring_gangguan/default';
		$data['js'] 				 = 'monitoring_gangguan/js';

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
			$col[] = ddMMMyyyy($row->tanggal) . ' | ' .  time_only($row->buka);
			$col[] = $row->gangguan;
			$col[] = kategori_gangguan($row->kategori_gangguan_id)->kategori;
			$col[] = $row->tipe == 1 ? 'Gangguan Internal' : 'Gangguan Eksternal';
			$col[] = $row->tutup != NULL ? ddMMMyyyy(date_only($row->tutup)) . ' | ' . time_only($row->tutup) : '-';
			$col[] = $row->tutup == NULL ? '<span class="text-danger">-</span>' : '<span class="text-danger">' . durasi_berlalu($row->buka, $row->tutup, $row->tutup) . '</span>';

			$total_penyulang_terdampak = jumlah_penyulang_gangguan($row->id, 0) + jumlah_penyulang_gangguan($row->id, 1);

			if ($total_penyulang_terdampak > 0) {
				$persentase = round((jumlah_penyulang_gangguan($row->id, 0) / $total_penyulang_terdampak) * 100, 2);

				if ($persentase == 0) {
					$warna = 'btn-danger'; // Merah
				} elseif ($persentase < 100) {
					$warna = 'btn-warning'; // Kuning
				} else {
					$warna = 'btn-success'; // Hijau
				}

				$col[] = '<label class="btn btn-sm btn-default ' . $warna . '">' . $persentase . '%</label>';
			} else {
				$col[] = '<label class="btn btn-sm btn-default btn-danger">0%</label>';
			}
			
			$col[] = '<a class="btn btn-sm btn-flat btn-info"  href="' . site_url('gangguan/laporan/monitoring_gangguan/' . $row->id) . '" data-toggle="tooltip" title="Detail Gangguan"><i class="fa fa-desktop"></i> Detail Gangguan</a>';
			
			if (cek_penyulang_tidak_nyala($row->id) == 0 && cek_status_gangguan($row->id)){
				$col[] = '<label class="btn btn-sm btn-default btn-default"> <i class="fa fa-info-circle"></i> Belum Verifikasi</label>';
			}else if(cek_penyulang_tidak_nyala($row->id) == 0 && !cek_status_gangguan($row->id)){
				$col[] = '<label class="btn btn-sm btn-default btn-default"> <i class="fa fa-info-circle"></i> Pemulihan Selesai</label>';
			}else{
				$col[] = '<a class="btn btn-sm btn-flat btn-warning" data-id="' . $row->id . '" data-toggle="modal" data-target="#modal-laporan" id="getEditLaporan" title="Ubah Laporan Gangguan"><i class="fa fa-edit"></i></a>
					  <a class="btn btn-sm btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';
			}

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
			'tipe' => 1,
			'status' => 1,
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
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

	public function ajax_update()
	{
		$id = $this->input->post('id');
		$data = array(
			'tanggal' => tgl_default($this->input->post('tanggal')),
			'buka' => tgl_default($this->input->post('tanggal')) . ' ' . $this->input->post('buka'),
			'gangguan' => $this->input->post('gangguan'),
			'kategori_gangguan_id' => $this->input->post('kategori_gangguan_id'),
			'tipe' => 1,
			'status' => 1,
		);

		if ($this->validation($id)) {
			$update = $this->data->update_data($data, $id);
			$current_time = date('Y-m-d H:i:s');

			$this->data->update_penyulang_terdampak([
				'buka' => tgl_default($this->input->post('tanggal')) . ' ' . $this->input->post('buka'),
				'updated_at' => $current_time,
			], $id);

			if ($update) {
				if (array_key_exists("penyulang", $_POST)) {
					$penyulang = $this->input->post('penyulang');
					$pelanggan = $this->data->get_pelanggan_penyulang($this->input->post('penyulang'));
					$update_pelanggan_terdampak = $this->data->update_terdampak_pelanggan(array('terdampak' => '1'), $penyulang);

					if (!empty($penyulang)) {
						// Mengonversi data ke dalam format yang sesuai untuk insert_batch
						$penyulang_data = [];
						foreach ($penyulang as $check) {
							$penyulang_data[] = array('gangguan_id' => $id, 'penyulang_id' => $check);
						}

						$cek_penyulang_terdampak = $this->data->cek_penyulang_terdampak($id);

						foreach ($penyulang as $value) {
							if (!in_array($value, $cek_penyulang_terdampak)) {
								// Filter data untuk memastikan tidak ada duplikat berdasarkan cek_penyulang_terdampak
								$filtered_penyulang = array_filter($penyulang_data, function ($penyulang) use ($cek_penyulang_terdampak) {
									return !in_array($penyulang['penyulang_id'], $cek_penyulang_terdampak);
								});


								// Periksa apakah data yang sudah difilter tidak kosong
								if (!empty($filtered_penyulang)) {
									// Jika belum ada, lakukan insert
									$this->data->insert_penyulang_terdampak([
										'gangguan_id' => $id,
										'penyulang_id' => $value,
										'buka' => tgl_default($this->input->post('tanggal')) . ' ' . $this->input->post('buka'),
										'progress' => 1,
										'created_at' => $current_time,
									]);
								}
							}
						}


						foreach ($cek_penyulang_terdampak as $value) {
							if (!in_array($value, $penyulang)) {
								$this->db->delete('penyulang_terdampak', array('gangguan_id' => $id, 'penyulang_id' => $value));
							}
						}
					}

					// Update Informasi Pesan Pelanggan Terdampak
					$cek_pelanggan_terdampak 		= $this->data->cek_pelanggan_terdampak($id);
					$cek_pelanggan_tidak_terdampak 	= $this->data->cek_pelanggan_tidak_terdampak($penyulang);

					$this->data->update_pelanggan_terdampak([
						'updated_at' => $current_time,
					], $id);

					if ($pelanggan) {
						$pelanggan_data = [];
						foreach ($pelanggan as $idx) {
							$pelanggan_data[] = array('gangguan_id' => $id, 'pelanggan_id' => $idx->id);
						}

						foreach ($pelanggan as $value) {
							// Filter data untuk memastikan tidak ada duplikat berdasarkan cek_pelanggan_terdampak
							$filtered_pelanggan = array_filter($pelanggan_data, function ($pelanggan) use ($cek_pelanggan_terdampak) {
								return !in_array($pelanggan['pelanggan_id'], $cek_pelanggan_terdampak);
							});

							// Periksa apakah data yang sudah difilter tidak kosong
							if (!empty($filtered_pelanggan)) {
								// Loop melalui data yang sudah difilter
								foreach ($filtered_pelanggan as $pelanggan) {
									// Periksa apakah kombinasi gangguan_id dan pelanggan_id sudah ada di database
									$cek_pelanggan_sudah_terdampak = $this->data->cek_pelanggan_sudah_terdampak($id, $pelanggan['pelanggan_id']);

									// Jika belum ada, lakukan insert
									if (!$cek_pelanggan_sudah_terdampak) {
										$this->data->insert_pelanggan_terdampak([
											'gangguan_id' => $id,
											'pelanggan_id' => $pelanggan['pelanggan_id'],
											'created_at' => $current_time,
										]);
									}
								}
							}
						}


						foreach ($cek_pelanggan_tidak_terdampak as $value) {
							if (!in_array($value, $pelanggan)) {
								$this->db->delete('pelanggan_terdampak', array('gangguan_id' => $id, 'pelanggan_id' => $value));
							}
						}
					}
				}


				$this->kirim_pesan_gangguan($id);

				helper_log("edit", "Merubah Data Laporan Gangguan");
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
		$data['kategori_gangguan'] 		= $this->data->get_kategori_gangguan();
		$data['penyulang'] 				= $this->data->get_penyulang();
		$data['penyulang_terdampak']	= $this->data->cek_penyulang_terdampak_data();

		$this->load->view('gangguan/laporan/form_insert', $data);
	}

	public function form_ubah_laporan()
	{
		$id = $this->input->post('id');

		$data['id']     				= $id;
		$data['kategori_gangguan'] 		= $this->data->get_kategori_gangguan();
		$data['penyulang'] 				= $this->data->get_penyulang();
		$data['penyulang_terdampak']	= $this->data->cek_penyulang_terdampak_data($id);
		$data['penyulang_data']   		= $this->data->get_penyulang_terdampak_id($id);

		$data['record'] = $this->data->get_id($id);

		$this->load->view('gangguan/laporan/form_update', $data);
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

					"Proses penanganan diperkirakan akan memakan waktu sekitar 1 hingga 3 jam, tergantung pada kondisi lapangan dan tingkat kerusakan yang terjadi.\n\n" .

					"Hingga informasi ini diterbitkan, proses penanganan masih berlangsung. Kami mohon maaf atas ketidaknyamanan yang ditimbulkan dan terganggunya aktivitas Anda akibat kejadian ini.\n\n" .

					"Demikian informasi yang dapat kami sampaikan. Informasi lebih lanjut akan kami sampaikan pada kesempatan pertama.\n\n".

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

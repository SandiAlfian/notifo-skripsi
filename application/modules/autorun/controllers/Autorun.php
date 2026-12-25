<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Autorun extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'autorun/autorun/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('autorun_m', 'data');
		$this->load->helper('my_helper');
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Auto Running Data';
		$data['content'] 	= $this->folder . 'default';

		$this->load->view('template/default', $data);
	}


	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}

	public function cek_jam_berlalu()
	{
		// PENGATURAN WAKTU BERLALU
		$gangguan  = $this->data->get_gangguan();
		if ($gangguan) {
			$waktu_sekarang = time();
			$tanggal_waktu_gangguan = $gangguan->buka;
			$waktu_gangguan = strtotime($tanggal_waktu_gangguan);

			$selisih_waktu = $waktu_sekarang - $waktu_gangguan;
			$kelipatan_jam = floor($selisih_waktu / 3600) * 3600;
			$wa2lx = $this->data->get_wa2l_abaikan($gangguan->id);

			if ($selisih_waktu >= $kelipatan_jam && $selisih_waktu <= $kelipatan_jam + 60) {
				$this->data->update_informasi(array('wa2l' => NULL, 'wa2l_abaikan' => $wa2lx + 1), $gangguan->id);

// 				$unit_informasi =  [
// 					['fullname' => 'unit 1', 'telpon' => '0859196416728'],
// 					// ['fullname' => 'unit 2', 'telpon' => '081234567890']
// 				];
// 				$unit_informasi = json_decode(json_encode($unit_informasi));

// 				// $unit_informasi = $this->data->get_users_informasi();


// 				foreach ($unit_informasi as $row) {
// 					$userkey = '69cdaa0f352c';
// 					$passkey = '859756347c1c4553294f5984';
// 					$telepon = $row->telpon;
// 					$message = 'Peringatan : ' . $row->fullname . '
	
// Update kondisi padam, cek NOTIFO (https://notifo.link)';
// 					$url = 'https://console.zenziva.net/wareguler/api/sendWA/';
// 					$curlHandle = curl_init();

// 					curl_setopt($curlHandle, CURLOPT_URL, $url);
// 					curl_setopt($curlHandle, CURLOPT_HEADER, 0);
// 					curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, 1);
// 					curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, 2);
// 					curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, 0);
// 					curl_setopt($curlHandle, CURLOPT_TIMEOUT, 30);
// 					curl_setopt($curlHandle, CURLOPT_POST, 1);
// 					curl_setopt($curlHandle, CURLOPT_POSTFIELDS, array(
// 						'userkey' => $userkey,
// 						'passkey' => $passkey,
// 						'to' => $telepon,
// 						'message' => $message
// 					));

// 					$results = json_decode(curl_exec($curlHandle), true);

// 					curl_close($curlHandle);
// 				}
			}
		}
	}

// 	public function menit_berlalu()
// 	{
// 		$gangguan  = $this->data->get_gangguan();

// 		if ($gangguan) {

// 			// PENGATURAN WAKTU BERLALU
// 			$waktu_sekarang = time();
// 			$waktu_sekarang = time();
//             $tanggal_waktu_gangguan = $gangguan->buka;
//             $waktu_gangguan = strtotime($tanggal_waktu_gangguan);

//             $berlalu_15_menit = $waktu_gangguan + (15 * 60);

// 			$cek_penyulang_tidak_nyala = $this->data->cek_penyulang_tidak_nyala($gangguan->id);
// 			if ($cek_penyulang_tidak_nyala <= 0 && $waktu_sekarang >= $berlalu_15_menit_tutup) {
// 				$this->data->update_gangguan(array('status' => '0'), $gangguan->id);

// 				$unit_informasi =  [
// 					['fullname' => 'unit 1', 'telpon' => '0859196416728'],
// 					// ['fullname' => 'unit 2', 'telpon' => '081234567890']
// 				];
// 				$unit_informasi = json_decode(json_encode($unit_informasi));

// 				// $unit_informasi = $this->data->get_users_informasi();


// 				foreach ($unit_informasi as $row) {
// 					$userkey = '69cdaa0f352c';
// 					$passkey = '859756347c1c4553294f5984';
// 					$telepon = $row->telpon;
// 					$message = 'Peringatan : ' . $row->fullname . '
	
// Sistem telah normal kembali, cek NOTIFO (https://notifo.link)';
// 					$url = 'https://console.zenziva.net/wareguler/api/sendWA/';
// 					$curlHandle = curl_init();

// 					curl_setopt($curlHandle, CURLOPT_URL, $url);
// 					curl_setopt($curlHandle, CURLOPT_HEADER, 0);
// 					curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, 1);
// 					curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, 2);
// 					curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, 0);
// 					curl_setopt($curlHandle, CURLOPT_TIMEOUT, 30);
// 					curl_setopt($curlHandle, CURLOPT_POST, 1);
// 					curl_setopt($curlHandle, CURLOPT_POSTFIELDS, array(
// 						'userkey' => $userkey,
// 						'passkey' => $passkey,
// 						'to' => $telepon,
// 						'message' => $message
// 					));

// 					$results = json_decode(curl_exec($curlHandle), true);

// 					curl_close($curlHandle);
// 				}
// 			}
// 		}
// 	}

	public function update_tutup_gangguan()
	{
		$gangguan  = $this->data->get_gangguan();

		if ($gangguan) {

			// PENGATURAN WAKTU BERLALU
			$waktu_sekarang = time();
			$tanggal_waktu_tutup = penyulang_terdampak_tutup($gangguan->id) != FALSE ? penyulang_terdampak_tutup($gangguan->id)->tutup : '-';
			$waktu_tutup = strtotime($tanggal_waktu_tutup);

			// CEK PENYULANG TIDAK NYALA
			$berlalu_15_menit_tutup = $waktu_tutup + (15 * 60);
			$cek_penyulang_tidak_nyala = $this->data->cek_penyulang_tidak_nyala($gangguan->id);
			if ($cek_penyulang_tidak_nyala <= 0 && $waktu_sekarang >= $berlalu_15_menit_tutup) {
				$this->data->update_gangguan(array('status' => '0'), $gangguan->id);

// 				$unit_informasi =  [
// 					['fullname' => 'unit 1', 'telpon' => '0859196416728'],
// 					// ['fullname' => 'unit 2', 'telpon' => '081234567890']
// 				];
// 				$unit_informasi = json_decode(json_encode($unit_informasi));

// 				// $unit_informasi = $this->data->get_users_informasi();


// 				foreach ($unit_informasi as $row) {
// 					$userkey = '69cdaa0f352c';
// 					$passkey = '859756347c1c4553294f5984';
// 					$telepon = $row->telpon;
// 					$message = 'Peringatan : ' . $row->fullname . '
	
// Sistem telah normal kembali, cek NOTIFO (https://notifo.link)';
// 					$url = 'https://console.zenziva.net/wareguler/api/sendWA/';
// 					$curlHandle = curl_init();

// 					curl_setopt($curlHandle, CURLOPT_URL, $url);
// 					curl_setopt($curlHandle, CURLOPT_HEADER, 0);
// 					curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, 1);
// 					curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, 2);
// 					curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, 0);
// 					curl_setopt($curlHandle, CURLOPT_TIMEOUT, 30);
// 					curl_setopt($curlHandle, CURLOPT_POST, 1);
// 					curl_setopt($curlHandle, CURLOPT_POSTFIELDS, array(
// 						'userkey' => $userkey,
// 						'passkey' => $passkey,
// 						'to' => $telepon,
// 						'message' => $message
// 					));

// 					$results = json_decode(curl_exec($curlHandle), true);

// 					curl_close($curlHandle);
// 				}
			}
		}
	}
}

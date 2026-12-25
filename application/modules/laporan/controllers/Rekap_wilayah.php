<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_wilayah extends CI_Controller
{



	public $folder = 'laporan/rekap_wilayah/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_wilayah_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');


		signin();
	}

	//halaman index
	public function index()
	{
		$data['head']        		= 'Rekap Wilayah Terdampak Gangguan';
		$data['content']     		= $this->folder . 'default';
		$data['style']       		= $this->folder . 'style';
		$data['js']          		= $this->folder . 'js';

		$data['provinsi'] 			= $this->data->provinsi();


		$this->load->view('template/default', $data);
	}

	public function ajax_list()
	{
		ini_set('memory_limit', '-1');
		$record    = $this->data->get_datatables();
		$data     = array();
		$no     = $_POST['start'];

		foreach ($record as $row) {
			$no++;
			$col = array();
			$col[] 	= $no;
			$col[]	= $row->provinsi;
			$col[]	= $row->kab_kota;
			$col[]	= $row->kecamatan;
			$col[]	= $row->jumlah_terdampak . ' x';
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

	public function export()
	{
		$provinsi  = isset($_POST['provinsi']) ? $_POST['provinsi'] : NULL;
		$kab_kota  = isset($_POST['kab_kota']) ? $_POST['kab_kota'] : NULL;
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;


		$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($provinsi) {
			$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN BULANAN - ' . $provinsi . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($kab_kota) {
			$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN TAHUNAN - ' . $kab_kota . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($kecamatan) {
			$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN TAHUNAN - ' . $kecamatan . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['export']       = 'excel';
		$data['filename']     = strtoupper($filename);
		$data['provinsi']     = $provinsi ? $provinsi : '-';
		$data['kab_kota']     = $kab_kota ? $kab_kota : '-';
		$data['kecamatan']    = $kecamatan ? $kab_kota : '-';
		$data['record']       = $this->data->get_rekap_data($provinsi, $kab_kota, $kecamatan);

		$this->load->view('laporan/rekap_wilayah/export', $data);
	}

	public function pdf()
	{
		$provinsi  = isset($_POST['provinsi']) ? $_POST['provinsi'] : NULL;
		$kab_kota  = isset($_POST['kab_kota']) ? $_POST['kab_kota'] : NULL;
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;


		$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($provinsi) {
			$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN BULANAN - ' . $provinsi . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($kab_kota) {
			$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN TAHUNAN - ' . $kab_kota . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($kecamatan) {
			$filename = 'REKAP WILAYAH TERDAMPAK GANGGUAN TAHUNAN - ' . $kecamatan . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['export']       = 'excel';
		$data['filename']     = strtoupper($filename);
		$data['provinsi']     = $provinsi ? $provinsi : '-';
		$data['kab_kota']     = $kab_kota ? $kab_kota : '-';
		$data['kecamatan']    = $kecamatan ? $kab_kota : '-';
		$data['record']       = $this->data->get_rekap_data($provinsi, $kab_kota, $kecamatan);


		$html = $this->load->view('laporan/rekap_wilayah/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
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

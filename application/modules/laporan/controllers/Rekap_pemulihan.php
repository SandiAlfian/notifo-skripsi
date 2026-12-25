<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_pemulihan extends CI_Controller
{



	public $folder = 'laporan/rekap_pemulihan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_pemulihan_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');


		signin();
	}

	//halaman index
	public function index()
	{
		$data['head']        		= 'Rekap Pemulihan Gangguan Per Kategori';
		$data['content']     		= $this->folder . 'default';
		$data['style']       		= $this->folder . 'style';
		$data['js']          		= $this->folder . 'js';
		$data['filter_tahun'] 		= $this->data->filter_tahun();


		$this->load->view('template/default', $data);
	}

	public function ajax_list()
	{
		ini_set('memory_limit', '-1');

		$record = $this->data->get_datatables(); // hasil data yang sudah di-group
		$all_data = $this->data->get_all_data(); // semua data mentah untuk hitung rata-rata

		// Hitung rata-rata durasi per kategori
		$durasi_rata2 = rata_rata_durasi_per_kategori($all_data);

		$data = [];
		$no = $_POST['start'];
		foreach ($record as $row) {
			$no++;

			$kategori = kategori_gangguan($row->kategori_gangguan_id)->kategori;
			$rata_durasi = isset($durasi_rata2[$kategori]) ? $durasi_rata2[$kategori] : '-';

			$col = [];
			$col[] = $no;
			$col[] = $kategori;
			$col[] = $rata_durasi;

			$data[] = $col;
		}

		$output = [
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->data->count_all(),
			"recordsFiltered" => $this->data->count_filtered(),
			"data" => $data,
		];

		echo json_encode($output);
	}




	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}

	public function export()
	{
		$bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
		$tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;

		$filename = 'REKAP KATEGORI PENYEBAB GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP KATEGORI PENYEBAB GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP KATEGORI PENYEBAB GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['export']       = 'excel';
		$data['filename']     = strtoupper($filename);
		$data['bulan']        = $bulan ? bulan($bulan) : '-';
		$data['tahun']        = $tahun ? $tahun : '-';
		$data['record']       = $this->data->get_rekap_data($bulan, $tahun);

		$this->load->view('laporan/rekap_pemulihan/export', $data);
	}

	public function pdf()
	{
		$bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
		$tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;

		$filename = 'REKAP KATEGORI PENYEBAB GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP KATEGORI PENYEBAB GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP KATEGORI PENYEBAB GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['export']       = 'pdf';
		$data['filename']     = strtoupper($filename);
		$data['bulan']        = $bulan ? bulan($bulan) : '-';
		$data['tahun']        = $tahun ? $tahun : '-';
		$data['all_data']     = $this->data->get_all_data();
		$data['record']       = $this->data->get_rekap_data($bulan, $tahun);


		$html = $this->load->view('laporan/rekap_pemulihan/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

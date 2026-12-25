<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_penyulang extends CI_Controller
{



	public $folder = 'laporan/rekap_penyulang/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_penyulang_m', 'data');
		$this->load->helper('my_helper');
		$this->load->helper('dashboard_helper');
		$this->load->library('pdfgenerator');

		signin();
	}

	//halaman index
	public function index()
	{
		$data['head']        = 'Rekap Penyulang Terdampak Gangguan';
		$data['content']     = $this->folder . 'default';
		$data['style']       = $this->folder . 'style';
		$data['js']          = $this->folder . 'js';
		$data['filter_tahun'] = $this->data->filter_tahun();
		$data['up3'] = $this->data->get_up3_filter();


		$this->load->view('template/default', $data);
	}

	public function ajax_list()
	{
		ini_set('memory_limit', '-1');
		$record    = $this->data->get_datatables();
		$data     = array();
		$no     = $_POST['start'];

		$all_data = $this->data->get_all_data(); // semua data mentah untuk hitung rata-rata

		// Hitung rata-rata durasi per penyulang
		$durasi_rata2 = rata_rata_durasi_per_penyulang($all_data);

		foreach ($record as $row) {

			$penyulang = penyulang($row->penyulang_id);
			$rata_durasi = isset($durasi_rata2[$penyulang]) ? $durasi_rata2[$penyulang] : '-';

			$no++;
			$col = array();
			$col[] = $no;
			$col[] = $row->penyulang;
			$col[] = $row->beban;
			$col[] = up3($row->up3);
			$col[] = ulp($row->ulp);
			$col[] = $row->jumlah_terdampak . 'x Terdampak Padam';
			$col[] = $rata_durasi;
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
		$bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
		$tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;
		$up3  	= isset($_POST['up3']) ? $_POST['up3'] : NULL;

		$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($up3) {
			$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN UNIT UP3 - ' . $up3 . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		$all_data = $this->data->get_all_data(); // semua data mentah untuk hitung rata-rata

		$data['export']       		= 'excel';
		$data['filename']     		= strtoupper($filename);
		$data['bulan']       		= $bulan ? bulan($bulan) : '-';
		$data['tahun']        		= $tahun ? $tahun : '-';
		$data['up3'] 				= $up3 ? unit($up3) : '-';
		$data['durasi_rata2'] 		= rata_rata_durasi_per_penyulang($all_data);
		$data['record']      		= $this->data->get_rekap_data($bulan, $tahun, $up3);

		$this->load->view('laporan/rekap_penyulang/export', $data);
	}

	public function pdf()
	{
		$bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
		$tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;
		$up3  	= isset($_POST['up3']) ? $_POST['up3'] : NULL;

		$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($up3) {
			$filename = 'REKAP PENYULANG TERDAMPAK GANGGUAN UNIT UP3 - ' . $up3 . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$all_data = $this->data->get_all_data(); // semua data mentah untuk hitung rata-rata

		$data['export']      		= 'pdf';
		$data['filename']   		= strtoupper($filename);
		$data['bulan']       		= $bulan ? bulan($bulan) : '-';
		$data['tahun']        		= $tahun ? $tahun : '-';
		$data['up3'] 				= $up3 ? unit($up3) : '-';
		$data['durasi_rata2'] 		= rata_rata_durasi_per_penyulang($all_data);
		$data['record']      		= $this->data->get_rekap_data($bulan, $tahun, $up3);

		$html = $this->load->view('laporan/rekap_penyulang/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

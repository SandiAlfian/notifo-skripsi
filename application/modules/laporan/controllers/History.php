<?php
defined('BASEPATH') or exit('No direct script access allowed');

class History extends CI_Controller
{



	public $folder = 'laporan/history/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('history_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');


		signin();
	}

	//halaman index
	public function index()
	{
		$data['head']        = 'Rekap History Laporan Gangguan';
		$data['content']     = $this->folder . 'default';
		$data['style']       = $this->folder . 'style';
		$data['js']          = $this->folder . 'js';
		$data['filter_tahun'] = $this->data->filter_tahun();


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
			$col[] = $no;
			$col[] = ddMMMyyyy($row->tanggal) . '<br>' . date('H:i:s', strtotime($row->buka)) . ' WITA';
			$col[] = kategori_gangguan($row->kategori_gangguan_id)->kategori;
			$col[] = $row->gangguan;
			$col[] = ($row->tutup ? ddMMMyyyy(date_only($row->tutup))  : '-') . '<br>' . ($row->tutup ? date('H:i:s', strtotime(time_only($row->tutup))) . ' WITA'  : '-');
			$col[] = $row->tutup ? durasi_berlalu($row->buka, $row->tutup) : '-';
			$col[] = beban_terdampak_gangguan($row->id, null) . ' MW';
			$col[] = penyulang_terdampak_gangguan($row->id, null) . ' Penyulang <br>' .  pelanggan_terdampak_gangguan($row->id, null) . ' Pelanggan';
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

		$filename = 'REKAP HISTORY LAPORAN GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP HISTORY LAPORAN GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP HISTORY LAPORAN GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['export']       = 'excel';
		$data['filename']     = strtoupper($filename);
		$data['bulan']        = $bulan ? bulan($bulan) : '-';
		$data['tahun']        = $tahun ? $tahun : '-';
		$data['record']       = $this->data->get_rekap_data($bulan, $tahun);

		$this->load->view('laporan/history/export', $data);
	}

	public function pdf()
	{
		$bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
		$tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;

		$filename = 'REKAP HISTORY LAPORAN GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP HISTORY LAPORAN GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP HISTORY LAPORAN GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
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
		$data['record']       = $this->data->get_rekap_data($bulan, $tahun);


		$html = $this->load->view('laporan/history/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

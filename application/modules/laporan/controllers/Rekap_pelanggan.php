<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_pelanggan extends CI_Controller
{



	public $folder = 'laporan/rekap_pelanggan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_pelanggan_m', 'data');
		$this->load->helper('my_helper');
		$this->load->helper('dashboard_helper');
		$this->load->library('pdfgenerator');

		signin();
	}

	//halaman index
	public function index()
	{
		$data['head']        = 'Rekap Pelanggan Terdampak Gangguan';
		$data['content']     = $this->folder . 'default';
		$data['style']       = $this->folder . 'style';
		$data['js']          = $this->folder . 'js';
		$data['filter_tahun'] = $this->data->filter_tahun();
		$data['kategori_pelanggan'] = $this->data->get_kategori_pelanggan_filter();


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
			$col[] = $row->nama;
			$col[] = $row->idpel;
			$col[] = $row->hp;
			$col[] = penyulang($row->penyulang_id);
			$col[] = kategori_pelanggan($row->kategori_pelanggan_id);
			$col[] = $row->jumlah_terdampak . 'x Terdampak Padam';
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
		$kategori_pelanggan  = isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

		$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($kategori_pelanggan) {
			$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN KATEGORI PELANGGAN - ' . $kategori_pelanggan . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['export']       		= 'excel';
		$data['filename']     		= strtoupper($filename);
		$data['bulan']       		= $bulan ? bulan($bulan) : '-';
		$data['tahun']        		= $tahun ? $tahun : '-';
		$data['kategori_pelanggan'] = $kategori_pelanggan ? kategori_pelanggan($kategori_pelanggan) : '-';
		$data['record']      		= $this->data->get_rekap_data($bulan, $tahun, $kategori_pelanggan);

		$this->load->view('laporan/rekap_pelanggan/export', $data);
	}

	public function pdf()
	{
		$bulan  = isset($_POST['bulan']) ? $_POST['bulan'] : NULL;
		$tahun  = isset($_POST['tahun']) ? $_POST['tahun'] : NULL;
		$kategori_pelanggan  = isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

		$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($bulan) {
			$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN BULANAN - ' . bulan($bulan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($tahun) {
			$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN TAHUNAN - ' . $tahun . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		if ($kategori_pelanggan) {
			$filename = 'REKAP PELANGGAN TERDAMPAK GANGGUAN KATEGORI PELANGGAN - ' . $kategori_pelanggan . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['export']      		= 'pdf';
		$data['filename']   		= strtoupper($filename);
		$data['bulan']       		= $bulan ? bulan($bulan) : '-';
		$data['tahun']        		= $tahun ? $tahun : '-';
		$data['kategori_pelanggan'] = $kategori_pelanggan ? kategori_pelanggan($kategori_pelanggan) : '-';
		$data['record']      		= $this->data->get_rekap_data($bulan, $tahun, $kategori_pelanggan);

		$html = $this->load->view('laporan/rekap_pelanggan/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

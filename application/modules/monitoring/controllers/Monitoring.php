<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoring extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'monitoring/monitoring/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('monitoring_m', 'data');
		// $this->load->helper('monitoring_helper');
		$this->load->helper('monitoring_helper');
		$this->load->helper('my_helper');
		signin();
	}

	public function index()
	{
		$data['head'] 			= 'Monitoring Gangguan';
		$data['content'] 		= $this->folder . 'default';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';

		$data['kategori_gangguan'] 		= $this->data->get_kategori_gangguan();


		$this->load->view('template/default', $data);
	}

	public function kategori_gangguan_chart()
	{
		$result = $this->data->get_kategori_gangguan();

		$labels = [];
		$data = [];

		foreach ($result as $row) {
			$labels[] = $row->kategori;
			$data[] = (int) $row->jumlah;
		}

		echo json_encode([
			'labels' => $labels,
			'data' => $data
		]);
	}

	public function trend_pemulihan()
	{
		$record = tren_pemulihan($this);

		$labels = $record['labels'];
		$data   = $record['data'];

		echo json_encode([
			'labels' => $labels,
			'data' => $data
		]);
	}

	public function tipe_gangguan_chart()
	{
		$start = $this->input->get('start_date');
		$end   = $this->input->get('end_date');

		// Contoh query, sesuaikan tabel & kolom Anda
		$internal = $this->db->where('tipe', 1)
			->where('tanggal >=', $start)
			->where('tanggal <=', $end)
			->where('deleted_at', NULL)
			->where('tutup IS NOT NULL', null, false)
			->count_all_results('gangguan');

		$eksternal = $this->db->where('tipe', 2)
			->where('tanggal >=', $start)
			->where('tanggal <=', $end)
			->where('deleted_at', NULL)
			->where('tutup IS NOT NULL', null, false)
			->count_all_results('gangguan');

		echo json_encode([
			'internal' => $internal,
			'eksternal' => $eksternal
		]);
	}
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'dashboard/dashboard/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('dashboard_m', 'data');
		$this->load->helper('dashboard_helper');
		$this->load->helper('my_helper');
		signin();
	}

	public function index()
	{
		$data['head'] 			= 'Dashboard Utama';
		$data['content'] 		= $this->folder . 'default';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';
		$data['record'] 		= $this->data->get_gangguan();
		$data['up3'] 			= $this->data->get_up3();

		$this->load->view('template/default', $data);
	}

	public function data_beban()
	{
		if (beban_padam(null) == 0) {
			$total_nyala = jumlah_beban(null);
		} else {
			$total_nyala = jumlah_beban(null) - beban_padam(null);
		}

		$data = array(
			'jumlah'	    => dotnumberdecimal(jumlah_beban(null)),
			'padam'         => dotnumberdecimal(beban_padam(null)),
			'nyala'         => dotnumberdecimal(number_format($total_nyala, 2)),
			'persen_nyala'  => (beban_padam(null) > 0) ? round(($total_nyala / jumlah_beban(null)) * 100, 2) . '%' : '100%',
		);

		echo json_encode($data);
	}

	public function data_penyulang()
	{
		if (penyulang_padam(null) == 0) {
			$total_nyala = jumlah_penyulang(null);
		} else {
			$total_nyala = jumlah_penyulang(null) - penyulang_padam(null);
		}

		$data = array(
			'jumlah'	    => jumlah_penyulang(null),
			'padam'         => penyulang_padam(null),
			'nyala'         => $total_nyala,
			'persen_nyala'  => (penyulang_padam(null) > 0) ? round(($total_nyala / jumlah_penyulang(null)) * 100, 2) . '%' : '100%',
		);

		echo json_encode($data);
	}

	public function data_pelanggan()
	{
		if (pelanggan_padam(null) == 0) {
			$total_nyala =  jumlah_pelanggan(null);
		} else {
			$total_nyala = jumlah_pelanggan(null) - pelanggan_padam(null);
		}

		$data = array(
			'jumlah'	    => jumlah_pelanggan(null),
			'padam'         => pelanggan_padam(null),
			'nyala'         => $total_nyala,
			'persen_nyala'  => (pelanggan_padam(null) > 0) ? round(($total_nyala / jumlah_pelanggan(null)) * 100, 2) . '%' : '100%',
		);

		echo json_encode($data);
	}



	public function onprogres()
	{
		$data['head'] 			= 'Dashboard';
		$data['content'] 		= $this->folder . 'onprogres';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

}

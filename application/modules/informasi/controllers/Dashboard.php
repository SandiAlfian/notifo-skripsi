<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'informasi/dashboard/';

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
		$data['head'] 			= $this->session->userdata('fullname');
		$data['content'] 		= $this->folder . 'default';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';
		$data['record'] 		= $this->data->get_gangguan();
		$data['up3'] 			= $this->data->get_up3();

		$this->load->view('template/informasi', $data);
	}

	public function data_beban()
	{
		$ulp_id = cek_ulp_id($this->session->userdata('username'))->id;
		if (beban_padam(null, $ulp_id) == 0) {
			$total_nyala = jumlah_beban(null, $ulp_id);
		} else {
			$total_nyala = jumlah_beban(null, $ulp_id) - beban_padam(null, $ulp_id);
		}

		$data = array(
			'jumlah'	    => dotnumberdecimal(jumlah_beban(null, $ulp_id)),
			'padam'         => dotnumberdecimal(beban_padam(null, $ulp_id)),
			'nyala'         => dotnumberdecimal(number_format($total_nyala, 2)),
			'persen_nyala'  => (beban_padam(null, $ulp_id) > 0) ? round(($total_nyala / jumlah_beban(null, $ulp_id)) * 100, 2) . '%' : '100%',
		);

		echo json_encode($data);
	}

	public function data_penyulang()
	{
		$ulp_id = cek_ulp_id($this->session->userdata('username'))->id;
		if (penyulang_padam(null, $ulp_id) == 0) {
			$total_nyala = jumlah_penyulang(null, $ulp_id);
		} else {
			$total_nyala = jumlah_penyulang(null, $ulp_id) - penyulang_padam(null, $ulp_id);
		}

		$data = array(
			'jumlah'	    => jumlah_penyulang(null, $ulp_id),
			'padam'         => penyulang_padam(null, $ulp_id),
			'nyala'         => $total_nyala,
			'persen_nyala'  => (penyulang_padam(null, $ulp_id) > 0) ? round(($total_nyala / jumlah_penyulang(null, $ulp_id)) * 100, 2) . '%' : '100%',
		);

		echo json_encode($data);
	}

	public function data_pelanggan()
	{
		$ulp_id = cek_ulp_id($this->session->userdata('username'))->id;
		if (pelanggan_padam(null, $ulp_id) == 0) {
			$total_nyala =  jumlah_pelanggan(null, $ulp_id);
		} else {
			$total_nyala = jumlah_pelanggan(null, $ulp_id) - pelanggan_padam(null, $ulp_id);
		}

		$data = array(
			'jumlah'	    => jumlah_pelanggan(null, $ulp_id),
			'padam'         => pelanggan_padam(null, $ulp_id),
			'nyala'         => $total_nyala,
			'persen_nyala'  => (pelanggan_padam(null, $ulp_id) > 0) ? round(($total_nyala / jumlah_pelanggan(null, $ulp_id)) * 100, 2) . '%' : '100%',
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

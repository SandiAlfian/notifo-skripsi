<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitoring_gangguan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'gangguan/monitoring_gangguan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('monitoring_gangguan_m', 'data');
		$this->load->helper('my_helper');
		signin();
		admin();
	}

	//halaman index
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
			$col[] = $row->nama . '<br>' . '<b>IDPEL : </b>' . $row->idpel . '<br>' . '<b>No.HP : </b>' . $row->hp;
			$col[] = penyulang($row->penyulang_id) . '<br>' . '<b>UP3 : </b>' . up3($row->up3) . '<br>' . '<b>ULP : </b>' . ulp($row->ulp);
			$col[] = dotnumberdecimal($row->daya);
			$col[] = $row->zona;
			$col[] = kategori_pelanggan($row->kategori_pelanggan_id) . '</br>' . segmen($row->segmen_id);
			$col[] = $row->terdampak == 1 ? '<label class="btn btn-flat btn-sm btn-danger" style="width:80px">PADAM</label>' : '<label class="btn btn-flat btn-sm btn-success" style="width:80px">NYALA</label>';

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

	public function verifikasi_penyelesaian()
	{
		$id = $this->input->post('id');

		$update = $this->data->update_gangguan(array('status' => '0'), $id);

		echo json_encode([
			'success' => $update,
		]);
	}
}

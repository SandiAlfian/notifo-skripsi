<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Informasi extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'informasi/informasi/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('informasi_m', 'data');
		$this->load->helper('my_helper');
		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 			= 'Laporan Terdampak Gangguan Penyulang Pada ULP';
		$data['content'] 		= $this->folder . 'default';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 		 	= $this->folder . 'js';

		$this->load->view('template/informasi', $data);
	}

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
			$col[] = penyulang($row->penyulang_id);
			$col[] = up3($row->up3);
			$col[] = ulp($row->ulp);
			$col[] = $row->beban;
			$col[] = ddMMMyyyy(date_only($row->buka));
			$col[] = time_only($row->buka);
			$col[] = '<input type="text" placeholder="HH:MM" autocomplete="off" class="update-tutup form-control" data-id="' . $row->id . '" data-penyulang_id="' . $row->penyulang_id . '" data-column="tutup" value="' . ($row->tutup ? date('H:i', strtotime($row->tutup)) : '') . '">';
			$col[] = $row->tutup ? ddMMMyyyy(date_only($row->tutup)) : '-';
			$col[] = $row->tutup ? durasi_berlalu($row->buka, $row->tutup) : '-';
			$col[] = $row->progress == 1 ? '<label class="btn btn-sm btn-danger" style="width:80px"> PADAM </label>' : '<label class="btn btn-sm btn-success" style="width:80px"> NYALA </label>';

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

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Laporan Gangguan Pada Tahap UFR");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Laporan Gangguan Pada Tahap UFR");
		}
		echo json_encode(array("status" => TRUE));
	}


	public function update_tutup_penyulang()
	{
		$id 			= $this->input->post('id');
		$value 			= $this->input->post('value');
		$penyulang_id 	= $this->input->post('penyulang_id');

		$data = array(
			'tutup' 	=> date('Y-m-d') . ' ' . $value,
			'progress' 	=> 0,
		);

		$this->data->update_penyulang_tutup($data, $id);
		$this->data->update_terdampak_pelanggan_penyulang(array('terdampak' => '0'), $penyulang_id);
	}
}

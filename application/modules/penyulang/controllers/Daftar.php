<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'penyulang/daftar/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('daftar_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');

		signin();
		admin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Daftar Penyulang';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		

		$data['up3'] 		= $this->data->get_up3_filter();
		$data['ulp'] 		= $this->data->get_ulp_filter();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Daftar Penyulang';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['unit_up3'] 	= $this->data->get_unit_up3();


		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Daftar Penyulang';
		$data['record'] 	= $this->data->get_id($id);
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['unit_up3'] 	= $this->data->get_unit_up3();


		$this->load->view('template/default', $data);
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
			$col[] = '<input type="checkbox" class="data-check" value="' . $row->id . '">';
			$col[] = $row->penyulang;
			$col[] = dotnumberdecimal($row->beban);
			$col[] = up3($row->up3);
			$col[] = ulp($row->ulp);
			//add html for action
			$col[] = '<a class="btn btn-sm btn-flat btn-warning" onclick="edit_data();" href="' . site_url('penyulang/daftar/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a>
                  <a class="btn btn-sm btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';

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

	public function ajax_save()
	{
		$data = array(
			'penyulang' => $this->input->post('penyulang'),
			'beban' => $this->input->post('beban'),
			'up3' => $this->input->post('up3'),
			'ulp' => $this->input->post('ulp'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Daftar Penyulang");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'penyulang' => $this->input->post('penyulang'),
			'beban' => $this->input->post('beban'),
			'beban' => $this->input->post('beban'),
			'up3' => $this->input->post('up3'),
			'ulp' => $this->input->post('ulp'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Daftar Penyulang");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Daftar Penyulang");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Daftar Penyulang");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("penyulang",  "Penyulang", "trim|required|is_unique[penyulang.penyulang]");
		} else {
			$this->form_validation->set_rules("penyulang",  "Penyulang", "trim|required|id_unique[penyulang.penyulang.$id]");
		}

		$this->form_validation->set_rules("beban",  "Beban (MW)", "trim|required");
		$this->form_validation->set_rules("up3",  "Unit UP3", "trim|required");
		$this->form_validation->set_rules("ulp",  "Unit ULP", "trim|required");


		$this->form_validation->set_error_delimiters('<p class="text-danger">', '</p>');

		if ($this->form_validation->run()) {
			$data['success'] = true;
		} else {
			foreach ($_POST as $key => $value) {
				$data['messages'][$key] = form_error($key);
			}
		}
		echo json_encode($data);
		return $this->form_validation->run();
	}

	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}

	public function ulp()
	{
		$up3 = $this->input->post('up3');

		$ulp = $this->data->get_unit_ulp($up3);

		$data       = "<option value=''>-- Pilih Unit ULP --</option>";
		foreach ($ulp as $row) {
			$data .= "<option value='$row->id'>$row->ulp</option>";
		}

		echo json_encode($data);
	}

	public function ulp_update()
	{
		$up3    	= $this->input->post('up3');
		$ulp_id 	= $this->input->post('ulp_id');

		$ulp_data 	= $this->data->get_unit_ulp($up3);
		$record     = $this->data->get_unit_ulp_id($ulp_id);

		$data       = "<option value=''>-- Pilih Unit ULP --</option>";
		$data       = "<option value='$record->id' selected='selected'>$record->ulp</option>";
		foreach ($ulp_data as $row) {
			if ($row->id != $record->id)
				$data .= "<option value='$row->id'>$row->ulp</option>";
		}

		echo json_encode($data);
	}

	public function export()
	{
		$up3  					= isset($_POST['up3']) ? $_POST['up3'] : NULL;
		$ulp  					= isset($_POST['ulp']) ? $_POST['ulp'] : NULL;

		$filename = 'REKAP DATA PENYULANG - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();



		$data['export']       		= 'excel';
		$data['filename']     		= strtoupper($filename);
		$data['up3']        		= $up3 ? up3($up3) : '-';
		$data['ulp']        		= $ulp ? ulp($ulp) : '-';
		$data['record']      		= $this->data->get_rekap_data($up3, $ulp);

		$this->load->view('penyulang/daftar/export', $data);
	}

	public function pdf()
	{
		$up3  					= isset($_POST['up3']) ? $_POST['up3'] : NULL;
		$ulp  					= isset($_POST['ulp']) ? $_POST['ulp'] : NULL;

		$filename = 'REKAP DATA PENYULANG - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();



		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['export']       		= 'pdf';
		$data['filename']     		= strtoupper($filename);
		$data['up3']        		= $up3 ? up3($up3) : '-';
		$data['ulp']        		= $ulp ? ulp($ulp) : '-';
		$data['record']      		= $this->data->get_rekap_data($up3, $ulp);


		$html = $this->load->view('penyulang/daftar/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

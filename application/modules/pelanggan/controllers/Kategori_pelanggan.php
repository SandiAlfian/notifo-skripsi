<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori_pelanggan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'pelanggan/kategori_pelanggan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('kategori_pelanggan_m', 'data');
		$this->load->helper('my_helper');
		signin();
		admin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Kategori Pelanggan';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 			= 'Tambah Data Kategori Pelanggan';
		$data['record'] 		= $this->data->get_new();
		$data['content'] 		= $this->folder . 'form';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';
		$data['segmen'] 		= $this->data->get_segmen();
		$data['kategori_unit'] 	= $this->data->get_kategori_unit();

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 			= 'Ubah Data Kategori Pelanggan';
		$data['record'] 		= $this->data->get_id($id);
		$data['content'] 		= $this->folder . 'form';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';
		$data['segmen'] 		= $this->data->get_segmen();
		$data['kategori_unit'] 	= $this->data->get_kategori_unit();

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
			$col[] = $row->segmen_id ? segmen($row->segmen_id) : '-';
			$col[] = $row->kategori;
			$col[] = $row->detail;
			$col[] = $row->kategori_unit_id ? unit($row->kategori_unit_id) : '-';
			//add html for action
			$col[] = '<a class="btn btn-sm btn-flat btn-warning" onclick="edit_data();" href="' . site_url('pelanggan/kategori_pelanggan/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a>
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
			'segmen_id' => $this->input->post('segmen_id'),
			'kategori_unit_id' => $this->input->post('kategori_unit_id'),
			'kategori' => $this->input->post('kategori'),
			'detail' => $this->input->post('detail'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Kategori Pelanggan");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'segmen_id' => $this->input->post('segmen_id'),
			'kategori_unit_id' => $this->input->post('kategori_unit_id'),
			'kategori' => $this->input->post('kategori'),
			'detail' => $this->input->post('detail'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Kategori Pelanggan");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Kategori Pelanggan");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Kategori Pelanggan");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("kategori",  "Kategori Pelanggan", "trim|required|is_unique[kategori_pelanggan.kategori]");
		} else {
			$this->form_validation->set_rules("kategori",  "Kategori Pelanggan", "trim|required|id_unique[kategori_pelanggan.kategori.$id]");
		}

		$this->form_validation->set_rules("segmen_id",  "Segmen", "trim|required");
		$this->form_validation->set_rules("kategori_unit_id",  "Kategori Unit", "trim");
		$this->form_validation->set_rules("detail",  "Detail", "trim|required");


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
}

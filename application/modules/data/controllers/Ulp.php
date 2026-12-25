<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ULP extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'data/ulp/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ulp_m', 'data');
		$this->load->helper('my_helper');
		signin();
		admin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Master Data ULP';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data ULP';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['up3'] 		= $this->data->get_up3();

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data ULP';
		$data['record'] 	= $this->data->get_id($id);
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['up3'] 		= $this->data->get_up3();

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
			$col[] = $row->kode;
			$col[] = $row->ulp;
			$col[] = up3($row->up3_id);
			$col[] = cek_user_ulp($row->kode) == FALSE ? '<a data-toggle="modal" data-target="#modal-create-user" href="#"  data-id=' . $row->id . ' id="getCreateUser" data-toggle="tooltip" class="btn btn-sm btn-flat btn-danger" title="BELUM TERDAFTAR AKSES USER"> <i class="fa fa-close"></i></a>' : '<a class="btn btn-sm btn-flat btn-info" title="TERDAFTAR AKSES USER"> <i class="fa fa-check-square-o"></i></a>';
			//add html for action
			$col[] = '<a class="btn btn-sm btn-flat btn-warning" onclick="edit_data();" href="' . site_url('data/ulp/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a>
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
			'kode' => $this->input->post('kode'),
			'ulp' => $this->input->post('ulp'),
			'up3_id' => $this->input->post('up3_id'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data ULP");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'kode' => $this->input->post('kode'),
			'ulp' => $this->input->post('ulp'),
			'up3_id' => $this->input->post('up3_id'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data ULP");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data ULP");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data ULP");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("kode",  "Kode ULP", "trim|required|is_unique[ulp.kode]");
		} else {
			$this->form_validation->set_rules("kode",  "Kode ULP", "trim|required|id_unique[ulp.kode.$id]");
		}

		$this->form_validation->set_rules("ulp",  "Nama ULP", "trim|required");
		$this->form_validation->set_rules("up3_id",  "UP3", "trim|required");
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

	// AKSES USER
	public function form_create_user()
	{
		$id 	  		  = $this->input->post('id');

		$data['record']   =  $this->data->get_id($id);

		$this->load->view('data/ulp/form_user', $data);
	}

	public function create_user()
	{
		$data = array(
			'fullname' => $this->input->post('fullname'),
			'username' => $this->input->post('username'),
			'email' => '-',
			'password' => password_hash($this->input->post('username'), PASSWORD_BCRYPT),
			'telpon' => $this->input->post('telpon'),
			'level' => 2,
			'active' => $this->input->post('active'),
		);

		if ($this->validation_users()) {
			$insert = $this->data->insert_users($data);
			helper_log("add", "Menambah Data Daftar User ULP Informasi");
		}
	}

	private function validation_users($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!isset($id)) {
			$this->form_validation->set_rules("username",  "Username", "trim|required|is_unique[users.username]");
		} else {
			$this->form_validation->set_rules("username",  "Username", "trim|required|id_unique[users.username.$id]");
		}

		$this->form_validation->set_rules("fullname", "Nama Lengkap", "trim|required");
		$this->form_validation->set_rules("telpon", "Telpon", "trim|min_length[11]|max_length[16]");
		$this->form_validation->set_rules("active", "Status Pengguna", "trim|required");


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
}

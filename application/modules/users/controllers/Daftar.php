<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'users/daftar/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('daftar_m', 'data');
		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Daftar User';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data User';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['group'] 		= $this->data->get_group();


		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data User';
		$data['record'] 	= $this->data->get_id($id);
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['group'] 		= $this->data->get_group();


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
			$col[] = $row->fullname;
			$col[] = $row->username;
			$col[] = $row->email ? $row->email : '-';
			$col[] = level($row->level);
			$col[] = $row->active ? '<i class="fa fa-check bg-success p5"></i>' : '<i class="fa fa-minus bg-danger p5"></i>';
			//add html for action
			$col[] = '<a class="btn btn-sm btn-flat btn-warning" onclick="edit_data();" href="' . site_url('users/daftar/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a>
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
			'fullname' => $this->input->post('fullname'),
			'username' => $this->input->post('username'),
			'email' => $this->input->post('email'),
			'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
			'telpon' => $this->input->post('telpon'),
			'level' => $this->input->post('level'),
			'active' => $this->input->post('active')
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Daftar User");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'fullname' => $this->input->post('fullname'),
			'username' => $this->input->post('username'),
			'email' => $this->input->post('email'),
			'telpon' => $this->input->post('telpon'),
			'level' => $this->input->post('level'),
			'active' => $this->input->post('active')
		);

		$password = $this->input->post('password');
		if (!empty($password)) {
			$data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
		}

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Daftar User");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Daftar User");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Daftar User");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!isset($id)) {
			$this->form_validation->set_rules("password", "Password", "trim|required|min_length[6]|max_length[18]");
			$this->form_validation->set_rules("repassword", "Ulangi Password", "trim|required|matches[password]");
			$this->form_validation->set_rules("email",  "Alamat Email", "trim|required|valid_email|is_unique[users.email]");
			$this->form_validation->set_rules("username",  "Username", "trim|required|is_unique[users.username]");
		} else {
			$this->form_validation->set_rules("email",  "Alamat Email", "trim|valid_email|id_unique[users.email.$id]");
			$this->form_validation->set_rules("username",  "Username", "trim|required|id_unique[users.username.$id]");
		}

		$this->form_validation->set_rules("fullname", "Nama Lengkap", "trim|required");
		$this->form_validation->set_rules("telpon", "Telpon", "trim|min_length[11]|max_length[16]");
		$this->form_validation->set_rules("level", "Tingkat Pengguna", "trim|required");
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

	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}

	// GANTI PASSWORD
	public function form_ganti_password()
	{
		$data['head'] 		= 'Ganti Password';
		$data['content'] 	= $this->folder . 'ganti_password';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view($data['content'], $data);
	}

	public function ajax_ganti_password()
	{
		$id 	  = $this->session->userdata('userID');
		$password = $this->input->post('password');

		if (!empty($password)) {
			$data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
		}

		if ($this->ganti_password_validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Ganti Password User");
		}
	}

	public function ganti_password_validation($id = null)
	{
		$this->form_validation->set_rules('password_lama', 'Password Lama', 'required|callback_cek_password_lama');
		$this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[6]');
		$this->form_validation->set_rules('repassword', 'Konfirmasi Password Baru', 'required|matches[password]');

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

	public function cek_password_lama($password_lama)
	{
		$user_id = $this->session->userdata('userID');
		$user = $this->data->get_id($user_id);

		if (!$user || !password_verify($password_lama, $user->password)) {
			$this->form_validation->set_message('cek_password_lama', 'Password lama tidak sesuai.');
			return FALSE;
		}
		return TRUE;
	}
}

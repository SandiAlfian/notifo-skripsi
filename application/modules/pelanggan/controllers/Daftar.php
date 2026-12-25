<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'pelanggan/daftar/';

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
		$data['head'] 				= 'Daftar Pelanggan';
		$data['content'] 			= $this->folder . 'default';
		$data['style'] 				= $this->folder . 'style';
		$data['js'] 		 		= $this->folder . 'js';
		$data['up3'] 				= $this->data->get_up3_filter();
		$data['ulp'] 				= $this->data->get_ulp_filter();
		$data['penyulang'] 			= $this->data->get_penyulang_filter();
		$data['kategori_pelanggan'] = $this->data->get_kategori_pelanggan_filter();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 			= 'Tambah Data Pelanggan';
		$data['record'] 		= $this->data->get_new();
		$data['content'] 		= $this->folder . 'form';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';
		$data['tarif'] 			= $this->data->get_tarif();
		$data['up3'] 			= $this->data->get_up3();

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 			= 'Ubah Data Pelanggan';
		$data['record'] 		= $this->data->get_id($id);
		$data['content'] 		= $this->folder . 'form';
		$data['style'] 			= $this->folder . 'style';
		$data['js'] 			= $this->folder . 'js';
		$data['tarif'] 			= $this->data->get_tarif();
		$data['up3'] 			= $this->data->get_up3();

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
			$col[] = $no;
			$col[] = $row->nama . '<br>' . '<b>IDPEL : </b>' . $row->idpel . '<br>' . '<b>No.HP : </b>' . $row->hp;
			$col[] =  penyulang($row->penyulang_id) . '<br>' . '<b>UP3 : </b>' . up3($row->up3) . '<br>' . '<b>ULP : </b>' . ulp($row->ulp);
			$col[] = dotnumberdecimal($row->daya);
			$col[] = $row->zona;
			$col[] = kategori_pelanggan($row->kategori_pelanggan_id) . '</br>' . segmen($row->segmen_id);
			// $col[] = $row->unit;
			// // $col[] = $row->unit_id;
			// $col[] = kategori_unit($row->kategori_unit_id) . '/' . $row->nama_pic . '/' . jabatan($row->jabatan);
			//add html for action
			$col[] = '<a class="btn btn-sm btn-flat btn-warning" onclick="edit_data();" href="' . site_url('pelanggan/daftar/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-edit"></i></a>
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
			'nama' 	 => $this->input->post('nama'),
			'idpel' 	 => $this->input->post('idpel'),
			'tarif' 	 => $this->input->post('tarif'),
			'daya' 	 => replacecomadot($this->input->post('daya')),
			'hp' 	 => $this->input->post('hp'),
			'zona' 	 => $this->input->post('zona'),
			'up3' 	 => $this->input->post('up3'),
			'ulp' 	 => $this->input->post('ulp'),
			'penyulang_id' 	 => $this->input->post('penyulang'),
			'segmen_id' 	 => $this->input->post('segmen_id'),
			'kategori_pelanggan_id' => $this->input->post('kategori_pelanggan_id'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);

			$cek_daya = $this->data->cek_daya(replacecomadot($this->input->post('daya')));
			if ($cek_daya == FALSE) {
				$this->db->trans_begin();
				$this->data->insert_daya(array('daya' => replacecomadot($this->input->post('daya'))));

				if ($this->db->trans_status() === FALSE) {
					// Jika ada yang gagal, rollback
					$this->db->trans_rollback();
					return false;
				} else {
					// Jika berhasil, commit
					$this->db->trans_commit();
					return true;
					helper_log("add", "Menambah Data Daya");
				}
			}
			helper_log("add", "Menambah Daftar Pelanggan");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'nama' 	 => $this->input->post('nama'),
			'idpel' 	 => $this->input->post('idpel'),
			'tarif' 	 => $this->input->post('tarif'),
			'daya' 	 => replacecomadot($this->input->post('daya')),
			'hp' 	 => $this->input->post('hp'),
			'zona' 	 => $this->input->post('zona'),
			'up3' 	 => $this->input->post('up3'),
			'ulp' 	 => $this->input->post('ulp'),
			'penyulang_id' 	 => $this->input->post('penyulang'),
			'segmen_id' 	 => $this->input->post('segmen_id'),
			'kategori_pelanggan_id' => $this->input->post('kategori_pelanggan_id'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			$cek_daya = $this->data->cek_daya(replacecomadot($this->input->post('daya')));
			if ($cek_daya == FALSE) {
				$this->db->trans_begin();
				$this->data->insert_daya(array('daya' => replacecomadot($this->input->post('daya'))));

				if ($this->db->trans_status() === FALSE) {
					// Jika ada yang gagal, rollback
					$this->db->trans_rollback();
					return false;
				} else {
					// Jika berhasil, commit
					$this->db->trans_commit();
					return true;
					helper_log("add", "Menambah Data Daya");
				}
			}
			helper_log("edit", "Merubah Daftar Pelanggan");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Daftar Pelanggan");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Daftar Pelanggan");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("idpel",  "IDPEL", "trim|required|is_unique[pelanggan.idpel]");
		} else {
			$this->form_validation->set_rules("idpel",  "IDPEL", "trim|required|id_unique[pelanggan.idpel.$id]");
		}

		$this->form_validation->set_rules("nama",  "Nama Pelanggan", "trim|required");
		$this->form_validation->set_rules("tarif",  "Tarif", "trim|required");
		$this->form_validation->set_rules("daya",  "Daya", "trim|required");
		$this->form_validation->set_rules("hp",  "No. HP", "trim|required");
		$this->form_validation->set_rules("up3",  "UP3", "trim|required");
		$this->form_validation->set_rules("ulp",  "ULP", "trim|required");
		$this->form_validation->set_rules("penyulang",  "Penyulang", "trim|required");
		$this->form_validation->set_rules("segmen_id",  "Segmen", "trim|required");
		$this->form_validation->set_rules("kategori_pelanggan_id",  "Kategori Pelanggan", "trim|required");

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

	public function daya()
	{
		$daya = $this->data->get_daya();

		$data = array();
		foreach ($daya as $row) {
			$data[] = array(
				'daya' => $row->daya,
			);
		}
		echo json_encode($data);
	}

	public function ulp()
	{
		$up3 = $this->input->post('up3');

		$ulp = $this->data->get_ulp($up3);

		if ($ulp) {
			$data       = "<option value=''>Unit ULP</option>";
			foreach ($ulp as $row) {
				$data .= "<option value='$row->id'>$row->ulp</option>";
			}
		} else {
			// Jika data kosong
			$data = "<option value=''>Data belum tersedia</option>";
		}

		echo json_encode($data);
	}

	public function ulp_update()
	{
		$up3 = $this->input->post('up3');

		$ulp_id 	= $this->input->post('ulp_id');

		$ulp_data 	= $this->data->get_ulp($up3);

		$record     = $this->data->get_ulp_id($ulp_id);

		$data       = "<option value=''>Unit ULP</option>";
		$data       = "<option value='$record->id' selected='selected'>$record->ulp</option>";
		foreach ($ulp_data as $row) {
			if ($row->id != $record->id)
				$data .= "<option value='$row->id'>$row->ulp</option>";
		}

		echo json_encode($data);
	}

	public function penyulang()
	{
		$ulp = $this->input->post('ulp');

		$penyulang = $this->data->get_penyulang($ulp);

		if ($penyulang) {
			$data       = "<option value=''>Penyulang</option>";
			foreach ($penyulang as $row) {
				$data .= "<option value='$row->id'>$row->penyulang</option>";
			}
		} else {
			// Jika data kosong
			$data = "<option value=''>Data belum tersedia</option>";
		}

		echo json_encode($data);
	}

	public function penyulang_update()
	{
		$ulp		= $this->input->post('ulp');

		$penyulang_id 	= $this->input->post('penyulang_id');

		$penyulang_data 	= $this->data->get_penyulang($ulp);
		$record     		= $this->data->get_penyulang_id($penyulang_id);

		$data       = "<option value=''>Penyulang</option>";
		$data       = "<option value='$record->id' selected='selected'>$record->penyulang</option>";
		foreach ($penyulang_data as $row) {
			if ($row->id != $record->id)
				$data .= "<option value='$row->id'>$row->penyulang</option>";
		}

		echo json_encode($data);
	}

	public function segmen()
	{
		$daya    	= replacecomadot($this->input->post('daya'));

		if ($daya >= '30000') {
			$segmen_value = 'TT';
		} else if ($daya >= '4000' && $daya < '30000') {
			$segmen_value = 'TM';
		} else if ($daya >= '200' && $daya < '4000') {
			$segmen_value = 'TM U4';
		} else if ($daya < '200') {
			$segmen_value = 'TR';
		}


		$segmen 	= $this->data->get_segmen($segmen_value);

		$data       = "<option value=''>Segmen</option>";
		foreach ($segmen as $row) {
			$data .= "<option value='$row->id'>" . $row->segmen . "</option>";
		}

		echo json_encode($data);
	}

	public function segmen_update()
	{
		$daya    	= replacecomadot($this->input->post('daya'));
		$segmen_id 	= $this->input->post('segmen_id');

		if ($daya >= '30000') {
			$segmen_value = 'TT';
		} else if ($daya >= '4000' && $daya < '30000') {
			$segmen_value = 'TM';
		} else if ($daya >= '200' && $daya < '4000') {
			$segmen_value = 'TM U4';
		} else if ($daya < '200') {
			$segmen_value = 'TR';
		}

		$segmen 	= $this->data->get_segmen($segmen_value);
		$record     = $this->data->get_segmen_id($segmen_id);

		$data       = "<option value=''>Segmen</option>";
		$data       = "<option value='$record->id' selected='selected'>" . $record->segmen . "</option>";
		foreach ($segmen as $row) {
			if ($row->id != $record->id)
				$data .= "<option value='$row->id'>" . $row->segmen . "</option>";
		}

		echo json_encode($data);
	}

	public function kategori_pelanggan()
	{
		$segmen_id    = $this->input->post('segmen_id');

		$kategori_pelanggan 	= $this->data->get_kategori_pelanggan($segmen_id);

		$data       = "<option value=''>Kategori Pelanggan</option>";
		foreach ($kategori_pelanggan as $row) {
			$data .= "<option value='$row->id'>" . $row->kategori . "</option>";
		}

		echo json_encode($data);
	}

	public function kategori_pelanggan_update()
	{
		$segmen_id    			= $this->input->post('segmen_id');
		$kategori_pelanggan_id 	= $this->input->post('kategori_pelanggan_id');

		$kategori_pelanggan 	= $this->data->get_kategori_pelanggan($segmen_id);
		$record     			= $this->data->get_kategori_pelanggan_id($kategori_pelanggan_id);

		$data       = "<option value=''>Kategori Pelanggan</option>";
		$data       = "<option value='$record->id' selected='selected'>" . $record->kategori . "</option>";
		foreach ($kategori_pelanggan as $row) {
			if ($row->id != $record->id)
				$data .= "<option value='$row->id'>" . $row->kategori . "</option>";
		}

		echo json_encode($data);
	}

	public function export()
	{
		$up3  					= isset($_POST['up3']) ? $_POST['up3'] : NULL;
		$ulp  					= isset($_POST['ulp']) ? $_POST['ulp'] : NULL;
		$penyulang  			= isset($_POST['penyulang']) ? $_POST['penyulang'] : NULL;
		$kategori_pelanggan  	= isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

		$filename = 'REKAP DATA PELANGGAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();



		$data['export']       		= 'excel';
		$data['filename']     		= strtoupper($filename);
		$data['up3']        		= $up3 ? up3($up3) : '-';
		$data['ulp']        		= $ulp ? ulp($ulp) : '-';
		$data['penyulang']      	= $penyulang ? penyulang($penyulang) : '-';
		$data['kategori_pelanggan'] = $kategori_pelanggan ? kategori_pelanggan($kategori_pelanggan) : '-';
		$data['record']      		= $this->data->get_rekap_data($up3, $ulp, $penyulang, $kategori_pelanggan);

		$this->load->view('pelanggan/daftar/export', $data);
	}

	public function pdf()
	{
		$up3  					= isset($_POST['up3']) ? $_POST['up3'] : NULL;
		$ulp  					= isset($_POST['ulp']) ? $_POST['ulp'] : NULL;
		$penyulang  			= isset($_POST['penyulang']) ? $_POST['penyulang'] : NULL;
		$kategori_pelanggan  	= isset($_POST['kategori_pelanggan']) ? $_POST['kategori_pelanggan'] : NULL;

		$filename = 'REKAP DATA PELANGGAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();



		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['export']       		= 'pdf';
		$data['filename']     		= strtoupper($filename);
		$data['up3']        		= $up3 ? up3($up3) : '-';
		$data['ulp']        		= $ulp ? ulp($ulp) : '-';
		$data['penyulang']      	= $penyulang ? penyulang($penyulang) : '-';
		$data['kategori_pelanggan'] = $kategori_pelanggan ? kategori_pelanggan($kategori_pelanggan) : '-';
		$data['record']      		= $this->data->get_rekap_data($up3, $ulp, $penyulang, $kategori_pelanggan);


		$html = $this->load->view('pelanggan/daftar/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

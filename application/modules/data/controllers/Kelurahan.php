<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelurahan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'data/kelurahan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('kelurahan_m', 'data');
		signin();
		admin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Master Data Kelurahan/Desa';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kecamatan']	= $this->data->get_kode_kecamatan();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data Kelurahan/Desa';
		$data['record'] 	= $this->data->get_new();
		$data['kecamatan']	= $this->data->get_kode_kecamatan();

		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data Kelurahan/Desa';
		$data['record'] 	= $this->data->get_id($id);
		$data['kecamatan']	= $this->data->get_kode_kecamatan();

		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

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
			$col[] = $row->kelurahan;
			$col[] = $row->kecamatan;
			$col[] = $row->kabupaten;
			//add html for action
			$col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('data/kelurahan/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
                  <a class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';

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
			'provinsi_id' => '63',
			'kabupaten_id' => '6303',
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kode' => $this->input->post('kode'),
			'kelurahan' => $this->input->post('kelurahan'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Kelurahan/Desa");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kode' => $this->input->post('kode'),
			'kelurahan' => $this->input->post('kelurahan'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Kelurahan/Desa");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Kelurahan/Desa");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Kelurahan/Desa");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if(!$id){
            $this->form_validation->set_rules("kode",  "ID Kelurahan", "trim|required|is_unique[ref_kelurahan.kode]");
		}else{
            $this->form_validation->set_rules("kode",  "ID Kelurahan", "trim|required|id_unique[ref_kelurahan.kode.$id]");
		}

		$this->form_validation->set_rules("kelurahan",  "Nama Kelurahan", "trim|required");
		$this->form_validation->set_rules("kecamatan", "Kecamatan Harus diPilih", "trim|required");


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

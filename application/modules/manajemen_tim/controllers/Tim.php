<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tim extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'manajemen_tim/tim/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('tim_m', 'data');
		$this->load->helper('my_helper');
		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Daftar Tim';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['group'] 		= $this->data->get_group();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data Tim';
		$data['record'] 	= $this->data->get_new();
		$data['group'] 		= $this->data->get_group();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data Tim';
		$data['record'] 	= $this->data->get_id($id);
		$data['group'] 		= $this->data->get_group();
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
			$persen = (capaian_tim($row->id) / $row->target * 100);
			$progres = '<div class="progress progress-striped active">
                      <div class="progress-bar progress-bar-default" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: ' . $persen . '%; background-color:' . $row->warna . '"><span class="sr-only">20% Complete</span>
                      </div>
                    </div>';

			$col = array();
			$col[] = '<input type="checkbox" class="data-check" value="' . $row->id . '">';
			$col[] = $row->kategori;
			$col[] = number_format($row->target, 0);
			$col[] = number_format(capaian_tim($row->id), 0);;
			$col[] = $progres;
			$col[] = group_tim($row->group_id);
			//add html for action
			if (group(array('1', '2', '3'))) {
				$col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('manajemen_tim/tim/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
                  <a class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';
			}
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
			'kategori' => $this->input->post('kategori'),
			'target' => $this->input->post('target'),
			'group_id' => $this->input->post('group_id'),
			'warna' => $this->input->post('warna'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Tim");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'kategori' => $this->input->post('kategori'),
			'target' => $this->input->post('target'),
			'group_id' => $this->input->post('group_id'),
			'warna' => $this->input->post('warna'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Tim");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Tim");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Tim");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("kategori",  "Kategori Tim", "trim|required|is_unique[tim_kategori.kategori]");
		} else {
			$this->form_validation->set_rules("kategori",  "Kategori Tim", "trim|required|id_unique[tim_kategori.kategori.$id]");
		}

		$this->form_validation->set_rules("target", "Target Tim", "trim|required");
		$this->form_validation->set_rules("group_id", "Group Tim", "trim|required");
		$this->form_validation->set_rules("warna", "Warna Tim", "trim|required");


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

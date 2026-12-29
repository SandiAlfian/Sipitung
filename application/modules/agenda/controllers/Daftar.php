<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'agenda/daftar/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('daftar_m', 'data');
		$this->load->helper('my_helper');
		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Daftar Agenda';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kategori'] 	= $this->data->get_kategori();


		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data Daftar Agenda';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kategori'] 	= $this->data->get_kategori();


		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data Daftar Agenda';
		$data['record'] 	= $this->data->get_id($id);
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kategori'] 	= $this->data->get_kategori();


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
			$col[] = ddMMMyyyy($row->tanggal);
			$col[] = date('H:i', strtotime($row->jam));
			$col[] = status_agenda($row->status);
			$col[] = $row->agenda;
			$col[] = $row->tempat;
			$col[] = kategori_agenda($row->kategori_id);
			$col[] = $row->target;
			$col[] = $row->hadir;
			$col[] = $row->penanggung_jawab;
			$col[] = $row->hp;
			//add html for action
			if (group(array('1', '2'))) {
				$col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('agenda/daftar/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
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
			'kategori_id' 		=> $this->input->post('kategori_id'),
			'status' 			=> $this->input->post('status'),
			'tanggal' 			=> tgl_default($this->input->post('tanggal')),
			'jam' 				=> $this->input->post('jam'),
			'tempat' 			=> $this->input->post('tempat'),
			'agenda' 			=> $this->input->post('agenda'),
			'target' 			=> replacecoma($this->input->post('target')),
			'hadir' 			=> replacecoma($this->input->post('hadir')),
			'penanggung_jawab'  => $this->input->post('penanggung_jawab'),
			'hp' 				=> $this->input->post('hp'),
			'keterangan' 		=> $this->input->post('keterangan'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Daftar Agenda");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'kategori_id' 		=> $this->input->post('kategori_id'),
			'status' 			=> $this->input->post('status'),
			'tanggal' 			=> tgl_default($this->input->post('tanggal')),
			'jam' 				=> $this->input->post('jam'),
			'tempat' 			=> $this->input->post('tempat'),
			'agenda' 			=> $this->input->post('agenda'),
			'target' 			=> replacecoma($this->input->post('target')),
			'hadir' 			=> replacecoma($this->input->post('hadir')),
			'penanggung_jawab'  => $this->input->post('penanggung_jawab'),
			'hp' 				=> $this->input->post('hp'),
			'keterangan' 		=> $this->input->post('keterangan'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Daftar Agenda");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Daftar Agenda");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Daftar Agenda");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules("kategori_id",  "Kategori Agenda", "trim|required");
		$this->form_validation->set_rules("status",  "Status Agenda", "trim|required");
		$this->form_validation->set_rules("tanggal",  "Tanggal Agenda", "trim|required");
		$this->form_validation->set_rules("jam",  "Jam Agenda", "trim|required");
		$this->form_validation->set_rules("tempat",  "Tempat Agenda", "trim|required");
		$this->form_validation->set_rules("agenda",  "Agenda", "trim|required");
		$this->form_validation->set_rules("target",  "Target Agenda", "trim|required");
		$this->form_validation->set_rules("hadir",  "Peserta Hadir Agenda", "trim|required");
		$this->form_validation->set_rules("penanggung_jawab",  "Penanggung Jawab Agenda", "trim|required");
		$this->form_validation->set_rules("hp",  "No HP", "trim|required|min_length[11]|max_length[16]");
		$this->form_validation->set_rules("keterangan",  "Keterangan Agenda", "trim");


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

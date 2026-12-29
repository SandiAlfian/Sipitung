<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perolehan_suara extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'perolehan_suara/perolehan_suara/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('perolehan_suara_m', 'data');
		$this->load->helper('my_helper');
		saksi();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Data Perolehan Suara';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['personil']	= $this->data->get_personil_nik();

		$this->load->view('template/perolehan_suara', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Data Perolehan Suara';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/perolehan_suara', $data);
	}

	public function updated($id = null)
	{
		$data['head'] 		= 'Ubah Data Perolehan Suara';
		$data['record'] 	= $this->data->get_id($id);
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/perolehan_suara', $data);
	}

	public function ajax_list()
	{
		ini_set('memory_limit', '-1');
		$record	= $this->data->get_datatables();
		$data 	= array();
		$no 	= $_POST['start'];

		if ($record) {
			foreach ($record as $row) {
				$no++;
				$col = array();
				$col[] = '<input type="checkbox" class="data-check" value="' . $row->id . '">';
				$col[] = kecamatan($row->kecamatan_id);
				$col[] = kelurahan($row->kelurahan_id);
				$col[] = $row->tps;
				//add html for action
				$col[] = '<a data-toggle="modal" data-target="#modal-hasil" href="#" data-id=' . $row->id . ' id="getHasil" class="btn btn-xs btn-flat btn-info" data-toggle="tooltip" title="Lihat Data Perolehan Suara"><i class="fa fa-line-chart"></i> Lihat Data Perolehan Suara</a>';
				$col[] = $row->dokumen != NULL ? '<a data-toggle="modal" data-target="#modal-dokumen" href="#" data-id=' . $row->id . ' data-dokumen="' . $row->dokumen . '" id="getDokumen" class="btn btn-xs btn-flat btn-info" data-toggle="tooltip" title="Lihat Dokumen C1"><i class="fa fa-file-text"></i></a>' : '<button type="button" class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Dokumen Tidak Ada"><i class="fa fa-close"></i></a>';
				$data[] = $col;
			}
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
			'kecamatan_id' => $this->input->post('kecamatan_id'),
			'kelurahan_id' => $this->input->post('kelurahan_id'),
			'tps' 		   => $this->input->post('tps'),
			'tps_id' 	   => $this->input->post('tps_id'),
			'paslon1' 	   => $this->input->post('paslon1'),
			'paslon2' 	   => $this->input->post('paslon2'),
			'tidak_sah'    => $this->input->post('tidak_sah'),
			'jumlah' 	   => $this->input->post('jumlah'),
			'dokumen' => $this->input->post('dokumen'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Mengirim Data Perolehan Suara");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'kecamatan_id' => $this->input->post('kecamatan_id'),
			'kelurahan_id' => $this->input->post('kelurahan_id'),
			'tps' 		   => $this->input->post('tps'),
			'tps_id' 	   => $this->input->post('tps_id'),
			'paslon1' 	   => $this->input->post('paslon1'),
			'paslon2' 	   => $this->input->post('paslon2'),
			'tidak_sah'    => $this->input->post('tidak_sah'),
			'jumlah' 	   => $this->input->post('jumlah'),
		);

		$dokumen = $this->input->post('dokumen');
		if (!empty($dokumen)) {
			$data['dokumen'] = $dokumen;
		}

		if ($this->validation($id)) {
			if ($dokumen != '') {
				@unlink('./uploads/dokumenc1/' . $this->input->post('dokumen_lama'));
			}

			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Perolehan Suara");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Perolehan Suara");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Perolehan Suara");
		}
		echo json_encode(array("status" => TRUE));
	}

	public function form_perolehan_suara()
	{
		$kecamatan 	  = $this->input->post('kecamatan');
		$kelurahan 	  = $this->input->post('kelurahan');
		$tps 	  	  = $this->input->post('tps');

		$data['record']  =  $this->data->get_data($kecamatan, $kelurahan, $tps);
		$data['tps_id']  =  $this->data->get_tps_id($kecamatan, $kelurahan, $tps);

		$this->load->view('perolehan_suara/perolehan_suara/form', $data);
	}

	public function kirim_data_suara()
	{
		$id  = isset($_POST['id']) ? $_POST['id'] : NULL;
		if($id){
			$this->ajax_update($id);
		}else{
			$this->ajax_save();
		}
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules("paslon1",  "Perolehan Suara Paslon 1", "trim|required");
		$this->form_validation->set_rules("paslon2",  "Perolehan Suara Paslon 2", "trim|required");
		$this->form_validation->set_rules("tidak_sah",  "Suara Tidak Sah", "trim|required");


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

	public function perhitungan_suara()
	{
		$kecamatan = $this->input->post('kecamatan');
		$kelurahan = $this->input->post('kelurahan');
		$tps 	   = $this->input->post('tps');

		$hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

		$data = array(
			'paslon1' 	=> $hasil ? $hasil->paslon1 : '0',
			'paslon2' 	=> $hasil ? $hasil->paslon2 : '0',
			'tidak_sah' => $hasil ? $hasil->tidak_sah : '0',
			'jumlah' 	=> $hasil ? $hasil->jumlah : '0',
		);

		echo json_encode($data);
	}

	public function grafik_perhitungan_suara()
	{
		$kecamatan = $this->input->post('kecamatan');
		$kelurahan = $this->input->post('kelurahan');
		$tps 	   = $this->input->post('tps');

		$hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

		// Contoh data kandidat
		$data_points = array(
			array(
				'label' => strtoupper(paslon('01')->nama),
				'y'     => $hasil ? $hasil->paslon1 : '0',
				'color' => paslon('01')->warna
			),
			array(
				'label' => strtoupper(paslon('02')->nama),
				'y'     => $hasil ? $hasil->paslon2 : '0',
				'color' => paslon('02')->warna
			),
		);

		echo json_encode($data_points, JSON_NUMERIC_CHECK);
	}


	public function upload_file()
	{
		$kecamatan = $this->input->post('kecamatan');
		$kelurahan = $this->input->post('kelurahan');
		$tps 	   = $this->input->post('tps');

		$this->load->library('upload');
		if (!empty($_FILES['dokumen-upload']['name'])) {
			$nmfile = "DOKUMEN_C1_" . $kecamatan . '_' . $kelurahan . '_' . $tps . '_' . time(); //nama file saya beri nama langsung dan diikuti fungsi time
			$config['upload_path'] = './uploads/dokumen_c1/'; //path folder
			$config['allowed_types'] = 'pdf|jpg|png|jpeg'; //type yang dapat diakses bisa anda sesuaikan
			$config['max_size'] = '20240'; //maksimum besar file 2M
			$config['file_name'] = $nmfile; //nama yang terupload nantinya
			$this->upload->initialize($config);

			// Proses upload file
			if ($this->upload->do_upload('dokumen-upload')) {
				$uploadData = $this->upload->data();
				echo json_encode([
					'status' => 'success',
					'file_name' => $uploadData['file_name']
				]);
			} else {
				echo json_encode([
					'status' => 'error',
					'message' => $this->upload->display_errors()
				]);
			}
		}
	}

	public function delete_dokumen()
	{
		$dokumen = $this->input->post('dokumen');

		// Path ke folder tempat file disimpan
		$filePath = './uploads/dokumen_c1/' . $dokumen;

		if (file_exists($filePath)) {
			@unlink($filePath);
		}
	}

	public function detail_perhitungan_suara()
	{
		$id = $this->input->post('id');

		$data['record'] = $this->data->get_id($id);

		$this->load->view('perolehan_suara/perolehan_suara/detail', $data);
	}

	public function previewDokumen()
	{
		$dokumen = $this->input->post('dokumen');

		$data['dokumen']     =  $dokumen;

		$this->load->view('perolehan_suara/perolehan_suara/preview', $data);
	}
}

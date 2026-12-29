<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perhitungan_qc extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'perhitungan/perhitungan_qc/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('perhitungan_qc_m', 'data');
		$this->load->helper('my_helper');
		signin();
		admin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Kirim Data Perhitungan Quick Count Perolehan Suara';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kecamatan']	= $this->data->get_kecamatan();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Kirim Data Perhitungan Quick Count Perolehan Suara';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{
		$data['head'] 		= 'Ubah Data Perhitungan Perolehan Suara Quick Count';
		$data['record'] 	= $this->data->get_id($id);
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
			$col[] = '<input type="checkbox" class="data-check" value="' . $this->data->get_id_perhitungan($row->id) . '">';
			$col[] = kecamatan($row->kecamatan_id);
			$col[] = kelurahan($row->kelurahan_id);
			$col[] = $row->tps;
			//add html for action
			$col[] = cek_pengiriman_suara_qc($row->kecamatan_id, $row->kelurahan_id, $row->tps) == TRUE ? '<a data-toggle="modal" data-target="#modal-hasil" href="#" data-id=' . $this->data->get_id_perhitungan($row->id) . ' id="getHasil" class="btn btn-xs btn-flat btn-info" data-toggle="tooltip" title="Lihat Data Perhitungan"><i class="fa fa-line-chart"></i> Lihat Data Perhitungan</a>' : '<button type="button" class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Belum mengirimkan data"><i class="fa fa-close"></i> Belum kirim data</a>';
			$col[] = cek_pengiriman_suara_qc($row->kecamatan_id, $row->kelurahan_id, $row->tps) == TRUE ? ($this->data->get_dokumen_perhitungan($row->id) != NULL ? '<a data-toggle="modal" data-target="#modal-dokumen" href="#" data-dokumen=' . $this->data->get_dokumen_perhitungan($row->id) . ' id="getDokumen" class="btn btn-xs btn-flat btn-info" data-toggle="tooltip" title="Lihat Dokumen C1"><i class="fa fa-file-text"></i></a>' : '<button type="button" class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Dokumen Tidak Ada"><i class="fa fa-close"></i></a>') : '<button type="button" class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Dokumen Tidak Ada"><i class="fa fa-close"></i></a>';
			$col[] = cek_pengiriman_suara_qc($row->kecamatan_id, $row->kelurahan_id, $row->tps) == TRUE ? '<a data-toggle="modal" data-target="#modal-perhitungan" href="#" data-kecamatan="' . $row->kecamatan_id . '" data-kelurahan="' . $row->kelurahan_id . '" data-tps="' . $row->tps . '" id="kirimPerolehanSuara" class="btn btn-xs btn-flat btn-warning" title="Ubah Data Perhitungan"><i class="fa fa-pencil"></i> Ubah Data Perhitungan</a>' : '<a data-toggle="modal" data-target="#modal-perhitungan" href="#" data-kecamatan="' . $row->kecamatan_id . '" data-kelurahan="' . $row->kelurahan_id . '" data-tps="' . $row->tps . '" id="kirimPerolehanSuara" class="btn btn-xs btn-flat btn-info" title="Kirim Data Perhitungan"><i class="fa fa-paper-plane"></i> Kirim Data Perhitungan</a>';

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
			'kecamatan_id' => $this->input->post('kecamatan_id'),
			'kelurahan_id' => $this->input->post('kelurahan_id'),
			'tps' 		   => $this->input->post('tps'),
			'tps_id'	   => $this->input->post('tps_id'),
			'paslon1' 	   => $this->input->post('paslon1'),
			'paslon2' 	   => $this->input->post('paslon2'),
			'tidak_sah'    => $this->input->post('tidak_sah'),
			'jumlah' 	   => $this->input->post('jumlah'),
			'dokumen' => $this->input->post('dokumen'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Perhitungan Quick Count");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'kecamatan_id' => $this->input->post('kecamatan_id'),
			'kelurahan_id' => $this->input->post('kelurahan_id'),
			'tps' 		   => $this->input->post('tps'),
			'tps_id'	   => $this->input->post('tps_id'),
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
			helper_log("edit", "Merubah Data Perhitungan Quick Count");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Perhitungan Quick Count");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Perhitungan Quick Count");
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

		$this->load->view('perhitungan/perhitungan_qc/form', $data);
	}

	public function kirim_data_suara()
	{
		$id  = isset($_POST['id']) ? $_POST['id'] : NULL;
		if ($id) {
			$this->ajax_update($id);
		} else {
			$this->ajax_save();
		}
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());


		$this->form_validation->set_rules("paslon1",  "Perolehan Suara " . paslon('01')->nama . "", "trim|required");
		$this->form_validation->set_rules("paslon2",  "Perolehan Suara " . paslon('02')->nama . "", "trim|required");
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

	public function kelurahan()
	{
		$kecamatan = $this->input->post('kecamatan');

		$kelurahan = $this->data->get_kelurahan($kecamatan);


		echo json_encode($kelurahan);
	}

	public function tps()
	{
		$kelurahan = $this->input->post('kelurahan');

		$tps = $this->data->get_tps($kelurahan);

		echo json_encode($tps);
	}

	public function perhitungan_suara()
	{
		$kecamatan = $this->input->post('kecamatan');
		$kelurahan = $this->input->post('kelurahan');
		$tps 	   = $this->input->post('tps');

		$hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

		$data = array(
			'paslon1'     => $hasil ? dotnumber($hasil->jml_paslon1) : '0',
			'paslon2'     => $hasil ? dotnumber($hasil->jml_paslon2) : '0',
			'suara_sah'   => $hasil ? dotnumber($hasil->jml_paslon1 + $hasil->jml_paslon2) : '0',
			'tidak_sah'   => $hasil ? dotnumber($hasil->jml_tidak_sah) : '0',
			'jumlah'      => $hasil ? dotnumber($hasil->jml_total) : '0',
		);

		echo json_encode($data);
	}

	public function grafik_perhitungan()
	{
		$kecamatan = $this->input->post('kecamatan');
		$kelurahan = $this->input->post('kelurahan');
		$tps 	   = $this->input->post('tps');

		$hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

		// Contoh data kandidat
		$data_points = array(
			array(
				'label' => strtoupper(paslon('01')->nama),
				'y'     => $hasil ? $hasil->jml_paslon1 : '0',
				'color' => paslon('01')->warna
			),
			array(
				'label' => strtoupper(paslon('02')->nama),
				'y'     => $hasil ? $hasil->jml_paslon2 : '0',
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

	public function detail_perhitungan()
	{
		$id = $this->input->post('id');

		$data['record'] = $this->data->get_id($id);

		$this->load->view('perhitungan/perhitungan_qc/detail', $data);
	}

	public function previewDokumen()
	{
		$dokumen = $this->input->post('dokumen');

		$data['dokumen']     =  $dokumen;

		$this->load->view('perhitungan/perhitungan_qc/preview', $data);
	}
}

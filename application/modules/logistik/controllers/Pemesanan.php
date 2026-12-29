<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pemesanan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'logistik/pemesanan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('pemesanan_m', 'data');
		$this->load->helper('my_helper');
		signin();
		group(array('1', '2', '4'));
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Pemesanan Barang';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kategori'] 	= $this->data->get_kategori();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data Pemesanan Barang';
		$data['record'] 	= $this->data->get_new();
		$data['kategori'] 	= $this->data->get_kategori();
		$data['satuan'] 	= $this->data->get_kemasan();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data Pemesanan Barang';
		$data['record'] 	= $this->data->get_id($id);
		$data['kategori'] 	= $this->data->get_kategori();
		$data['satuan'] 	= $this->data->get_kemasan();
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
			$col[] = ddMMMyyyy($row->tanggal);
			$col[] = $row->nama_barang;
			$col[] = kategori_barang($row->kategori_id);
			$col[] = $row->jumlah;
			$col[] = satuan_barang($row->kemasan);
			$col[] = rupiah($row->harga);
			$col[] = rupiah($row->total);
			$col[] = $row->toko;
			//add html for action
			if (group(array('1', '2', '3', '4'))) {
				$col[] = '<a data-toggle="modal" data-target="#modal-kuitansi" href="#" data-dokumen="' . $row->dokumen . '" id="getPreview" class="btn btn-xs btn-flat btn-info" data-toggle="tooltip" title="Bukti Kuitansi"><i class="fa fa-file-text"></i></a>
					<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('logistik/pemesanan/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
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
			'kategori_id' => $this->input->post('kategori_id'),
			'tanggal' => tgl_default($this->input->post('tanggal')),
			'nama_barang' => $this->input->post('nama_barang'),
			'jumlah' => $this->input->post('jumlah'),
			'kemasan' => $this->input->post('kemasan'),
			'harga' => replacecoma($this->input->post('harga')),
			'total'	=> replacecoma($this->input->post('total')),
			'pemesan' => $this->input->post('pemesan'),
			'hp' => $this->input->post('hp'),
			'toko' => $this->input->post('toko'),
			'telpon' => $this->input->post('telpon'),
			'keterangan' => $this->input->post('keterangan'),
			'status' => $this->input->post('status'),
			'verifikasi' => $this->input->post('verifikasi'),
			'dokumen' => $this->input->post('dokumen'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Pemesanan Barang");
		}
	}

	public function ajax_update($id = null)
	{

		$data = array(
			'kategori_id' => $this->input->post('kategori_id'),
			'tanggal' => tgl_default($this->input->post('tanggal')),
			'nama_barang' => $this->input->post('nama_barang'),
			'jumlah' => $this->input->post('jumlah'),
			'harga' => replacecoma($this->input->post('harga')),
			'total'	=> replacecoma($this->input->post('total')),
			'pemesan' => $this->input->post('pemesan'),
			'toko'	=> $this->input->post('toko'),
			'hp' => $this->input->post('hp'),
			'telpon' => $this->input->post('telpon'),
			'keterangan' => $this->input->post('keterangan'),
			'status' => $this->input->post('status'),
			'verifikasi' => $this->input->post('verifikasi'),
		);

		$dokumen = $this->input->post('dokumen');
		if(!empty($dokumen)){
			$data['dokumen'] = $dokumen;
		}

		if ($this->validation($id)) {
			if ($dokumen != '') {
				@unlink('./uploads/' . $this->input->post('dokumen_lama'));
			}
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Pemesanan Barang");
		}
	}

	public function ajax_delete($id = null)
	{
		$cek_barang = $this->data->cek_keluar_barang($id);
		if ($cek_barang > 0) {
			echo json_encode(array("status" => FALSE));
		} else {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Pemesanan Barang");
			echo json_encode(array("status" => TRUE));
		}
	}

	public function ajax_delete_all()
	{
		$cek = false;
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$cek_barang = $this->data->cek_keluar_barang($id);
			if ($cek_barang > 0) {
				$cek = true;
			} else {
				$this->data->delete_data($id);
				helper_log("trash", "Menghapus Data Pemesanan Barang");
			}
		}
		if ($cek == false) {
			echo json_encode(array("status" => TRUE));
		} else {
			echo json_encode(array("status" => FALSE));
		}
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules("kategori_id",  "Kategori Barang", "trim|required");
		$this->form_validation->set_rules("tanggal",  "Tanggal Pemesanan", "trim|required");
		$this->form_validation->set_rules("nama_barang",  "Nama Barang", "trim|required");
		$this->form_validation->set_rules("jumlah",  "Jumlah Barang", "trim|required");
		$this->form_validation->set_rules("kemasan",  "Satuan Barang", "trim|required");
		$this->form_validation->set_rules("harga",  "Harga Barang", "trim|required");
		$this->form_validation->set_rules("total",  "Total Harga", "trim|required");
		$this->form_validation->set_rules("pemesan",  "Nama Pemesan", "trim|required");
		$this->form_validation->set_rules("hp",  "Nomor HP Pemesan", "trim|required|min_length[11]|max_length[16]");
		$this->form_validation->set_rules("toko",  "Nama Toko", "trim|required");
		$this->form_validation->set_rules("telpon",  "Nomor Telpon", "trim|required|min_length[11]|max_length[16]");
		$this->form_validation->set_rules("status",  "Status", "trim|required");
		$this->form_validation->set_rules("verifikasi",  "Verifikasi", "trim|required");
		$this->form_validation->set_rules("keterangan",  "Keterangan", "trim");
		$this->form_validation->set_rules("dokumen",  "Bukti Kuitansi", "trim");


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

	public function upload_file()
	{
		$this->load->library('upload');
		if (!empty($_FILES['dokumen-upload']['name'])) {
			$nmfile = "kuitansi_" . time(); //nama file saya beri nama langsung dan diikuti fungsi time
			$config['upload_path'] = './uploads/'; //path folder
			$config['allowed_types'] = 'pdf|jpg|png'; //type yang dapat diakses bisa anda sesuaikan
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
		$filePath = './uploads/' . $dokumen;

		if (file_exists($filePath)) {
			@unlink($filePath);
		}
	}

	public function previewDokumen()
	{
		$dokumen = $this->input->post('dokumen');

		$data['dokumen']     =  $dokumen;

		$this->load->view('logistik/pemesanan/preview', $data);
	}
}

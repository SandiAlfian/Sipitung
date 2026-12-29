<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Persediaan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'logistik/persediaan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('persediaan_m', 'data');
		$this->load->helper('my_helper');
		$this->load->helper('logistik_helper');
		signin();
		group(array('1', '2', '4'));
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Persediaan Barang';
		$data['content'] 	= $this->folder . 'default';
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
			$col[] = $row->nama_barang;
			$col[] = kategori_barang($row->kategori_id);
			$col[] = satuan_barang($row->kemasan);
			$col[] = $row->jumlah;
			$col[] = jumlah_keluar($row->id) ? jumlah_keluar($row->id) : '0';
			$col[] = jumlah_keluar($row->id) ? ($row->jumlah - jumlah_keluar($row->id)) : '0';
			//add html for action
			if (group(array('1', '2', '3', '4'))) {
				$col[] = '<a data-toggle="modal" data-target="#modal-distribusi" href="#" data-jumlah_masuk=' . $row->jumlah . ' data-barang_id=' . $row->id . ' data-kategori_id=' . $row->kategori_id . ' id="getDistribusi" class="btn btn-xs btn-flat btn-info" data-toggle="tooltip" title="Distribusi Barang"><i class="fa fa-cubes"></i> Distribusi Barang</a>';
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



	public function distribusiForm()
	{
		$barang_id = $this->input->post('barang_id');
		$kategori_id = $this->input->post('kategori_id');
		$jumlah_masuk = $this->input->post('jumlah_masuk');
		$jumlah_barang_keluar = jumlah_keluar($barang_id) ? jumlah_keluar($barang_id) : '0';

		$data['barang_id']     	 =  $barang_id;
		$data['kategori_id']     =  $kategori_id;
		$data['jumlah_masuk']    =  $jumlah_masuk;
		$data['sisa_barang']     =  ($jumlah_masuk - $jumlah_barang_keluar);

		$this->load->view('logistik/persediaan/form_distribusi', $data);
	}

	public function distribusiBarang()
	{
		$data = array(
			'barang_id' 	 	=> $this->input->post('barang_id'),
			'kategori_id' 	 	=> $this->input->post('kategori_id'),
			'tanggal' 		 	=> tgl_default($this->input->post('tanggal')),
			'diserahkan_di'  	=> $this->input->post('diserahkan_di'),
			'diserahkan_oleh'	=> $this->input->post('diserahkan_oleh'),
			'diterima_oleh' 	=> $this->input->post('diterima_oleh'),
			'jumlah' 			=> $this->input->post('jumlah_keluar'),
			'keterangan' 		=> $this->input->post('keterangan'),
			'hp' 				=> $this->input->post('hp')
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Pengeluaran Barang");
		}
	}

	private function validation($id = null)
	{
		$data = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules("tanggal", "Tanggal Keluar", "trim|required");
		$this->form_validation->set_rules("diserahkan_di", "Diserahkan Ke", "trim|required");
		$this->form_validation->set_rules("diserahkan_oleh", "Diserahkan Oleh", "trim|required");
		$this->form_validation->set_rules("diterima_oleh", "Diterima Oleh", "trim|required");
		$this->form_validation->set_rules("jumlah_keluar", "Jumlah Keluar", "trim|required");
		$this->form_validation->set_rules("hp", "No HP Penerima", "trim|required");
		$this->form_validation->set_rules("keterangan", "Keterangan", "trim|required");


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

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaran extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'logistik/pengeluaran/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('pengeluaran_m', 'data');
		$this->load->helper('my_helper');
		signin();
		group(array('1', '2', '4'));
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Pengeluaran Barang';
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
			$col[] = nama_barang($row->barang_id);
			$col[] = kategori_barang($row->kategori_id);
			$col[] = $row->jumlah;
			$col[] = $row->diserahkan_di;
			$col[] = $row->diserahkan_oleh;
			$col[] = $row->diterima_oleh;
			$col[] = $row->hp;
			//add html for action
			if (group(array('1', '2', '3', '4'))) {
				$col[] = '<a class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';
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

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Kategori Barang");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Kategori Barang");
		}
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}
}

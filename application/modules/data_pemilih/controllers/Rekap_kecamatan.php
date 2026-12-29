<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_kecamatan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'data_pemilih/rekap_kecamatan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_kecamatan_m', 'data');
		$this->load->helper('dashboard_helper');
		signin();
	}

	public function index()
	{
		$data['head'] 		= 'Rekap Kecamatan';
		$data['content'] 	= $this->folder . 'default';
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
			$col[] = $row->kecamatan;
			$col[] = dotnumber(jumlah_dpt_kecamatan($row->kode));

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

	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}

}

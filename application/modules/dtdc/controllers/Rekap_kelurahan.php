<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_kelurahan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'dtdc/rekap_kelurahan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_kelurahan_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');

		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Rekap Pendukung Per Kelurahan';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kecamatan'] 	= $this->data->get_kecamatan();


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
			$col[] = $no;
			$col[] = $row->kecamatan;
			$col[] = $row->kelurahan;
			$col[] = jumlah_dtdc_kelurahan($row->kecamatan_id, $row->kode) != null ? jumlah_dtdc_kelurahan($row->kecamatan_id, $row->kode) : '-';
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

	public function export()
	{
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;

		$filename = 'REKAP DATA DTDC/PENDUKUNG PER KELURAHAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($kecamatan) {
			$filename = 'REKAP DATA DTDC/PENDUKUNG PER KELURAHAN - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename'] 	= strtoupper($filename);
		$data['kecamatan'] 	= kecamatan($kecamatan);
		$data['record']   	= $this->data->get_rekap_data($kecamatan);

		$this->load->view('dtdc/rekap_kelurahan/export', $data);
	}

	public function pdf()
	{
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		
		$filename = 'REKAP DATA DTDC/PENDUKUNG PER KELURAHAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($kecamatan) {
			$filename = 'REKAP DATA DTDC/PENDUKUNG PER KELURAHAN - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename'] 	= strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['filename'] 	= strtoupper($filename);
		$data['kecamatan'] 	= kecamatan($kecamatan);
		$data['record']   	= $this->data->get_rekap_data($kecamatan);


		$html = $this->load->view('dtdc/rekap_kelurahan/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

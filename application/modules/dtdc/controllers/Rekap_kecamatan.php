<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_kecamatan extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'dtdc/rekap_kecamatan/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('rekap_kecamatan_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');

		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Rekap Pendukung Per Kecamatan';
		$data['content'] 	= $this->folder . 'default';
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
			$col[] = $no;
			$col[] = $row->kecamatan;
			$col[] = jumlah_dtdc_kecamatan($row->kode) != null ? jumlah_dtdc_kecamatan($row->kode) : '-';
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

	public function tps_update()
	{
		$kelurahan_id    = $this->input->post('kelurahan_id');
		$no_tps 	  	= $this->input->post('no_tps');

		$tps 		  = $this->data->get_tps($kelurahan_id);
		$record       = $this->data->get_no_tps($kelurahan_id, $no_tps);

		$data       = "<option value=''>TPS</option>";
		$data       = "<option value='$record->tps' selected='selected'>$record->tps</option>";
		foreach ($tps as $row) {
			if ($row->tps != $record->tps)
				$data .= "<option value='$row->tps'>$row->tps</option>";
		}

		echo json_encode($data);
	}

	public function export()
	{
		$filename = 'REKAP DATA DTDC/PENDUKUNG PER KECAMATAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		$data['filename'] 	= strtoupper($filename);
		$data['record']   	= $this->data->get_rekap_data();

		$this->load->view('dtdc/rekap_kecamatan/export', $data);
	}

	public function pdf()
	{
		$filename = 'REKAP DATA DTDC/PENDUKUNG PER KECAMATAN - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		$data['filename'] 	= strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['filename'] 	= strtoupper($filename);
		$data['record']   	= $this->data->get_rekap_data();


		$html = $this->load->view('dtdc/rekap_kecamatan/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'dtdc/daftar/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('daftar_m', 'data');
		$this->load->helper('my_helper');
		ini_set('memory_limit', '-1');

		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Door To Door Campaign (DTDC)';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kecamatan'] 	= $this->data->get_kecamatan();


		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data Door To Door Campaign (DTDC)';
		$data['record'] 	= $this->data->get_new();
		$data['kecamatan'] 	= $this->data->get_kecamatan();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'form_js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data Door To Door Campaign (DTDC)';
		$data['record'] 	= $this->data->get_id($id);
		$data['kecamatan'] 	= $this->data->get_kecamatan();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'form_js';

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
			$col[] = ddMMMYYYY($row->tanggal);
			$col[] = $row->nama;
			$col[] = $row->nik;
			$col[] = ddMMMYYYY($row->tanggal_lahir);
			$col[] = $row->hp;
			$col[] = $row->kecamatan;
			$col[] = $row->kelurahan;
			$col[] = $row->tps;
			$col[] = $row->personil_id;
			$col[] = user($row->created_id)->fullname;
			//add html for action
			if (group(array('1', '2', '3'))) {
				$col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('dtdc/daftar/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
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
			'tanggal' 	   => tgl_default($this->input->post('tanggal')),
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kelurahan_id' => $this->input->post('kelurahan'),
			'tps' 		   => $this->input->post('tps'),
			'personil_id'  => $this->input->post('personil_id'),
			'dpt_id'  	   => $this->input->post('dpt_id'),
			'tanggal_lahir' => tgl_default($this->input->post('tanggal_lahir')),
			'nik'  	   	   => $this->input->post('nik'),
			'hp'  	   	   => $this->input->post('hp'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data Door To Door Campaign (DTDC)");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'tanggal' 	   => tgl_default($this->input->post('tanggal')),
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kelurahan_id' => $this->input->post('kelurahan'),
			'tps' 		   => $this->input->post('tps'),
			'personil_id'  => $this->input->post('personil_id'),
			'dpt_id'  	   => $this->input->post('dpt_id'),
			'tanggal_lahir' => tgl_default($this->input->post('tanggal_lahir')),
			'nik'  	   	   => $this->input->post('nik'),
			'hp'  	   	   => $this->input->post('hp'),
		);

		if ($this->validation($id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data Door To Door Campaign (DTDC)");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Door To Door Campaign (DTDC)");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Door To Door Campaign (DTDC)");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("nik",  "Nomor NIK DPT", "trim|required|min_length[16]|max_length[16]|is_unique[dtdc.nik]");
			$this->form_validation->set_rules("dpt_id", "Nama DPT", "trim|required|is_dpt_unique[dtdc.dpt_id]");
		} else {
			$this->form_validation->set_rules("nik",  "Nomor NIK DPT", "trim|required|min_length[16]|max_length[16]|nik_unique[dtdc.nik.$id]");
			$this->form_validation->set_rules("dpt_id", "Nama DPT", "trim|required|dpt_unique[dtdc.dpt_id.$id]");
		}

		$this->form_validation->set_rules("kecamatan", "Kecamatan", "trim|required");
		$this->form_validation->set_rules("kelurahan", "Kelurahan", "trim|required");
		$this->form_validation->set_rules("tps", "TPS", "trim|required");
		$this->form_validation->set_rules("personil_id", "Nama Koordinator/Relawan", "trim|required");
		$this->form_validation->set_rules("tanggal_lahir", "Tanggal Lahir", "trim|required");
		$this->form_validation->set_rules("usia", "Usia", "trim|required");
		$this->form_validation->set_rules("hp", "Nomor HP", "trim|required|min_length[11]|max_length[16]");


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

	public function kelurahan_update()
	{
		$kecamatan    = $this->input->post('kecamatan');
		$kelurahan_id = $this->input->post('kelurahan_id');

		$kelurahan = $this->data->get_kelurahan($kecamatan);
		$record     = $this->data->get_kode_kelurahan($kelurahan_id);

		$data       = "<option value=''>Kelurahan/Desa</option>";
		$data       = "<option value='$record->kode' selected='selected'>$record->kelurahan</option>";
		foreach ($kelurahan as $row) {
			if ($row->kode != $record->kode)
				$data .= "<option value='$row->kode'>$row->kelurahan</option>";
		}

		echo json_encode($data);
	}

	public function tps()
	{
		$kelurahan = $this->input->post('kelurahan');

		$tps = $this->data->get_tps($kelurahan);


		echo json_encode($tps);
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



	public function usia()
	{
		$tanggal_lahir  = tgl_default($this->input->post('tanggal_lahir'));

		$usia = usia($tanggal_lahir);


		echo json_encode($usia);
	}

	public function dpt()
	{
		$kelurahan  = $this->input->post('kelurahan');
		$tps        = $this->input->post('tps');
		$usia       = $this->input->post('usia');
		$nik        = $this->input->post('nik');

		$dpt = $this->data->get_dpt($kelurahan, $tps, $usia);

		$data = array();
		foreach ($dpt as $row) {
			if (is_null($row->nik) || $row->nik === $nik && !empty($nik)) {
				$data[] = array(
					'id' => $row->id,
					'nama' => $row->nama . ' (Usia : ' . $row->usia . ')',
				);
			}
		}

		echo json_encode($data);
	}

	public function tim_personil()
	{
		$kecamatan  = $this->input->post('kecamatan');
		$kelurahan  = $this->input->post('kelurahan');

		$personil = $this->data->get_personil($kecamatan, $kelurahan);

		$data = array();
		foreach ($personil as $row) {
			$data[] = array(
				'id' => $row->id,
				'nama' => $row->nama . ' ( ' . $row->nik . ' ) ',
			);
		}

		echo json_encode($data);
	}

	public function export()
	{
		ini_set('memory_limit', '-1');

		$this->load->library('Excelgenerator');

		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
		$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

		$title = 'DATA PENDUKUNG PASLON SIPITUNG';

		$filename = 'REKAP DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($tps) {
			$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan) {
			$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan) {
			$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		$record  	= $this->data->get_dtdc_export($nomor, $kecamatan, $kelurahan, $tps);

		$headers = ['No', 'Tanggal', 'Nama Lengkap', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Koordinator/Relawan'];
		$data = [];
		$no = 1;
		foreach ($record as $row) {
			$data[] = [
				$nomor,
				ddMMMYYYY($row->tanggal),
				$row->nama,
				$row->kecamatan,
				$row->kelurahan,
				$row->tps,
				$row->personil,
			];
			$nomor++;
		}

		// Generate Excel
		$this->excelgenerator->generate($title, $data, $headers, kecamatan($kecamatan), kelurahan($kelurahan), $tps, strtoupper($filename) . '.xlsx', TRUE);
	}

	public function pdf()
	{
		ini_set('memory_limit', '-1');

		$this->load->library('Exportpdf');

		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
		$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

		$title = 'DATA PENDUKUNG PASLON SIPITUNG';

		// filename dari pdf ketika didownload
		$filename = 'REKAP DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		$filename = 'REKAP DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($tps) {
			$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan) {
			$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan) {
			$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		$record  	= $this->data->get_dtdc_export($nomor, $kecamatan, $kelurahan, $tps);

		$headers = ['No', 'Tanggal', 'Nama Lengkap', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Koordinator/Relawan'];

		$columnWidths = [8, 30, 50, 25, 25, 25, 25, 25, 25, 25, 25, 25];

		$data = [];
		foreach ($record as $row) {
			$data[] = [
				$nomor,
				ddMMMYYYY($row->tanggal),
				$row->nama,
				$row->kecamatan,
				$row->kelurahan,
				$row->tps,
				$row->personil,
			];
			$nomor++;
		}

		// Generate PDF
		$this->exportpdf->generate($title, $data, $headers, kecamatan($kecamatan), kelurahan($kelurahan), $tps, strtoupper($filename) . '.pdf', TRUE, $columnWidths);
	}
	// public function export()
	// {
	// 	$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
	// 	$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
	// 	$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
	// 	$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

	// 	$filename = 'REKAP DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

	// 	if ($tps) {
	// 		$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kelurahan) {
	// 		$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kecamatan) {
	// 		$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	}

	// 	$data['filename'] 	= strtoupper($filename);
	// 	$data['kecamatan'] 	= kecamatan($kecamatan);
	// 	$data['kelurahan'] 	= kelurahan($kelurahan);
	// 	$data['tps'] 		= $tps;
	// 	$data['nomor'] 		= $nomor;
	// 	$data['record']   	= $this->data->get_dtdc_export($nomor, $kecamatan, $kelurahan, $tps);

	// 	$this->load->view('dtdc/daftar/export', $data);
	// }

	// public function pdf()
	// {
	// 	$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
	// 	$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
	// 	$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
	// 	$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

	// 	// filename dari pdf ketika didownload
	// 	$filename = 'REKAP DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

	// 	// setting paper
	// 	$paper = 'A4';
	// 	//orientasi paper potrait / landscape	
	// 	$orientation = "landscape";

	// 	// filename dari pdf ketika didownload
	// 	if ($tps) {
	// 		$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kelurahan) {
	// 		$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kecamatan) {
	// 		$filename = 'REKAP DATA DTDC - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	}

	// 	$data['filename'] 	= strtoupper($filename);
	// 	$data['kecamatan'] 	= kecamatan($kecamatan);
	// 	$data['kelurahan'] 	= kelurahan($kelurahan);
	// 	$data['tps'] 		= $tps;
	// 	$data['nomor'] 		= $nomor;
	// 	$data['record']   	= $this->data->get_dtdc_pdf($nomor, $kecamatan, $kelurahan, $tps);


	// 	$html = $this->load->view('dtdc/daftar/export', $data, true);
	// 	$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	// }

	public function total_data()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;

		$data = $this->data->total_data_dtdc($kecamatan, $kelurahan, $tps);

		echo dotnumber($data);
	}
}

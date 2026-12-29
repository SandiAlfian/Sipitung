<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dpt extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'data_pemilih/dpt/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('dpt_m', 'data');
		$this->load->helper('my_helper');
		// $this->load->library('pdfgenerator');
		ini_set('memory_limit', '-1');


		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'DPT';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kecamatan']	= $this->data->get_kecamatan();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data DPT';
		$data['record'] 	= $this->data->get_new();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data DPT';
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
			$col[] = '<input type="checkbox" class="data-check" value="' . $row->id . '">';
			$col[] = $row->nik ? $row->nik : '-';
			$col[] = $row->nama;
			$col[] = $row->sex;
			$col[] = $row->usia;
			$col[] = date('Y') - $row->usia;
			$col[] = $row->alamat;
			$col[] = kecamatan($row->kecamatan_id);
			$col[] = kelurahan($row->kelurahan_id);
			$col[] = $row->nomor_tps;
			$col[] = $row->rt;
			$col[] = $row->keterangan ? '<button type="button" class="btn btn-xs btn-flat btn-success" data-toggle="tooltip" title="TERDAFTAR DTDC"> TERDAFTAR DTDC <i class="fa fa-check"></i>' :
				'<a data-toggle="modal" data-target="#modal-daftar" href="#"  data-dpt_id=' . $row->id . ' id="getDaftar" data-toggle="tooltip" class="btn btn-xs btn-flat btn-danger" title="BELUM TERDAFTAR DTDC"> BELUM TERDAFTAR DTDC <i class="fa fa-close"></i></a>';
			//add html for action
			// $col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('data/personil/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
			//       <a class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';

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

	public function personil()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		// $tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;


		$personil = $this->data->get_personil($kecamatan, $kelurahan);

		echo json_encode($personil);
	}

	public function export()
	{
		ini_set('memory_limit', '-1');
		$this->load->library('Excelgenerator');

		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
		$keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : NULL;
		$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

		$title = 'DATA PEMILIH TETAP ';

		$filename = 'REKAP DATA PEMILIH TETAP - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($tps) {
			$filename = 'REKAP DATA PEMILIH TETAP - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan) {
			$filename = 'REKAP DATA PEMILIH TETAP - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan) {
			$filename = 'REKAP DATA PEMILIH TETAP - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		$record  	= $this->data->get_dpt_export($nomor, $kecamatan, $kelurahan, $tps, $keterangan);

		$headers = ['No', 'Nama Lengkap', 'Usia', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Keterangan'];
		$data = [];
		$no = 1;
		foreach ($record as $row) {
			$data[] = [
				$nomor,
				$row->nama,
				$row->usia,
				kecamatan($row->kecamatan_id),
				kelurahan($row->kelurahan_id),
				$row->nomor_tps,
				$row->keterangan == 1 ? 'TERDAFTAR DTDC' : 'BELUM TERDAFTAR DTDC',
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
		$keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : NULL;
		$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

		$title = 'DATA PEMILIH TETAP ';

		// filename dari pdf ketika didownload
		$filename = 'REKAP DATA PEMILIH TETAP - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		$record  	= $this->data->get_dpt_export($nomor, $kecamatan, $kelurahan, $tps, $keterangan);

		$headers = ['No', 'Nama Lengkap', 'Usia', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Keterangan'];

		$columnWidths = [8, 60, 10, 25, 35, 15, 40];

		$data = [];
		$no = 1;
		foreach ($record as $row) {
			$data[] = [
				$nomor,
				$row->nama,
				$row->usia,
				kecamatan($row->kecamatan_id),
				kelurahan($row->kelurahan_id),
				$row->nomor_tps,
				$row->keterangan == 1 ? 'TERDAFTAR DTDC' : 'BELUM TERDAFTAR DTDC',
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
	// 	$keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : NULL;
	// 	$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

	// 	$filename = 'REKAP DATA DPT - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

	// 	if ($tps) {
	// 		$filename = 'REKAP DATA DPT - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kelurahan) {
	// 		$filename = 'REKAP DATA DPT - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kecamatan) {
	// 		$filename = 'REKAP DATA DPT - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	}

	// 	$data['filename'] 	= strtoupper($filename);
	// 	$data['kecamatan'] 	= kecamatan($kecamatan);
	// 	$data['kelurahan'] 	= kelurahan($kelurahan);
	// 	$data['tps'] 		= $tps;
	// 	$data['keterangan'] = $keterangan;
	// 	$data['nomor'] 		= $nomor;
	// 	$data['record']   	= $this->data->get_dpt_export($nomor, $kecamatan, $kelurahan, $tps, $keterangan);

	// 	$this->load->view('data_pemilih/dpt/export', $data);
	// }

	// public function pdf()
	// {
	// 	$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
	// 	$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
	// 	$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
	// 	$keterangan      = isset($_POST['keterangan']) ? $_POST['keterangan'] : NULL;
	// 	$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

	// 	// filename dari pdf ketika didownload
	// 	$filename = 'REKAP DATA DPT - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

	// 	// setting paper
	// 	$paper = 'A4';
	// 	//orientasi paper potrait / landscape	
	// 	$orientation = "landscape";


	// 	// filename dari pdf ketika didownload
	// 	if ($tps) {
	// 		$filename = 'REKAP DATA DPT - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kelurahan) {
	// 		$filename = 'REKAP DATA DPT - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	} else if ($kecamatan) {
	// 		$filename = 'REKAP DATA DPT - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
	// 	}

	// 	$data['filename'] 	= strtoupper($filename);
	// 	$data['kecamatan'] 	= kecamatan($kecamatan);
	// 	$data['kelurahan'] 	= kelurahan($kelurahan);
	// 	$data['tps'] 		= $tps;
	// 	$data['keterangan'] = $keterangan;
	// 	$data['nomor'] 		= $nomor;
	// 	$data['record']   	= $this->data->get_dpt_pdf($nomor, $kecamatan, $kelurahan, $tps, $keterangan);


	// 	$html = $this->load->view('data_pemilih/dpt/export', $data, true);

	// 	$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	// }

	public function total_data()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
		$keterangan        = isset($_POST['keterangan']) ? $_POST['keterangan'] : NULL;

		$data = $this->data->total_data_dpt($kecamatan, $kelurahan, $tps, $keterangan);

		echo dotnumber($data);
	}

	public function form_daftar_dtdc()
	{
		$dpt_id 	  = $this->input->post('dpt_id');
		$personil 	  = $this->input->post('personil');

		$data['record']     =  $this->data->get_id($dpt_id);
		$data['personil_id']   =  $personil;

		// RANDOM NIK VALUE
		do {
			$randomNumber = str_pad(rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
		} while ($this->data->cek_random_nik('9999' . $randomNumber)); // Ulang jika nomor sudah ada

		$data['nik']   =  '9999' . $randomNumber;

		$this->load->view('data_pemilih/dpt/form', $data);
	}

	public function pendaftaran_dtdc()
	{
		$data = array(
			'tanggal' 	 	=> tgl_default($this->input->post('tanggal')),
			'dpt_id' 	 	=> $this->input->post('dpt_id'),
			'kecamatan_id' 	=> $this->input->post('kecamatan_id'),
			'kelurahan_id' 	=> $this->input->post('kelurahan_id'),
			'tps' 	 		=> $this->input->post('tps'),
			'personil_id' 	=> $this->input->post('personil_id'),
			'tanggal_lahir' => tgl_default($this->input->post('tanggal_lahir')),
			'nik' 	 		=> $this->input->post('nik'),
			'hp' 	 		=> $this->input->post('hp'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_dtdc($data);
			helper_log("add", "Menambah Data Door To Door Campaign (DTDC)");
		}
	}

	private function validation($id = null)
	{
		$data = array('success' => false, 'messages' => array());

		$this->form_validation->set_rules("nik",  "NIK", "trim|required|min_length[16]|max_length[16]|is_unique[dtdc.nik]");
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

	public function usia()
	{
		$tanggal_lahir  = tgl_default($this->input->post('tanggal_lahir'));

		$usia = usia($tanggal_lahir);


		echo json_encode($usia);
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

	public function validasi_nik()
	{
		$nik  = $this->input->post('nik');

		$cek_nik = $this->data->cek_nik($nik);
		if ($cek_nik == TRUE) {
			$data['validasi'] = TRUE;
		} else {
			$data['validasi'] = FALSE;
		}

		echo json_encode($data);
	}
}

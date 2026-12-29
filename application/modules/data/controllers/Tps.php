<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tps extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'data/tps/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('tps_m', 'data');
		$this->load->helper('my_helper');
        $this->load->library('pdfgenerator');
		signin();
		admin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Master Data TPS';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kecamatan'] 	= $this->data->get_kecamatan();

		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data TPS';
		$data['record'] 	= $this->data->get_new();
		$data['kecamatan'] 	= $this->data->get_kecamatan();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data TPS';
		$data['record'] 	= $this->data->get_id($id);
		$data['kecamatan'] 	= $this->data->get_kecamatan();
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
			$col[] = $row->kecamatan;
			$col[] = $row->kelurahan;
			$col[] = $row->kode;
			$col[] = $row->tps;
			$col[] = jumlah_pemilih($row->kecamatan_id, $row->kelurahan_id, $row->tps);
			$col[] = $row->qc ? '<i class="fa fa-check bg-success p5"></i>' : '<i class="fa fa-close bg-danger p5"></i>';
			//add html for action
			$col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('data/tps/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
                  <a class="btn btn-xs btn-flat btn-danger" data-toggle="tooltip" title="Hapus" onclick="deleted(' . "'" . $row->id . "'" . ')"><i class="fa fa-trash"></i></a>';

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
		$kelurahan_id = $this->input->post('kelurahan');
		$data = array(
			'provinsi_id' => '63',
			'kabupaten_id' => '6303',
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kelurahan_id' => $kelurahan_id,
			'tps' => $this->input->post('tps'),
			'alamat' => $this->input->post('alamat'),
			'qc' => $this->input->post('qc'),
		);

		// var_dump($kelurahan_id);die;

		if ($this->validation(null, $kelurahan_id)) {
			$insert = $this->data->insert_data($data);
			helper_log("add", "Menambah Data TPS");
		}
	}

	public function ajax_update($id = null)
	{
		$kelurahan_id = $this->input->post('kelurahan');
		$data = array(
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kelurahan_id' => $kelurahan_id,
			'tps' => $this->input->post('tps'),
			'alamat' => $this->input->post('alamat'),
			'qc' => $this->input->post('qc'),
		);

		if ($this->validation($id, $kelurahan_id)) {
			$this->data->update_data($data, $id);
			helper_log("edit", "Merubah Data TPS");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data TPS");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data TPS");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null, $kelurahan_id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("tps",  "Nomor TPS", "trim|required|is_tps_unique[ref_tps.tps.kelurahan_id.$kelurahan_id]");
		} else {
			$this->form_validation->set_rules("tps",  "Nomor TPS", "trim|required|tps_unique[ref_tps.tps.kelurahan_id.$kelurahan_id.$id]");
		}
		// $this->form_validation->set_rules("tps", "Nomor TPS", "trim|required");
		$this->form_validation->set_rules("kecamatan", "Kecamatan", "trim|required");
		$this->form_validation->set_rules("kelurahan", "Kelurahan", "trim|required");
		$this->form_validation->set_rules("alamat", "Alamat", "trim");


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

	public function export()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;

		$filename = 'REKAP DATA TPS - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($kelurahan) {
			$filename = 'REKAP DATA TPS - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan) {
			$filename = 'REKAP DATA TPS - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename']     = strtoupper($filename);
		$data['kecamatan']    = kecamatan($kecamatan);
		$data['kelurahan']    = kelurahan($kelurahan);
		$data['record']       = $this->data->get_rekap_data($kecamatan, $kelurahan);

		$this->load->view('data/tps/export', $data);
	}

	public function pdf()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;

		$filename = 'REKAP DATA TPS - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($kelurahan) {
			$filename = 'REKAP DATA TPS - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan) {
			$filename = 'REKAP DATA TPS - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}


		$data['filename']     = strtoupper($filename);

		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape	
		$orientation = "landscape";

		$data['filename']     = strtoupper($filename);
		$data['kecamatan']    = kecamatan($kecamatan);
		$data['kelurahan']    = kelurahan($kelurahan);
		$data['record']       = $this->data->get_rekap_data($kecamatan, $kelurahan);


		$html = $this->load->view('data/tps/export', $data, true);
		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}
}

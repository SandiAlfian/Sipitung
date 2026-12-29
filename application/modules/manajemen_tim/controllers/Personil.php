<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Personil extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'manajemen_tim/personil/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('personil_m', 'data');
		$this->load->helper('my_helper');
		$this->load->library('pdfgenerator');
		signin();
	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Daftar Personil';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['kategori'] 	= $this->data->get_kategori_tim();
		$data['kecamatan']	= $this->data->get_kecamatan();


		$this->load->view('template/default', $data);
	}

	public function created()
	{
		$data['head'] 		= 'Tambah Data Personil';
		$data['record'] 	= $this->data->get_new();
		$data['kecamatan'] 	= $this->data->get_kecamatan();
		$data['kategori'] 	= $this->data->get_kategori();
		$data['content'] 	= $this->folder . 'form';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'form_js';

		$this->load->view('template/default', $data);
	}

	public function updated($id = null)
	{

		$data['head'] 		= 'Ubah Data Personil';
		$data['record'] 	= $this->data->get_id($id);
		$data['kecamatan'] 	= $this->data->get_kecamatan();
		$data['kategori'] 	= $this->data->get_kategori();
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
			$col[] = $row->nik;
			$col[] = $row->nama;
			$col[] = $row->panggilan;
			$col[] = $row->hp;
			$col[] = kecamatan($row->kecamatan_id);
			$col[] = kelurahan($row->kelurahan_id);
			$col[] = $row->tps;
			$col[] = tim_personil_group($row->id);

			//add html for action
			if (group(array('1', '2', '3'))) {
				$col[] = '<a class="btn btn-xs btn-flat btn-warning" onclick="edit_data();" href="' . site_url('manajemen_tim/personil/updated/' . $row->id) . '" data-toggle="tooltip" title="Edit"><i class="fa fa-pencil"></i></a>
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
			'nik' => $this->input->post('nik'),
			'nama' => $this->input->post('nama'),
			'panggilan' => $this->input->post('panggilan'),
			'sex' => $this->input->post('sex'),
			'hp' => $this->input->post('hp'),
			'alamat' => $this->input->post('alamat'),
			'rt' => $this->input->post('rt'),
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kelurahan_id' => $this->input->post('kelurahan'),
			'tps' => $this->input->post('tps'),
		);

		if ($this->validation()) {
			$insert = $this->data->insert_data($data);
			$kategori = $this->input->post('kategori');
			if (!empty($kategori)) {
				$kategori_data = [];
				foreach ($kategori as $idx) {
					$group_id = $this->data->get_kategori_id($idx);
					$kategori_data[] = array('personil_id' => $insert, 'kategori_id' => $idx, 'group_id' => $group_id, 'created_at' => date('Y-m-d H:i:s'));
				}
				$this->data->insert_kategori_personil($kategori_data);
			}
			if (in_array(5, $kategori)) {
				$this->db->trans_begin();
				$data_user = array(
					'fullname' => $this->input->post('nama'),
					'username' => $this->input->post('nik'),
					'email' => $this->input->post('nik') . '@saksi.SIPITUNG',
					'password' => password_hash(substr($this->input->post('nik'), 8, 4), PASSWORD_BCRYPT),
					'telpon' => $this->input->post('hp'),
					'level' => 7,
					'active' => 1,
				);
				$this->data->insert_users($data_user);
				// Mengecek apakah semua query berhasil
				if ($this->db->trans_status() === FALSE) {
					// Jika ada yang gagal, rollback
					$this->db->trans_rollback();
					return false;
				} else {
					// Jika berhasil, commit
					$this->db->trans_commit();
					return true;
					helper_log("add", "Menambah Data Users Personil");
				}
			}

			helper_log("add", "Menambah Data Personil");
		}
	}

	public function ajax_update($id = null)
	{
		$data = array(
			'nik' => $this->input->post('nik'),
			'nama' => $this->input->post('nama'),
			'panggilan' => $this->input->post('panggilan'),
			'sex' => $this->input->post('sex'),
			'hp' => $this->input->post('hp'),
			'alamat' => $this->input->post('alamat'),
			'rt' => $this->input->post('rt'),
			'kecamatan_id' => $this->input->post('kecamatan'),
			'kelurahan_id' => $this->input->post('kelurahan'),
			'tps' => $this->input->post('tps'),
		);

		if ($this->validation($id)) {
			$update = $this->data->update_data($data, $id);
			$kategori = $this->input->post('kategori');
			if (!empty($kategori)) {
				$kategori_data = [];
				$this->data->delete_kategori_personil($id);
				foreach ($kategori as $idx) {
					$group_id = $this->data->get_kategori_id($idx);
					$kategori_data[] = array('personil_id' => $id, 'kategori_id' => $idx, 'group_id' => $group_id, 'created_at' => date('Y-m-d H:i:s'));
				}
				$this->data->insert_kategori_personil($kategori_data);
			}
			if (in_array(5, $kategori)) {
				$this->db->trans_begin();
				$data_user = array(
					'fullname' => $this->input->post('nama'),
					'username' => $this->input->post('nik'),
					'email' => $this->input->post('nik') . '@saksi.SIPITUNG',
					'password' => password_hash(substr($this->input->post('nik'), 8, 4), PASSWORD_BCRYPT),
					'telpon' => $this->input->post('hp'),
					'level' => 7,
					'active' => 1,
					'deleted_at' => NULL,
					'deleted_id' => NULL,
				);
				$this->data->update_users($data_user, $this->input->post('nik_lama'));
				// Mengecek apakah semua query berhasil
				if ($this->db->trans_status() === FALSE) {
					// Jika ada yang gagal, rollback
					$this->db->trans_rollback();
					return false;
				} else {
					// Jika berhasil, commit
					$this->db->trans_commit();
					return true;
					helper_log("add", "Menambah Data Users Personil");
				}
			} else {
				$this->data->delete_users($this->input->post('nik_lama'));
				helper_log("trash", "Menghapus Data Users Personil");
			}
			helper_log("edit", "Merubah Data Personil");
		}
	}

	public function ajax_delete($id = null)
	{
		$this->data->delete_data($id);
		helper_log("trash", "Menghapus Data Personil");
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_all()
	{
		$list_id = $this->input->post('id');
		foreach ($list_id as $id) {
			$this->data->delete_data($id);
			helper_log("trash", "Menghapus Data Personil");
		}
		echo json_encode(array("status" => TRUE));
	}

	private function validation($id = null)
	{
		//$id = $this->input->post('id');
		$data = array('success' => false, 'messages' => array());

		if (!$id) {
			$this->form_validation->set_rules("nik",  "NIK personil", "trim|required|min_length[16]|max_length[16]|is_unique[tim_personil.nik]");
		} else {
			$this->form_validation->set_rules("nik",  "NIK personil", "trim|required|min_length[16]|max_length[16]|nik_unique[tim_personil.nik.$id]");
		}
		$this->form_validation->set_rules("nama", "Nama Lengkap personil", "trim|required");
		$this->form_validation->set_rules("panggilan", "Panggilan personil", "trim");
		$this->form_validation->set_rules("sex", "Jenis kelamin personil", "trim|required");
		$this->form_validation->set_rules("kecamatan", "Kecamatan", "trim|required");
		$this->form_validation->set_rules("kelurahan", "Kelurahan", "trim|required");
		$this->form_validation->set_rules("hp", "No Handphone personil", "trim|required|min_length[11]|max_length[16]");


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
		$no_tps 	  = $this->input->post('no_tps');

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
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
		$kategori   = isset($_POST['kategori']) ? $_POST['kategori'] : NULL;
		$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

		$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

		if ($tps && $kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($tps && !$kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan && $kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan && !$kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan && $kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan && !$kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		$data['filename'] 	= strtoupper($filename);
		$data['kecamatan'] 	= kecamatan($kecamatan);
		$data['kelurahan'] 	= kelurahan($kelurahan);
		$data['tps'] 		= $tps;
		$data['kategori'] 	= group_tim($kategori);
		$data['record']   	= $this->data->get_personil_export($nomor, $kecamatan, $kelurahan, $tps, $kategori);

		$this->load->view('manajemen_tim/personil/export', $data);
	}

	public function pdf()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
		$kategori   = isset($_POST['kategori']) ? $_POST['kategori'] : NULL;
		$nomor      = isset($_POST['nomor']) ? $_POST['nomor'] : NULL;

		// filename dari pdf ketika didownload
		$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		// setting paper
		$paper = 'A4';
		//orientasi paper potrait / landscape
		$orientation = "portrait";


		// filename dari pdf ketika didownload
		if ($tps && $kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($tps && !$kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan && $kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kelurahan && !$kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan && $kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kecamatan && !$kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		} else if ($kategori) {
			$filename = 'REKAP DATA PERSONIL SIPITUNG - ' . group_tim($kategori) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
		}

		$data['filename'] 	= strtoupper($filename);
		$data['kecamatan'] 	= kecamatan($kecamatan);
		$data['kelurahan'] 	= kelurahan($kelurahan);
		$data['tps'] 		= $tps;
		$data['kategori'] 	= group_tim($kategori);
		$data['record']   	= $this->data->get_personil_pdf($nomor, $kecamatan, $kelurahan, $tps, $kategori);


		$html = $this->load->view('manajemen_tim/personil/export', $data, true);

		$this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
	}

	public function total_data()
	{
		$kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
		$kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
		$tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;

		$data = $this->data->total_data_personil($kecamatan, $kelurahan, $tps);

		echo dotnumber($data);
	}
}

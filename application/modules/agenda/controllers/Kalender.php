<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kalender extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */

	public $folder = 'agenda/kalender/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('kalender_m', 'data');
		$this->load->helper('my_helper');
		signin();

	}

	//halaman index
	public function index()
	{
		$data['head'] 		= 'Kalender Agenda';
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';
		$data['agenda'] 	= $this->data->get_agenda();

		$this->load->view('template/default', $data);
	}

	public function detailAgenda()
	{
		$id = $this->input->post('id');
		
		$data['record'] 	= $this->data->get_id($id);

		$this->load->view('agenda/kalender/detail', $data);
	}
	
	public function daftarAgenda()
	{
		$tanggal = $this->input->post('tanggal');
		
		$data['tanggal'] 	= $tanggal;
		$data['record'] 	= $this->data->get_agenda_tanggal($tanggal);

		$this->load->view('agenda/kalender/daftar', $data);
	}


	public function ajax_csfr()
	{
		echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
	}
}

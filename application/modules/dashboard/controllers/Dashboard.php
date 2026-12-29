<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'dashboard/';
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('dashboard_m', 'data');
		$this->load->helper('dashboard_helper');
		signin();
	}
	
	public function index()
	{
		$data['head'] 			= 'Dashboard';
		$data['content'] 		= $this->folder.'default';
		$data['style'] 			= $this->folder.'style';
		$data['js'] 			= $this->folder.'js';
		$data['kecamatan'] 		= $this->data->get_kecamatan();

		$this->load->view('template/default', $data);
	}

	public function onprogres()
	{
		$data['head'] 			= 'Dashboard';
		$data['content'] 		= $this->folder.'onprogres';
		$data['style'] 			= $this->folder.'style';
		$data['js'] 			= $this->folder.'js';

		$this->load->view('template/default', $data);
	}
}

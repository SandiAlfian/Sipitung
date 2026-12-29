<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'auth/auth/';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('auth_m', 'data');
	}

	public function index()
	{
		//echo password_hash('admin', PASSWORD_BCRYPT);

		$data['title'] 		= 'LOGIN SIPITUNG - SISTEM INFORMASI PERHITUNGAN SUARA';
		$data['record'] 	= FALSE;
		$data['content'] 	= $this->folder . 'default';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';


		$this->load->view($data['content'], $data);
	}

	public function login()
	{
		$user_post = $this->input->post('user');
		$pass_post = $this->input->post('password');


		$this->form_validation->set_rules('user', 'Email/Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == TRUE) {
			if ($this->_resolve_user_login($user_post, $pass_post)) {

				$user_ID = $this->_get_userID($user_post);
				$username = $this->_get_username($user_post);
				$fullname = $this->_get_fullname($user_post);
				$ip_address = $this->input->ip_address();
				$level = $this->_get_level($user_post);

				$create_session = array(
					'userID' => $user_ID,
					'username' => $username,
					'fullname' => $fullname,
					'ip_address' => $ip_address,
					'signin' => TRUE,
					'level' => $level,
				);

				$this->session->set_userdata($create_session);
				helper_log("login", "Login Pada Sistem");
				if($level == 7){
					redirect('perolehan_suara');
				}else{
					redirect('dashboard');
				}
			} else {
				$this->session->set_flashdata('flasherror', 'Email/Username & Password Tidak Ditemukan.');
				$this->index();
			}
		} else {
			$this->session->set_flashdata('flasherror', validation_errors('<div class="error">', '</div>'));
			$this->index();
		}
	}

	private function _resolve_user_login($user_post, $pass_post)
	{
		$hash = $this->data->get_user($user_post);
		return $this->_verify_password_hash($pass_post, $hash);
	}

	private function _get_userID($user_post)
	{
		$userID = $this->data->get_userID($user_post);
		return $userID;
	}

	private function _get_username($user_post)
	{
		$username = $this->data->get_username($user_post);
		return $username;
	}

	private function _get_fullname($user_post)
	{
		$fullname = $this->data->get_fullname($user_post);
		return $fullname;
	}

	private function _get_level($user_post)
	{
		$level = $this->data->get_level($user_post);
		return $level;
	}

	private function _verify_password_hash($pass_post, $hash)
	{
		return password_verify($pass_post, $hash);
	}

	public function logout()
	{
		$this->session->unset_userdata('userID');
		$this->session->unset_userdata('password');
		$this->session->sess_destroy();
		helper_log("logout", "Logout Pada Sistem");
		redirect('/');
	}

	public function sandi()
	{
		$data['title'] 		= 'RESET PASSWORD SIPITUNG - SISTEM INFORMASI PERHITUNGAN SUARA';
		$data['record'] 	= FALSE;
		$data['content'] 	= $this->folder . 'sandi';
		$data['style'] 		= $this->folder . 'style';
		$data['js'] 		= $this->folder . 'js';

		$this->load->view($data['content'], $data);
	}

	public function reset()
	{
		$find = $this->db->get_where('users', array('email' => $this->input->post('email'), 'deleted_at' => null, 'level' => 3))->row();
		if (!$find) {
			$this->session->set_flashdata('flasherror', 'Alamat Email Yang Anda Masukan Tidak Terdapat Dalam Database Kami, Hubungi Administrator.');
			redirect('login/sandi');
		} else {
			$password = $this->random_password();
			$data = array(
				'password' => password_hash($password, PASSWORD_BCRYPT),
				'updated_at' => date('Y-m-d H:i:s')
			);
			$this->data->update($data, $find->id);
			$this->session->set_flashdata('flashconfirm', 'Password Anda Adalah <b>' . $password . '</b><br>Mohon Dicatat Segera, Silahkan Login Langsung Dengan Password Tertera. <br>Jika Ada Kendala Hubungi Administrator.');
			redirect('login/sandi');
		}
	}

	private function random_password()
	{
		$alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
		$password = array();
		$alpha_length = strlen($alphabet) - 1;
		for ($i = 0; $i < 8; $i++) {
			$n = rand(0, $alpha_length);
			$password[] = $alphabet[$n];
		}
		return implode($password);
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_m extends MY_Model
{
	public $table = ''; // you MUST mention the table name
	public $primary_key = 'id'; // you MUST mention the primary key
	
    public function __construct()
	{
		$this->timestamps = TRUE;
		$this->soft_deletes = TRUE;
		parent::__construct();
	}

	public function get_kecamatan()
    {
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->order_by('kecamatan', 'ASC')->get('ref_kecamatan');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
}
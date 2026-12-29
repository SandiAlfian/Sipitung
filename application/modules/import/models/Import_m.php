<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import_m extends MY_Model
{
	public $table = 'informasi'; // you MUST mention the table name
	public $primary_key = 'id'; // you MUST mention the primary key
	
    public function __construct()
	{
		$this->timestamps = TRUE;
		$this->soft_deletes = TRUE;
		parent::__construct();
	}

	function get_kelurahan_id($str = null)
    {
        $this->db->like('kelurahan', $str);
        $this->db->where('deleted_at', NULL);
        $query = $this->db->get('ref_kelurahan');
        return $query->row();
    }

	public function insert_tps($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = 1;
        $this->db->insert('ref_tps', $data);
        return $this->db->insert_id();
    }

	function find_tps_id($kode = null, $urut=null)
    {
        $this->db->where('kode', $kode);
        $this->db->where('urut', $urut);
        $query = $this->db->get('ref_tps');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

    function get_data_tps()
    {
        $this->db->where('deleted_at', null);
        $this->db->where('status','0');
        $this->db->limit(1);
        $this->db->order_by('id','ASC');
        $query = $this->db->get('ref_tps');
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }

    public function insert_dpt($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = 1;
        $this->db->insert('dpt', $data);
        return $this->db->insert_id();
    }

    public function update_tps($id = null, $dpt=null)
    {
        $data['status'] = 1;
        //$data['dpt'] = $dpt;
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = 1;
        $this->db->where('id', $id);
        $this->db->update('ref_tps', $data);
        return $this->db->affected_rows();
    }
	
}
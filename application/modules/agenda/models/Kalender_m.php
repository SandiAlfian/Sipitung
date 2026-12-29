<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kalender_m extends MY_Model
{
    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    public function get_agenda()
    {
        $this->db->select('a.*, b.warna');
        $this->db->from('agenda a');
        $this->db->join('agenda_kategori b', 'a.kategori_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->order_by('a.tanggal', 'ASC');
        $this->db->order_by('a.jam', 'ASC');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

    public function get_agenda_tanggal($tanggal = null)
    {
        $this->db->select('a.*, b.warna');
        $this->db->from('agenda a');
        $this->db->join('agenda_kategori b', 'a.kategori_id = b.id', 'LEFT');
        $this->db->where('a.tanggal', $tanggal);
        $this->db->where('a.deleted_at', NULL);
        $this->db->order_by('a.tanggal', 'ASC');
        $this->db->order_by('a.jam', 'ASC');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

    function get_id($id = null)
    {
        $this->db->where('id', $id);
        $this->db->where('deleted_at', NULL);
        $query = $this->db->get('agenda');
        return $query->row();
    }
}

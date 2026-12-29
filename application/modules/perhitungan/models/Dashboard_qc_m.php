<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_qc_m extends MY_Model
{
    public $table = ''; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    // public function hasil_perhitungan()
    // {
    //     $this->db->select('SUM(paslon1) as jml_paslon1, SUM(paslon2) as jml_paslon2, SUM(tidak_sah) as jml_tidak_sah, SUM(jumlah) as jml_total',);
    //     $this->db->where('deleted_at', NULL);
    //     $sql = $this->db->get('perhitungan_qc');
    //     if ($sql->num_rows() > 0) {
    //         return $sql->row();
    //     } else {
    //         return FALSE;
    //     }
    // }

    public function hasil_perhitungan($kecamatan, $kelurahan, $tps)
    {
        if ($tps) {
            $this->db->where('tps', $tps);
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('kecamatan_id', $kecamatan);
        } 
    
        $this->db->select('SUM(paslon1) as jml_paslon1, SUM(paslon2) as jml_paslon2, SUM(tidak_sah) as jml_tidak_sah, SUM(jumlah) as jml_total',);
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->get('perhitungan_qc');
        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    // GET DATA
    public function get_kecamatan()
    {
        $this->db->select('a.*');
        $this->db->from('ref_kecamatan a');
        $this->db->join('ref_tps b', 'a.kode = b.kecamatan_id', 'LEFT');
        $this->db->where('b.qc', '1');
        $this->db->where('a.deleted_at', NULL);
        $this->db->group_by('a.kode');
        $sql = $this->db->order_by('a.kecamatan', 'ASC')->get();
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Kecamatan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->kode] = $row->kecamatan;
            }
            return $dropdown;
        } else {
            $dropdown['0'] = 'Kecamatan';
            return $dropdown;
        }
    }

    public function get_kelurahan($kecamatan)
    {
        $this->db->select('a.*');
        $this->db->from('ref_kelurahan a');
        $this->db->join('ref_tps b', 'a.kode = b.kelurahan_id', 'LEFT');
        $this->db->where('b.qc', '1');
        $this->db->where('a.deleted_at', NULL);
        $this->db->where('a.kecamatan_id', $kecamatan);
        $this->db->group_by('a.kode');
        $sql = $this->db->order_by('a.kelurahan', 'ASC')->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_tps($kelurahan)
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('kelurahan_id', $kelurahan);
        $this->db->where('qc', '1');
        $sql = $this->db->order_by('tps', 'ASC')->get('ref_tps');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
}

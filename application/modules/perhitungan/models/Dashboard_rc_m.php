<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_rc_m extends MY_Model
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
    //     $sql = $this->db->get('perhitungan');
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

        $this->db->where('deleted_at', NULL);

        $subquery = $this->db->select('tps_id, MAX(paslon1) as paslon1, MAX(paslon2) as paslon2, MAX(tidak_sah) as tidak_sah, MAX(jumlah) as jumlah')
            ->group_by('tps_id')
            ->get_compiled_select('perhitungan');

        $query = $this->db->select('SUM(paslon1) as jml_paslon1, SUM(paslon2) as jml_paslon2, SUM(tidak_sah) as jml_tidak_sah, SUM(jumlah) as jml_total')
            ->from("($subquery) as hitung_bersih")
            ->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return FALSE;
        }
    }



    // GET DATA
    public function get_kecamatan()
    {
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->order_by('kecamatan', 'ASC')->get('ref_kecamatan');
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Kecamatan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->kode] = $row->kecamatan;
            }
            return $dropdown;
        } else {
            $dropdown['0'] = 'Tidak ada data';
            return $dropdown;
        }
    }

    public function get_kelurahan($kecamatan)
    {
        $this->db->where('deleted_at', NULL);
        $this->db->where('kecamatan_id', $kecamatan);
        $sql = $this->db->order_by('kelurahan', 'ASC')->get('ref_kelurahan');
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
        $sql = $this->db->order_by('tps', 'ASC')->get('ref_tps');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
}

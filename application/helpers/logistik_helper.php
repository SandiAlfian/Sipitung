<?php
if (! function_exists('jumlah_keluar')) {
    function jumlah_keluar($id = null)
    {
        $CI = &get_instance();

        $CI->db->select('sum(jumlah) jumlah_keluar');

        if ($id) {
            $CI->db->where('barang_id', $id);
        }

        $CI->db->where('deleted_at', null);
        // $CI->db->where('verifikasi', 1);
        $query = $CI->db->get('barang_keluar');
        if ($query->num_rows() > 0) {
            return $query->row()->jumlah_keluar;
        } else {
            return 0;
        }
    }
}

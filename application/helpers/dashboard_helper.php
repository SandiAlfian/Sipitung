<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
// Dot Number
if (! function_exists('dotnumber')) {
	function dotnumber($value)
	{
		if ($value < 0) {
			return number_format(abs($value), 0, '', '.') . ' )';
		} else {
			return number_format($value, 0, '', '.') . '  ';
		}
	}
}

// Jumlah Data
if (! function_exists('jumlah_kecamatan')) {
	function jumlah_kecamatan()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('ref_kecamatan');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_kelurahan')) {
	function jumlah_kelurahan()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('ref_kelurahan');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_tps')) {
	function jumlah_tps()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('ref_tps');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_dpt')) {
	function jumlah_dpt()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('dpt');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_dtdc')) {
	function jumlah_dtdc()
	{
		$CI = &get_instance();

		$CI->db->select('count(DISTINCT dpt_id) jumlah');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('dtdc');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_dtdc_laki')) {
	function jumlah_dtdc_laki()
	{
		$CI = &get_instance();

		$CI->db->select('count(DISTINCT dpt_id) jumlah');
		$CI->db->from('dtdc a');
		$CI->db->join('dpt b', 'a.dpt_id = b.id', 'LEFT');

		$CI->db->group_by('b.sex');

		$CI->db->where('b.sex', 'L');
		$CI->db->where('a.deleted_at', null);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_dtdc_wanita')) {
	function jumlah_dtdc_wanita()
	{
		$CI = &get_instance();

		$CI->db->select('count(DISTINCT dpt_id) jumlah');
		$CI->db->from('dtdc a');
		$CI->db->join('dpt b', 'a.dpt_id = b.id', 'LEFT');

		$CI->db->group_by('b.sex');

		$CI->db->where('b.sex', 'P');
		$CI->db->where('a.deleted_at', null);

		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_personil')) {
	function jumlah_personil()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('tim_personil');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_personil_laki')) {
	function jumlah_personil_laki()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');

		$CI->db->group_by('sex');

		$CI->db->where('sex', '1');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('tim_personil');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_personil_wanita')) {
	function jumlah_personil_wanita()
	{
		$CI = &get_instance();

		$CI->db->select('count(id) jumlah');

		$CI->db->group_by('sex');

		$CI->db->where('sex', '2');
		$CI->db->where('deleted_at', null);

		$query = $CI->db->get('tim_personil');
		if ($query->num_rows() > 0) {
			$jumlah = $query->row()->jumlah;
			return $jumlah;
		} else {
			return 0;
		}
	}
}

if (! function_exists('jumlah_dtdc_kecamatan')) {
	function jumlah_dtdc_kecamatan()
	{
		$CI = &get_instance();

		$CI->db->select('count(DISTINCT dpt_id) jumlah, b.kecamatan');
		$CI->db->from('dtdc a');
		$CI->db->join('ref_kecamatan b', 'a.kecamatan_id = b.kode', 'LEFT');

		$CI->db->group_by('a.kecamatan_id');

		$CI->db->where('a.deleted_at', null);

		$query = $CI->db->get();
		$data = array();

		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = array(
					'y' => $row->jumlah,
					'label' => $row->kecamatan,
				);
			}

			return json_encode($data, JSON_NUMERIC_CHECK);
		} else {
			return json_encode($data, JSON_NUMERIC_CHECK);
		}
	}
}

if (! function_exists('jumlah_dtdc_jk')) {
	function jumlah_dtdc_jk()
	{
		$CI = &get_instance();

		$CI->db->select('count(DISTINCT dpt_id) jumlah, b.sex');
		$CI->db->from('dtdc a');
		$CI->db->join('dpt b', 'a.dpt_id = b.id', 'INNER');

		$CI->db->group_by('b.sex');

		$CI->db->where('a.deleted_at', null);

		$query = $CI->db->get();
		$data = array();

		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = array(
					'y' => $row->jumlah,
					'label' => $row->sex == 'L' ? 'Laki - Laki' : 'Perempuan',
				);
			}

			return json_encode($data, JSON_NUMERIC_CHECK);
		} else {
			return json_encode($data, JSON_NUMERIC_CHECK);
		}
	}
}

if (!function_exists('jumlah_dtdc_generasi')) {
	function jumlah_dtdc_generasi()
	{
		$CI = &get_instance();

		$CI->db->select('
			COUNT(DISTINCT CASE WHEN b.usia BETWEEN 60 AND 199 THEN a.dpt_id END) AS BB, 
			COUNT(DISTINCT CASE WHEN b.usia BETWEEN 48 AND 59 THEN a.dpt_id END) AS X, 
			COUNT(DISTINCT CASE WHEN b.usia BETWEEN 30 AND 47 THEN a.dpt_id END) AS Y,
			COUNT(DISTINCT CASE WHEN b.usia BETWEEN 14 AND 29 THEN a.dpt_id END) AS Z
		');
		
		$CI->db->from('dtdc a');
		$CI->db->join('dpt b', 'a.dpt_id = b.id', 'LEFT');
		$CI->db->where('a.deleted_at', null);

		$query = $CI->db->get();
		$data = array();

		if ($query->num_rows() > 0) {
			$row = $query->row();

			$data[] = array('y' => $row->BB, 'label' => 'Baby Boomers');
			$data[] = array('y' => $row->X, 'label' => 'Gen X');
			$data[] = array('y' => $row->Y, 'label' => 'Gen Y/Millenial');
			$data[] = array('y' => $row->Z, 'label' => 'Gen z');

			return json_encode($data, JSON_NUMERIC_CHECK);
		} else {
			return json_encode($data, JSON_NUMERIC_CHECK);
		}
	}
}

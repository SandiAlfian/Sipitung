<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

//untuk menghilangkan tanda , pada number
if (! function_exists('replacecoma')) {
	function replacecoma($number)
	{
		return str_replace(',', '', $number);
	}
}

if (! function_exists('replacecomadot')) {
	function replacecomadot($number)
	{
		return str_replace(',', '.', $number);
	}
}

// untuk menghilangkan tanda . pada number
if (! function_exists('replacedot')) {
	function replacedot($number)
	{
		return str_replace('.', '', $number);
	}
}

// Menambahkan tanda titik pada number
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

// Menambahkan tanda koma pada number
if (! function_exists('comanumber')) {
	function comanumber($value)
	{
		if ($value < 0) {
			return number_format(abs($value), 0, '', ',') . ' )';
		} else {
			return number_format($value, 0, '', ',') . '  ';
		}
	}
}

// untuk memotong paragraf ketika ketemu <!--more-->
if (! function_exists('readmore')) {
	function readmore($article)
	{
		$i = strpos($article, '<!--more-->');
		if ($i !== FALSE) {
			$i += strlen('<!--more-->');
			return substr($article, 0, $i);
		} else {
			return $article;
		}
	}
}

if (!function_exists('tgl_default')) {
	function tgl_default($tgl)
	{
		if ($tgl != null) {
			$ubah = gmdate($tgl, time() + 60 * 60 * 8);
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[0];
			$bulan = $pecah[1];
			$tahun = $pecah[2];
			return $tahun . '-' . $bulan . '-' . $tanggal;
		}
	}
}

if (!function_exists('tgl_indo')) {
	function tgl_indo($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return $tanggal . '-' . $bulan . '-' . $tahun;
		}
	}
}

// untuk tanggal indonesia 01 Januari 2015
if (! function_exists('ddMMMyyyy')) {
	function ddMMMyyyy($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = bulan($pecah[1]);
			$tahun = $pecah[0];
			return strtoupper($tanggal . ' ' . $bulan . ' ' . $tahun);
		}
	}
}

// untuk tanggal indonesia 31-12-2015
if (! function_exists('ddmmyyyy')) {
	function ddmmyyyy($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return $tanggal . '-' . $bulan . '-' . $tahun;
		}
	}
}

// untuk tanggal standart iso 2015-12-31
if (! function_exists('yyyymmdd')) {
	function yyyymmdd($tgl)
	{
		if ($tgl != null) {
			$ubah = gmdate($tgl, time() + 60 * 60 * 8);
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[0];
			$bulan = $pecah[1];
			$tahun = $pecah[2];
			return $tahun . '-' . $bulan . '-' . $tanggal;
		}
	}
}

// untuk tanggal saja
if (! function_exists('dd')) {
	function dd($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return number_format($tanggal);
		}
	}
}

// untuk bulan saja
if (! function_exists('mm')) {
	function mm($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return number_format($bulan);
		}
	}
}

// untuk tahun saja
if (! function_exists('yyyy')) {
	function yyyy($tgl)
	{
		if ($tgl != null) {
			$ubah = date("Y-m-d", strtotime($tgl));
			$pecah = explode("-", $ubah);
			$tanggal = $pecah[2];
			$bulan = $pecah[1];
			$tahun = $pecah[0];
			return $tahun;
		}
	}
}

// untuk bulan bahasa indonesia
if (! function_exists('bulan')) {
	function bulan($bln)
	{
		switch ($bln) {
			case 1:
				return "Januari";
				break;
			case 2:
				return "Februari";
				break;
			case 3:
				return "Maret";
				break;
			case 4:
				return "April";
				break;
			case 5:
				return "Mei";
				break;
			case 6:
				return "Juni";
				break;
			case 7:
				return "Juli";
				break;
			case 8:
				return "Agustus";
				break;
			case 9:
				return "September";
				break;
			case 10:
				return "Oktober";
				break;
			case 11:
				return "November";
				break;
			case 12:
				return "Desember";
				break;
		}
	}
}


// untuk nama hari
if (! function_exists('hari')) {
	function hari($tanggal)
	{
		//$ubah = gmdate($tanggal, time()+60*60*8);
		$ubah = date("Y-m-d", strtotime($tanggal));
		$pecah = explode("-", $ubah);
		$tgl = $pecah[2];
		$bln = $pecah[1];
		$thn = $pecah[0];

		$nama = date("l", mktime(0, 0, 0, $bln, $tgl, $thn));
		$nama_hari = "";
		if ($nama == "Sunday") {
			$nama_hari = "Minggu";
		} else if ($nama == "Monday") {
			$nama_hari = "Senin";
		} else if ($nama == "Tuesday") {
			$nama_hari = "Selasa";
		} else if ($nama == "Wednesday") {
			$nama_hari = "Rabu";
		} else if ($nama == "Thursday") {
			$nama_hari = "Kamis";
		} else if ($nama == "Friday") {
			$nama_hari = "Jumat";
		} else if ($nama == "Saturday") {
			$nama_hari = "Sabtu";
		}
		return $nama_hari;
	}
}


// untuk hitung mundur
if (! function_exists('countdown')) {
	function countdown($wkt)
	{
		$waktu = array(
			365 * 24 * 60 * 60	=> "tahun",
			30 * 24 * 60 * 60		=> "bulan",
			7 * 24 * 60 * 60		=> "minggu",
			24 * 60 * 60		=> "hari",
			60 * 60			=> "jam",
			60				=> "menit",
			1				=> "detik"
		);

		$hitung = strtotime(gmdate("Y-m-d H:i:s", time() + 60 * 60 * 8)) - $wkt;
		$hasil = array();
		if ($hitung < 5) {
			$hasil = 'kurang dari 5 detik yang lalu';
		} else {
			$stop = 0;
			foreach ($waktu as $periode => $satuan) {
				if ($stop >= 6 || ($stop > 0 && $periode < 60)) break;
				$bagi = floor($hitung / $periode);
				if ($bagi > 0) {
					$hasil[] = $bagi . ' ' . $satuan;
					$hitung -= $bagi * $periode;
					$stop++;
				} else if ($stop > 0) $stop++;
			}
			$hasil = implode(' ', $hasil) . ' yang lalu';
		}
		return $hasil;
	}
}

// untuk cek usia
if (! function_exists('age')) {
	function age($tgl)
	{
		if ($tgl != null) {
			$tanggal['lahir'] = $tgl;
			$tanggal['sekarang'] = date('Y-m-d');
			$lahir = $tanggal['lahir'];
			$selisih = time() - strtotime($lahir);
			$tahun = floor($selisih / 31536000);
			$bulan = floor(($selisih % 31536000) / 2592000);
			return $tahun . ' THN, ' . $bulan . ' BLN';
		}
	}
}

if (! function_exists('usia')) {
	function usia($tgl)
	{
		if ($tgl != null) {
			$tanggal['lahir'] = $tgl;
			$tanggal['sekarang'] = date('Y-m-d');
			$lahir = $tanggal['lahir'];
			$selisih = time() - strtotime($lahir);
			$tahun = floor($selisih / 31536000);
			$bulan = floor(($selisih % 31536000) / 2592000);
			return $tahun;
		}
	}
}

// untuk angka terbilang
if (! function_exists('terbilang')) {
	function terbilang($number)
	{
		$before_comma = trim(to_word($number));
		//$after_comma = trim(comma($number));
		//return ucwords($results = $before_comma.' koma '.$after_comma);
		return ucwords($results = $before_comma);
	}

	function to_word($number)
	{
		$words = "";
		$arr_number = array(
			"",
			"satu",
			"dua",
			"tiga",
			"empat",
			"lima",
			"enam",
			"tujuh",
			"delapan",
			"sembilan",
			"sepuluh",
			"sebelas"
		);

		if ($number < 12) {
			$words = " " . $arr_number[$number];
		} else if ($number < 20) {
			$words = to_word($number - 10) . " belas";
		} else if ($number < 100) {
			$words = to_word($number / 10) . " puluh " . to_word($number % 10);
		} else if ($number < 200) {
			$words = "seratus " . to_word($number - 100);
		} else if ($number < 1000) {
			$words = to_word($number / 100) . " ratus " . to_word($number % 100);
		} else if ($number < 2000) {
			$words = "seribu " . to_word($number - 1000);
		} else if ($number < 1000000) {
			$words = to_word($number / 1000) . " ribu " . to_word($number % 1000);
		} else if ($number < 1000000000) {
			$words = to_word($number / 1000000) . " juta " . to_word($number % 1000000);
		} else if ($number < 1000000000000) {
			$words = to_word($number / 1000000000) . " miliyar " . to_word($number % 1000000000);
		} else {
			$words = "undefined";
		}
		return $words;
	}

	function comma($number)
	{
		$after_comma = stristr($number, ',');
		$arr_number = array(
			"nol",
			"satu",
			"dua",
			"tiga",
			"empat",
			"lima",
			"enam",
			"tujuh",
			"delapan",
			"sembilan"
		);

		$results = "";
		$length = strlen($after_comma);
		$i = 1;
		while ($i < $length) {
			$get = substr($after_comma, $i, 1);
			$results .= " " . $arr_number[$get];
			$i++;
		}
		return $results;
	}
}


// untuk list bulan dalam bahasa indonesia
if (! function_exists('list_bulan')) {
	function list_bulan($kosong = 0)
	{
		$CI = &get_instance();
		$CI->lang->load('calendar');

		if ($kosong) $result[0] = 'Semua bulan';
		$result['01'] = $CI->lang->line('cal_january');
		$result['02'] = $CI->lang->line('cal_february');
		$result['03'] = $CI->lang->line('cal_march');
		$result['04'] = $CI->lang->line('cal_april');
		$result['05'] = $CI->lang->line('cal_may');
		$result['06'] = $CI->lang->line('cal_june');
		$result['07'] = $CI->lang->line('cal_july');
		$result['08'] = $CI->lang->line('cal_august');
		$result['09'] = $CI->lang->line('cal_september');
		$result['10'] = $CI->lang->line('cal_october');
		$result['11'] = $CI->lang->line('cal_november');
		$result['12'] = $CI->lang->line('cal_december');

		return $result;
	}
}

// untuk list tahun
if (! function_exists('list_tahun')) {
	function list_tahun($kosong = 0, $dari = -10, $sampai = 0)
	{
		$CI = &get_instance();
		$CI->lang->load('calendar');

		if ($kosong) $result[0] = 'Semua Tahun';

		$y = date("Y");
		for ($i = $dari; $i <= $sampai; $i++) {
			$result[$y + $i] = $y + $i;
		}

		return $result;
	}
}

// untuk list tahun
if (! function_exists('bln_romawi')) {
	function bln_romawi($bln)
	{
		switch ($bln) {
			case 1:
				return "I";
				break;
			case 2:
				return "II";
				break;
			case 3:
				return "III";
				break;
			case 4:
				return "IV";
				break;
			case 5:
				return "V";
				break;
			case 6:
				return "VI";
				break;
			case 7:
				return "VII";
				break;
			case 8:
				return "VIII";
				break;
			case 9:
				return "IX";
				break;
			case 10:
				return "X";
				break;
			case 11:
				return "XI";
				break;
			case 12:
				return "XII";
				break;
		}
	}
}

// untuk currency rupiah
if (! function_exists('rupiah')) {
	function rupiah($value)
	{
		if ($value < 0) {
			return '( Rp ' . number_format(abs($value), 0, '', '.') . ' )';
		} else {
			return 'Rp ' . number_format($value, 0, '', '.') . '  ';
		}
	}
}

// HELPER MANIS
if (!function_exists('nama_barang')) {
	function nama_barang($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('barang')->row('nama_barang');
	}
}

if (!function_exists('kategori_barang')) {
	function kategori_barang($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('barang_kategori')->row('kategori');
	}
}

if (!function_exists('satuan_barang')) {
	function satuan_barang($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('barang_kemasan')->row('satuan');
	}
}

if (!function_exists('kategori_agenda')) {
	function kategori_agenda($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('agenda_kategori')->row('kategori');
	}
}

if (!function_exists('kategori_isu')) {
	function kategori_isu($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('isu_kategori')->row('kategori');
	}
}

if (!function_exists('group_tim')) {
	function group_tim($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('tim_group')->row('group');
	}
}

if (!function_exists('kategori_personil_id')) {
	function kategori_personil_id($id = null, $kategori = null)
	{
		$CI = &get_instance();
		$CI->db->where('personil_id', $id);
		$CI->db->where('kategori_id', $kategori);
		$CI->db->where('deleted_at', null);
		$sql = $CI->db->get('tim_personil_group');
		if ($sql->num_rows() > 0) {
			return $sql->row();
		} else {
			return FALSE;
		}
	}
}

if (!function_exists('capaian_tim')) {
	function capaian_tim($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('kategori_id', $id);
		$CI->db->where('deleted_at', null);
		$sql = $CI->db->get('tim_personil_group');
		if ($sql->num_rows() > 0) {
			return $sql->num_rows();
		} else {
			return 0;
		}
	}
}

if (!function_exists('status_agenda')) {
	function status_agenda($status)
	{
		switch ($status) {
			case 1:
				return '<span class="label label-success">OK</span>';
				break;
			case 2:
				return '<span class="label label-info">DONE</span>';
				break;
			case 3:
				return '<span class="label label-warning">DRAFT</span>';
				break;
			case 4:
				return '<span class="label label-danger">CANCEL</span>';
				break;
		}
	}
}

if (!function_exists('import_kelurahan')) {
	function import_kelurahan($str = null)
	{
		$CI = &get_instance();
		$CI->db->like('kelurahan', $str);
		$CI->db->where('deleted_at', null);
		$sql = $CI->db->get('ref_kelurahan');
		if ($sql->num_rows() > 0) {
			return $sql->row();
		} else {
			return FALSE;
		}
	}
}

if (!function_exists('nama_dpt')) {
	function nama_dpt($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('dpt')->row();
	}
}

if (!function_exists('nama_dpt_usia')) {
	function nama_dpt_usia($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		$dpt = $CI->db->get('dpt')->row();
		return $dpt->nama . ' ( Usia : ' . $dpt->usia . ' )';
	}
}

if (!function_exists('personil')) {
	function personil($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('tim_personil')->row();
	}
}

if (!function_exists('personil_nik')) {
	function personil_nik($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		$personil = $CI->db->get('tim_personil')->row();

		return $personil->nama . ' ( ' . $personil->nik . ' )';
	}
}

if (!function_exists('kecamatan')) {
	function kecamatan($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('kode', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('ref_kecamatan')->row('kecamatan');
	}
}

if (!function_exists('kelurahan')) {
	function kelurahan($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('kode', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('ref_kelurahan')->row('kelurahan');
	}
}

if (!function_exists('user')) {
	function user($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('id', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('users')->row();
	}
}

if (!function_exists('paslon')) {
	function paslon($id = null)
	{
		$CI = &get_instance();
		$CI->db->where('nomor', $id);
		$CI->db->where('deleted_at', null);
		return $CI->db->get('calon')->row();
	}
}


// TIM PERSONIL GROUP
if (!function_exists('tim_personil_group')) {
	function tim_personil_group($id = null)
	{

		$CI = &get_instance();

		$CI->db->select('a.*, b.group');
		$CI->db->from('tim_personil_group a');
		$CI->db->join('tim_group b', 'a.group_id = b.id', 'LEFT');
		$CI->db->where('a.personil_id', $id);
		$CI->db->where('b.deleted_at', NULL);
		$query = $CI->db->get();
		if ($query->num_rows() > 0) {
			$record = $query->result();
		} else {
			$record = FALSE;
		}

		$tim_personil_group = '';
		$record_tim_personil_group = $record;

		if ($record_tim_personil_group !== FALSE) {
			foreach ($record_tim_personil_group as $value) {
				$tim_personil_group .= '- ' . $value->group . '<br>';
			}
		} else {
			$tim_personil_group = '-';
		}

		return $tim_personil_group;
	}

	// HELPER DTDC
	if (! function_exists('jumlah_dtdc_kecamatan')) {
		function jumlah_dtdc_kecamatan($kecamatan_id = null)
		{
			$CI = &get_instance();


			$CI->db->where('kecamatan_id', $kecamatan_id);
			$CI->db->select('count(DISTINCT dpt_id) jumlah');
			$CI->db->where('deleted_at', null);
			$CI->db->group_by('kecamatan_id');

			$query = $CI->db->get('dtdc');
			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return 0;
			}
		}
	}

	if (! function_exists('jumlah_dtdc_kelurahan')) {
		function jumlah_dtdc_kelurahan($kecamatan_id = null, $kelurahan_id = null)
		{
			$CI = &get_instance();


			$CI->db->where('kelurahan_id', $kelurahan_id);
			$CI->db->where('kecamatan_id', $kecamatan_id);
			$CI->db->select('count(DISTINCT dpt_id) jumlah');
			$CI->db->where('deleted_at', null);
			$CI->db->group_by('kelurahan_id');

			$query = $CI->db->get('dtdc');
			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return $query->row('jumlah');
			}
		}
	}

	if (! function_exists('jumlah_dtdc_tps')) {
		function jumlah_dtdc_tps($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();


			$CI->db->where('kecamatan_id', $kecamatan_id);
			$CI->db->where('kelurahan_id', $kelurahan_id);
			$CI->db->where('tps', $tps);
			$CI->db->select('count(DISTINCT dpt_id) jumlah');
			$CI->db->where('deleted_at', null);
			$CI->db->group_by('tps');

			$query = $CI->db->get('dtdc');
			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return 0;
			}
		}
	}

	if (! function_exists('jumlah_pemilih')) {
		function jumlah_pemilih($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();


			$CI->db->select('count(id) jumlah');
			$CI->db->from('dpt_bersih');

			if ($tps) {
				$CI->db->where('nomor_tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$CI->db->where('deleted_at', null);

			$query = $CI->db->get();
			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return 0;
			}
		}
	}

	if (! function_exists('hasil_paslon1')) {
		function hasil_paslon1($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$subquery = $CI->db->select('tps_id, MAX(paslon1) as paslon1')
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			$query = $CI->db->select('SUM(paslon1) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return FALSE;
			}
		}
	}

	if (! function_exists('hasil_paslon2')) {
		function hasil_paslon2($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$subquery = $CI->db->select('tps_id, MAX(paslon2) as paslon2')
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			$query = $CI->db->select('SUM(paslon2) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return FALSE;
			}
		}
	}

	if (! function_exists('hasil_paslon1_qc')) {
		function hasil_paslon1_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$subquery = $CI->db->select('tps_id, MAX(paslon1) as paslon1')
				->group_by('tps_id')
				->get_compiled_select('perhitungan_qc');

			$query = $CI->db->select('SUM(paslon1) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return FALSE;
			}
		}
	}

	if (! function_exists('hasil_paslon2_qc')) {
		function hasil_paslon2_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$subquery = $CI->db->select('tps_id, MAX(paslon2) as paslon2')
				->group_by('tps_id')
				->get_compiled_select('perhitungan_qc');

			$query = $CI->db->select('SUM(paslon2) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			if ($query->num_rows() > 0) {
				return $query->row('jumlah');
			} else {
				return FALSE;
			}
		}
	}

	if (!function_exists('status_kirim_perhitungan_tps')) {
		function status_kirim_perhitungan_tps($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Query jumlah TPS yang sudah kirim
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			$subquery = $CI->db->select('tps_id, MAX(id) as id')
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			$query = $CI->db->select('count(id) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			$CI->db->where('deleted_at', NULL);

			$sudah_kirim = $query->row('jumlah');

			// Query total TPS
			$CI->db->select('count(id) as jumlah_tps');
			$CI->db->where('deleted_at', NULL);
			$jumlah_tps = $CI->db->get('ref_tps')->row()->jumlah_tps;

			// Buat objek hasil
			$result = new stdClass();
			$result->sudah_kirim = $sudah_kirim;
			$result->belum_kirim = $jumlah_tps - $sudah_kirim;

			return $result;
		}
	}

	if (!function_exists('status_kirim_perhitungan_tps_qc')) {
		function status_kirim_perhitungan_tps_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Menambahkan filter berdasarkan parameter
			if ($tps) {
				$CI->db->where('a.tps', $tps);
				$CI->db->where('a.kelurahan_id', $kelurahan_id);
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('a.kelurahan_id', $kelurahan_id);
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			$CI->db->where('b.deleted_at', NULL);
			$CI->db->where('b.qc', '1');
			// Query jumlah TPS yang sudah kirim
			$subquery = $CI->db->select('a.tps_id, MAX(a.id) as id')
				->from('perhitungan a')
				->join('ref_tps b', 'a.tps_id = b.id', 'inner')
				->group_by('a.tps_id')
				->get_compiled_select();

			$query = $CI->db->select('count(id) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			$sudah_kirim = $query->row('jumlah');


			// Query total TPS
			$CI->db->select('count(id) as jumlah_tps');
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			$CI->db->where('deleted_at', NULL);
			$CI->db->where('qc', '1');
			$jumlah_tps = $CI->db->get('ref_tps')->row()->jumlah_tps;

			$belum_kirim = $jumlah_tps - $sudah_kirim;

			// Buat objek hasil
			$result = new stdClass();
			$result->jumlah_tps_qc = $jumlah_tps;
			$result->sudah_kirim   = ($jumlah_tps > 0) ? round(($sudah_kirim / $jumlah_tps) * 100, 2) : 0;
			$result->belum_kirim   = ($jumlah_tps > 0) ? round(($belum_kirim / $jumlah_tps) * 100, 2) : 0;

			return $result;
		}
	}

	if (!function_exists('jumlah_tps_perhitungan')) {
		function jumlah_tps_perhitungan($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();


			// Query jumlah TPS yang sudah kirim
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			$subquery = $CI->db->select('tps_id, MAX(id) as id')
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			$query = $CI->db->select('count(id) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			$CI->db->where('deleted_at', NULL);

			$sudah_kirim = $query->row('jumlah');

			// Query total TPS
			$CI->db->select('count(id) as jumlah_tps');
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$CI->db->where('deleted_at', NULL);
			$jumlah_tps = $CI->db->get('ref_tps')->row()->jumlah_tps;

			$belum_kirim = $jumlah_tps - $sudah_kirim;

			// Buat objek hasil
			$result = new stdClass();
			$result->jumlah_tps = $jumlah_tps;
			$result->sudah_kirim   = $sudah_kirim;
			$result->belum_kirim   = $belum_kirim;

			return $result;
		}
	}

	if (!function_exists('jumlah_tps_perhitungan_qc')) {
		function jumlah_tps_perhitungan_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Menambahkan filter berdasarkan parameter
			if ($tps) {
				$CI->db->where('a.tps', $tps);
				$CI->db->where('a.kelurahan_id', $kelurahan_id);
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('a.kelurahan_id', $kelurahan_id);
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			$CI->db->where('b.deleted_at', NULL);
			$CI->db->where('b.qc', '1');
			// Query jumlah TPS yang sudah kirim
			$subquery = $CI->db->select('a.tps_id, MAX(a.id) as id')
				->from('perhitungan a')
				->join('ref_tps b', 'a.tps_id = b.id', 'inner')
				->group_by('a.tps_id')
				->get_compiled_select();

			$query = $CI->db->select('count(id) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			$sudah_kirim = $query->row('jumlah');

			// Query total TPS
			$CI->db->select('count(id) as jumlah_tps');
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			$CI->db->where('deleted_at', NULL);
			$CI->db->where('qc', '1');
			$jumlah_tps = $CI->db->get('ref_tps')->row()->jumlah_tps;

			$belum_kirim = $jumlah_tps - $sudah_kirim;

			// Buat objek hasil
			$result = new stdClass();
			$result->jumlah_tps = $jumlah_tps;
			$result->sudah_kirim   = $sudah_kirim;
			$result->belum_kirim   = $belum_kirim;

			return $result;
		}
	}

	if (!function_exists('persentase_kirim_perhitungan')) {
		function persentase_kirim_perhitungan()
		{
			$CI = &get_instance();

			// Query jumlah TPS yang sudah kirim
			$subquery = $CI->db->select('tps_id, MAX(id) as id')
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			$query = $CI->db->select('count(id) as jumlah')
				->from("($subquery) as hitung_bersih")
				->get();

			$CI->db->where('deleted_at', NULL);
			$sudah_kirim = $query->row('jumlah');

			// Query total TPS
			$CI->db->select('count(id) as jumlah_tps');
			$CI->db->where('deleted_at', NULL);
			$jumlah_tps = $CI->db->get('ref_tps')->row()->jumlah_tps;

			// Menghitung TPS yang belum kirim
			$belum_kirim = $jumlah_tps - $sudah_kirim;

			// Menghitung persentase
			$persentase_sudah_kirim = ($jumlah_tps > 0) ? round(($sudah_kirim / $jumlah_tps) * 100, 2) : 0;
			$persentase_belum_kirim = ($jumlah_tps > 0) ? round(($belum_kirim / $jumlah_tps) * 100, 2) : 0;

			// Buat objek hasil
			$result = new stdClass();
			$result->persentase_sudah_kirim = $persentase_sudah_kirim;
			$result->persentase_belum_kirim = $persentase_belum_kirim;

			return $result;
		}
	}

	if (!function_exists('persentase_suara_paslon1')) {
		function persentase_suara_paslon1($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Menentukan kondisi dasar
			$kondisi = ['deleted_at' => NULL];
			if ($tps) {
				$kondisi += [
					'tps' => $tps,
					'kelurahan_id' => $kelurahan_id,
					'kecamatan_id' => $kecamatan_id
				];
			} elseif ($kelurahan_id) {
				$kondisi += [
					'kelurahan_id' => $kelurahan_id,
					'kecamatan_id' => $kecamatan_id
				];
			} elseif ($kecamatan_id) {
				$kondisi['kecamatan_id'] = $kecamatan_id;
			}

			// Subquery untuk memastikan hanya satu data per tps_id
			$subquery = $CI->db->select('tps_id, MAX(paslon1) as paslon1, MAX(paslon2) as paslon2')
				->where($kondisi)
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			// Query total suara paslon1
			$paslon1 = $CI->db->select('SUM(paslon1) as total_paslon1')
				->from("($subquery) as hitung_bersih")
				->get()
				->row()
				->total_paslon1;

			// Query total suara sah (paslon1 + paslon2)
			$total_suara = $CI->db->select('SUM(paslon1) as jumlah_suara1, SUM(paslon2) as jumlah_suara2')
				->from("($subquery) as hitung_bersih")
				->get()
				->row();

			$jumlah_suara_sah = $total_suara->jumlah_suara1 + $total_suara->jumlah_suara2;

			// Menghitung persentase
			return ($paslon1 > 0 && $jumlah_suara_sah > 0)
				? round(($paslon1 / $jumlah_suara_sah) * 100, 2)
				: 0;
		}
	}



	if (!function_exists('persentase_suara_paslon2')) {
		function persentase_suara_paslon2($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Menentukan kondisi dasar
			$kondisi = ['deleted_at' => NULL];
			if ($tps) {
				$kondisi += [
					'tps' => $tps,
					'kelurahan_id' => $kelurahan_id,
					'kecamatan_id' => $kecamatan_id
				];
			} elseif ($kelurahan_id) {
				$kondisi += [
					'kelurahan_id' => $kelurahan_id,
					'kecamatan_id' => $kecamatan_id
				];
			} elseif ($kecamatan_id) {
				$kondisi['kecamatan_id'] = $kecamatan_id;
			}

			// Subquery untuk memastikan hanya satu data per tps_id
			$subquery = $CI->db->select('tps_id, MAX(paslon1) as paslon1, MAX(paslon2) as paslon2')
				->where($kondisi)
				->group_by('tps_id')
				->get_compiled_select('perhitungan');

			// Query total suara paslon2
			$paslon2 = $CI->db->select('SUM(paslon2) as total_paslon2')
				->from("($subquery) as hitung_bersih")
				->get()
				->row()
				->total_paslon2;

			// Query total suara sah (paslon1 + paslon2)
			$total_suara = $CI->db->select('SUM(paslon1) as jumlah_suara1, SUM(paslon2) as jumlah_suara2')
				->from("($subquery) as hitung_bersih")
				->get()
				->row();

			$jumlah_suara_sah = $total_suara->jumlah_suara1 + $total_suara->jumlah_suara2;

			// Menghitung persentase
			return ($paslon2 > 0 && $jumlah_suara_sah > 0)
				? round(($paslon2 / $jumlah_suara_sah) * 100, 2)
				: 0;
		}
	}


	if (!function_exists('persentase_suara_paslon1_qc')) {
		function persentase_suara_paslon1_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Menentukan kondisi dasar
			$kondisi = ['a.deleted_at' => NULL];
			$kondisi = ['b.qc' => 1];
			if ($tps) {
				$kondisi += [
					'b.tps' => $tps,
					'b.kelurahan_id' => $kelurahan_id,
					'b.kecamatan_id' => $kecamatan_id
				];
			} elseif ($kelurahan_id) {
				$kondisi += [
					'b.kelurahan_id' => $kelurahan_id,
					'b.kecamatan_id' => $kecamatan_id
				];
			} elseif ($kecamatan_id) {
				$kondisi['b.kecamatan_id'] = $kecamatan_id;
			}

			// Subquery dengan join tabel `tps`
			$subquery = $CI->db->select('a.tps_id, MAX(a.paslon1) as paslon1, MAX(a.paslon2) as paslon2')
				->from('perhitungan a')
				->join('ref_tps b', 'a.tps_id = b.id', 'inner')
				->where($kondisi)
				->group_by('a.tps_id')
				->get_compiled_select();

			// Query total suara paslon1
			$paslon1 = $CI->db->select('SUM(paslon1) as total_paslon1')
				->from("($subquery) as hitung_bersih")
				->get()
				->row()
				->total_paslon1;

			// Query total suara sah (paslon1 + paslon2)
			$total_suara = $CI->db->select('SUM(paslon1) as jumlah_suara1, SUM(paslon2) as jumlah_suara2')
				->from("($subquery) as hitung_bersih")
				->get()
				->row();

			$jumlah_suara_sah = $total_suara->jumlah_suara1 + $total_suara->jumlah_suara2;

			// Menghitung persentase
			return ($paslon1 > 0 && $jumlah_suara_sah > 0)
				? round(($paslon1 / $jumlah_suara_sah) * 100, 2)
				: 0;
		}
	}



	if (!function_exists('persentase_suara_paslon2_qc')) {
		function persentase_suara_paslon2_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			// Menentukan kondisi dasar
			$kondisi = ['a.deleted_at' => NULL];
			$kondisi = ['b.qc' => 1];
			if ($tps) {
				$kondisi += [
					'b.tps' => $tps,
					'b.kelurahan_id' => $kelurahan_id,
					'b.kecamatan_id' => $kecamatan_id
				];
			} elseif ($kelurahan_id) {
				$kondisi += [
					'b.kelurahan_id' => $kelurahan_id,
					'b.kecamatan_id' => $kecamatan_id
				];
			} elseif ($kecamatan_id) {
				$kondisi['b.kecamatan_id'] = $kecamatan_id;
			}

			// Subquery dengan join tabel `tps`
			$subquery = $CI->db->select('a.tps_id, MAX(a.paslon1) as paslon1, MAX(a.paslon2) as paslon2')
				->from('perhitungan a')
				->join('ref_tps b', 'a.tps_id = b.id', 'inner')
				->where($kondisi)
				->group_by('a.tps_id')
				->get_compiled_select();

			// Query total suara paslon2
			$paslon2 = $CI->db->select('SUM(paslon2) as total_paslon2')
				->from("($subquery) as hitung_bersih")
				->get()
				->row()
				->total_paslon2;

			// Query total suara sah (paslon1 + paslon2)
			$total_suara = $CI->db->select('SUM(paslon1) as jumlah_suara1, SUM(paslon2) as jumlah_suara2')
				->from("($subquery) as hitung_bersih")
				->get()
				->row();

			$jumlah_suara_sah = $total_suara->jumlah_suara1 + $total_suara->jumlah_suara2;

			// Menghitung persentase
			return ($paslon2 > 0 && $jumlah_suara_sah > 0)
				? round(($paslon2 / $jumlah_suara_sah) * 100, 2)
				: 0;
		}
	}

	if (!function_exists('cek_pengiriman_suara_rc')) {
		function cek_pengiriman_suara_rc($kecamatan_id, $kelurahan_id, $tps)
		{
			$CI = &get_instance();

			$CI->db->where('deleted_at', NULL);
			$CI->db->where('kecamatan_id', $kecamatan_id);
			$CI->db->where('kelurahan_id', $kelurahan_id);
			$CI->db->where('tps', $tps);
			$sql = $CI->db->get('perhitungan');
			if ($sql->num_rows() > 0) {
				return TRUE;
			} else {
				return FALSE;
			}
		}
	}

	if (!function_exists('cek_pengiriman_suara_qc')) {
		function cek_pengiriman_suara_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();

			if ($tps) {
				$CI->db->where('a.tps', $tps);
				$CI->db->where('a.kelurahan_id', $kelurahan_id);
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('a.kelurahan_id', $kelurahan_id);
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('a.kecamatan_id', $kecamatan_id);
			}

			$CI->db->select('a.id')
				->from('perhitungan a')
				->join('ref_tps b', 'a.tps_id = b.id', 'inner')
				->where('a.deleted_at', NULL)
				->where('b.deleted_at', NULL)
				->where('b.qc', '1');

			$query = $CI->db->get();
			if ($query->num_rows() > 0) {
				return TRUE;
			} else {
				return FALSE;
			}
		}
	}

	if (!function_exists('hasil_suara_rc')) {
		function hasil_suara_rc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();


			// Query jumlah TPS yang sudah kirim
			$CI->db->select('paslon1 as suara_paslon1, paslon2 as suara_paslon2, tidak_sah as suara_tidak_sah, jumlah');
			$CI->db->where('deleted_at', NULL);
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			$query = $CI->db->get('perhitungan');
			if ($query->num_rows() > 0) {
				$value = $query->row();
			} else {
				$value = FALSE;
			}

			// Buat objek hasil
			$result = new stdClass();
			$result->suara_paslon1 		= $value ? $value->suara_paslon1 : '-';
			$result->suara_paslon2 		= $value ? $value->suara_paslon2 : '-';
			$result->suara_sah 	   		= $value ? $value->suara_paslon1 + $value->suara_paslon2 : '-';
			$result->suara_tidak_sah 	= $value ? $value->suara_tidak_sah : '-';
			$result->total_suara 		= $value ? $value->jumlah : '-';

			return $result;
		}
	}
	if (!function_exists('hasil_suara_qc')) {
		function hasil_suara_qc($kecamatan_id = null, $kelurahan_id = null, $tps = null)
		{
			$CI = &get_instance();


			// Query jumlah TPS yang sudah kirim
			$CI->db->select('paslon1 as suara_paslon1, paslon2 as suara_paslon2, tidak_sah as suara_tidak_sah, jumlah');
			$CI->db->where('deleted_at', NULL);
			if ($tps) {
				$CI->db->where('tps', $tps);
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kelurahan_id) {
				$CI->db->where('kelurahan_id', $kelurahan_id);
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}

			if ($kecamatan_id) {
				$CI->db->where('kecamatan_id', $kecamatan_id);
			}
			$query = $CI->db->get('perhitungan_qc');
			if ($query->num_rows() > 0) {
				$value = $query->row();
			} else {
				$value = FALSE;
			}

			// Buat objek hasil
			$result = new stdClass();
			$result->suara_paslon1 		= $value ? $value->suara_paslon1 : '-';
			$result->suara_paslon2 		= $value ? $value->suara_paslon2 : '-';
			$result->suara_sah 	   		= $value ? $value->suara_paslon1 + $value->suara_paslon2 : '-';
			$result->suara_tidak_sah 	= $value ? $value->suara_tidak_sah : '-';
			$result->total_suara 		= $value ? $value->jumlah : '-';

			return $result;
		}
	}
}

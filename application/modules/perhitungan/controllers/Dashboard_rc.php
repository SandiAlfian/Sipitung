<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_rc extends CI_Controller
{

    /**
     * code by rifqie rusyadi
     * email rifqie.rusyadi@gmail.com
     */
    public $folder = 'perhitungan/dashboard_rc/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('dashboard_rc_m', 'data');
        $this->load->helper('my_helper');
        signin();
    }

    public function index()
    {
        $data['head']           = 'Dashboard Real Count';
        $data['content']        = $this->folder . 'default';
        $data['style']          = $this->folder . 'style';
        $data['js']             = $this->folder . 'js';
        $data['kecamatan']         = $this->data->get_kecamatan();

        $this->load->view('template/default', $data);
    }

    public function hasil_suara()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps       = $this->input->post('tps');

        $data = array(
            'paslon1'     => dotnumber(hasil_paslon1($kecamatan, $kelurahan, $tps)),
            'paslon2'     => dotnumber(hasil_paslon2($kecamatan, $kelurahan, $tps)),
        );

        echo json_encode($data);
    }

    public function persentase_suara()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');

        $data = array(
            'paslon1'     => persentase_suara_paslon1($kecamatan, $kelurahan, $tps),
            'paslon2'     => persentase_suara_paslon2($kecamatan, $kelurahan, $tps),
        );

        echo json_encode($data);
    }

    public function perhitungan_suara()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');

        $hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

        $data = array(
            'paslon1'     => $hasil ? dotnumber($hasil->jml_paslon1) : '0',
            'paslon2'     => $hasil ? dotnumber($hasil->jml_paslon2) : '0',
            'suara_sah'   => $hasil ? dotnumber($hasil->jml_paslon1 + $hasil->jml_paslon2) : '0',
            'tidak_sah'   => $hasil ? dotnumber($hasil->jml_tidak_sah) : '0',
            'jumlah'      => $hasil ? dotnumber($hasil->jml_total) : '0',
        );

        echo json_encode($data);
    }

    public function grafik_perhitungan()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');

        $hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

        $data_points = array(
            array(
                'label' => strtoupper(paslon('01')->nama),
                'y'     => $hasil ? $hasil->jml_paslon1 : '0',
                'color' => paslon('01')->warna
            ),
            array(
                'label' => strtoupper(paslon('02')->nama),
                'y'     => $hasil ? $hasil->jml_paslon2 : '0',
                'color' => paslon('02')->warna
            ),
        );

        echo json_encode($data_points, JSON_NUMERIC_CHECK);
    }

    public function grafik_perhitungan_pie()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');

        $hasil = $this->data->hasil_perhitungan($kecamatan, $kelurahan, $tps);

        $data_points = array(
            array(
                'label' => strtoupper(paslon('01')->nama),
                'y'     => $hasil ? $hasil->jml_paslon1 : '0',
                'color' => paslon('01')->warna
            ),
            array(
                'label' => strtoupper(paslon('02')->nama),
                'y'     => $hasil ? $hasil->jml_paslon2 : '0',
                'color' => paslon('02')->warna,
                'exploded' => TRUE,
            ),
        );

        echo json_encode($data_points, JSON_NUMERIC_CHECK);
    }

    public function jumlah_tps()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');


        $data = array(
            'jml_tps'            => dotnumber(jumlah_tps_perhitungan($kecamatan, $kelurahan, $tps)->jumlah_tps),
            'jml_tps_sudah'      => dotnumber(jumlah_tps_perhitungan($kecamatan, $kelurahan, $tps)->sudah_kirim),
            'jml_tps_belum'      => dotnumber(jumlah_tps_perhitungan($kecamatan, $kelurahan, $tps)->belum_kirim),
        );

        echo json_encode($data);
    }

    public function kelurahan()
    {
        $kecamatan = $this->input->post('kecamatan');

        $kelurahan = $this->data->get_kelurahan($kecamatan);


        echo json_encode($kelurahan);
    }

    public function tps()
    {
        $kelurahan = $this->input->post('kelurahan');

        $tps = $this->data->get_tps($kelurahan);


        echo json_encode($tps);
    }
}

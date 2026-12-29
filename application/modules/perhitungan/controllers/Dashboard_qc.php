<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_qc extends CI_Controller
{

    /**
     * code by rifqie rusyadi
     * email rifqie.rusyadi@gmail.com
     */
    public $folder = 'perhitungan/dashboard_qc/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('dashboard_qc_m', 'data');
        $this->load->helper('my_helper');
        signin();
    }

    public function index()
    {
        $data['head']           = 'Dashboard Quick Count';
        $data['content']        = $this->folder . 'default';
        $data['style']          = $this->folder . 'style';
        $data['js']             = $this->folder . 'js';
        $data['kecamatan']         = $this->data->get_kecamatan();

        $this->load->view('template/default', $data);
    }


    public function perhitungan_suara()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');


        $data = array(
            'paslon1'            => persentase_suara_paslon1_qc($kecamatan, $kelurahan, $tps),
            'paslon2'            => persentase_suara_paslon2_qc($kecamatan, $kelurahan, $tps),
            'jml_tps_qc'         => status_kirim_perhitungan_tps_qc($kecamatan, $kelurahan, $tps)->jumlah_tps_qc,
            'jml_tps_sudah'      => status_kirim_perhitungan_tps_qc($kecamatan, $kelurahan, $tps)->sudah_kirim,
            'jml_tps_belum'      => status_kirim_perhitungan_tps_qc($kecamatan, $kelurahan, $tps)->belum_kirim,
        );

        echo json_encode($data);
    }

    public function grafik_perhitungan()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');


        $data_points = array(
            array(
                'label' => strtoupper(paslon('01')->nama),
                'y'     => persentase_suara_paslon1_qc($kecamatan, $kelurahan, $tps),
                'color' => paslon('01')->warna
            ),
            array(
                'label' => strtoupper(paslon('02')->nama),
                'y'     => persentase_suara_paslon2_qc($kecamatan, $kelurahan, $tps),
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


        $data_points = array(
            array(
                'label' => strtoupper(paslon('01')->nama),
                'y'     => persentase_suara_paslon1_qc($kecamatan, $kelurahan, $tps),
                'color' => paslon('01')->warna
            ),
            array(
                'label' => strtoupper(paslon('02')->nama),
                'y'     => persentase_suara_paslon2_qc($kecamatan, $kelurahan, $tps),
                'color' => paslon('02')->warna,
                'exploded' => TRUE
            ),
        );

        echo json_encode($data_points, JSON_NUMERIC_CHECK);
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

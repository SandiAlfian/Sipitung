<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_pengiriman_qc extends CI_Controller
{

    /**
     * code by rifqie rusyadi
     * email rifqie.rusyadi@gmail.com
     */

    public $folder = 'perhitungan/rekap_pengiriman_qc/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekap_pengiriman_qc_m', 'data');
        $this->load->helper('my_helper');
        $this->load->library('pdfgenerator');

        signin();
    }

    //halaman index
    public function index()
    {
        $data['head']         = 'Rekap Pengiriman Perolehan Suara';
        $data['content']      = $this->folder . 'default';
        $data['style']        = $this->folder . 'style';
        $data['js']           = $this->folder . 'js';
        $data['kecamatan']    = $this->data->get_kecamatan();


        $this->load->view('template/default', $data);
    }

    public function ajax_list()
    {
        ini_set('memory_limit', '-1');
        $record    = $this->data->get_datatables();
        $data     = array();
        $no     = $_POST['start'];

        foreach ($record as $row) {
            $no++;
            $col = array();
            $col[] = $no;
            $col[] = $row->kecamatan;
            $col[] = $row->kelurahan;
            $col[] = $row->tps;
            $col[] = cek_pengiriman_suara_qc($row->kecamatan_id, $row->kelurahan_id, $row->tps) == TRUE ? '<label class="btn btn-flat btn-success"><i class="fa fa-check"></i></label>' : '<label class="btn btn-flat btn-danger"><i class="fa fa-close"></i></label>';
            $data[] = $col;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->data->count_all(),
            "recordsFiltered" => $this->data->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);
    }


    public function ajax_csfr()
    {
        echo json_encode(array("token" => $this->security->get_csrf_token_name(), "key" => $this->security->get_csrf_hash()));
    }

    public function kelurahan()
    {
        $kecamatan = $this->input->post('kecamatan');

        $kelurahan = $this->data->get_kelurahan($kecamatan);


        echo json_encode($kelurahan);
    }

    public function jumlah_tps()
    {
        $kecamatan = $this->input->post('kecamatan');
        $kelurahan = $this->input->post('kelurahan');
        $tps        = $this->input->post('tps');


        $data = array(
            'jml_tps'            => dotnumber(jumlah_tps_perhitungan_qc($kecamatan, $kelurahan, $tps)->jumlah_tps),
            'jml_tps_sudah'      => dotnumber(jumlah_tps_perhitungan_qc($kecamatan, $kelurahan, $tps)->sudah_kirim),
            'jml_tps_belum'      => dotnumber(jumlah_tps_perhitungan_qc($kecamatan, $kelurahan, $tps)->belum_kirim),
        );

        echo json_encode($data);
    }

}

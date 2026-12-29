<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_tps extends CI_Controller
{

    /**
     * code by rifqie rusyadi
     * email rifqie.rusyadi@gmail.com
     */

    public $folder = 'dtdc/rekap_tps/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekap_tps_m', 'data');
        $this->load->helper('my_helper');
        $this->load->library('pdfgenerator');

        signin();
    }

    //halaman index
    public function index()
    {
        $data['head']         = 'Rekap Pendukung Per TPS';
        $data['content']     = $this->folder . 'default';
        $data['style']         = $this->folder . 'style';
        $data['js']         = $this->folder . 'js';
        $data['kecamatan']     = $this->data->get_kecamatan();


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
            $col[] = jumlah_dtdc_tps($row->kecamatan_id, $row->kelurahan_id, $row->tps) != null ? jumlah_dtdc_tps($row->kecamatan_id, $row->kelurahan_id, $row->tps) : '-';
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

    public function export()
    {
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
        
        $filename = 'REKAP DATA DTDC/PENDUKUNG PER TPS - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($kelurahan) {
            $filename = 'REKAP DATA DTDC/PENDUKUNG PER TPS - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }else if ($kecamatan) {
            $filename = 'REKAP DATA DTDC/PENDUKUNG PER TPS - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }


        $data['filename']     = strtoupper($filename);
        $data['kecamatan']    = kecamatan($kecamatan);
        $data['kelurahan']    = kelurahan($kelurahan);
        $data['record']       = $this->data->get_rekap_data($kecamatan, $kelurahan);

        $this->load->view('dtdc/rekap_tps/export', $data);
    }

    public function pdf()
    {
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
        
        $filename = 'REKAP DATA DTDC/PENDUKUNG PER TPS - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($kelurahan) {
            $filename = 'REKAP DATA DTDC/PENDUKUNG PER TPS - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }else if ($kecamatan) {
            $filename = 'REKAP DATA DTDC/PENDUKUNG PER TPS - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }


        $data['filename']     = strtoupper($filename);

        // setting paper
        $paper = 'A4';
        //orientasi paper potrait / landscape	
        $orientation = "landscape";

        $data['filename']     = strtoupper($filename);
        $data['kecamatan']    = kecamatan($kecamatan);
        $data['kelurahan']    = kelurahan($kelurahan);
        $data['record']       = $this->data->get_rekap_data($kecamatan, $kelurahan);


        $html = $this->load->view('dtdc/rekap_tps/export', $data, true);
        $this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
    }
}

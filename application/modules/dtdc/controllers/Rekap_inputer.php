<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_inputer extends CI_Controller
{

    /**
     * code by rifqie rusyadi
     * email rifqie.rusyadi@gmail.com
     */

    public $folder = 'dtdc/rekap_inputer/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekap_inputer_m', 'data');
        $this->load->helper('my_helper');
        $this->load->library('pdfgenerator');

        signin();
    }

    //halaman index
    public function index()
    {
        $data['head']         = 'Rekap Inputer Data DTDC';
        $data['content']     = $this->folder . 'default';
        $data['style']         = $this->folder . 'style';
        $data['js']         = $this->folder . 'js';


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
            $col[] = $row->nama;
            $col[] = $row->jumlah;
            if ($no == 1) {
                $medal = '<img width="50px" src="' . base_url('assets/images/medal-1.png') . '">';
            } else if ($no == 2) {
                $medal = '<img width="50px" src="' . base_url('assets/images/medal-2.png') . '">';
            } else if ($no == 3) {
                $medal = '<img width="50px" src="' . base_url('assets/images/medal-3.png') . '">';
            } else {
                $medal = '-';
            }
            $col[] = $medal;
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

    public function export()
    {
        $tanggal  = isset($_POST['tanggal']) ? $_POST['tanggal'] : NULL;

        $filename = 'REKAP DATA DTDC INPUTER DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($tanggal) {
            $filename = 'REKAP DATA DTDC INPUTER DATA DTDC - ' . ddMMMyyyy($tanggal) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }


        $data['export']     = 'excel';
        $data['filename']     = strtoupper($filename);
        $data['tanggal']     = ddMMMyyyy($tanggal);
        $data['record']       = $this->data->get_rekap_data(tgl_default($tanggal));

        $this->load->view('dtdc/rekap_inputer/export', $data);
    }

    public function pdf()
    {
        $tanggal  = isset($_POST['tanggal']) ? $_POST['tanggal'] : NULL;

        $filename = 'REKAP DATA DTDC INPUTER DATA DTDC - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($tanggal) {
            $filename = 'REKAP DATA DTDC INPUTER DATA DTDC - ' . ddMMMyyyy($tanggal) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }


        $data['filename']     = strtoupper($filename);

        // setting paper
        $paper = 'A4';
        //orientasi paper potrait / landscape	
        $orientation = "landscape";

        $data['export']     = 'pdf';
        $data['filename']     = strtoupper($filename);
        $data['tanggal']     = ddMMMyyyy($tanggal);
        $data['record']       = $this->data->get_rekap_data(tgl_default($tanggal));


        $html = $this->load->view('dtdc/rekap_inputer/export', $data, true);
        $this->pdfgenerator->generate($html, $filename, $paper, $orientation, true);
    }
}

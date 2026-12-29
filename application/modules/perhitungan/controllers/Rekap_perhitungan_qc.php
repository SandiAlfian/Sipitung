<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_perhitungan_qc extends CI_Controller
{

    /**
     * code by rifqie rusyadi
     * email rifqie.rusyadi@gmail.com
     */

    public $folder = 'perhitungan/rekap_perhitungan_qc/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('rekap_perhitungan_qc_m', 'data');
        $this->load->helper('my_helper');
        ini_set('memory_limit', '-1');

        signin();
    }

    //halaman index
    public function index()
    {
        $data['head']         = 'Rekap Hasil Perhitungan Quick Count Perolehan Suara';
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
            $col[] = '<input type="checkbox" class="data-check" value="' . $row->id . '">';
            $col[] = kecamatan($row->kecamatan_id);
            $col[] = kelurahan($row->kelurahan_id);
            $col[] = $row->tps;
            $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_paslon1;
            $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_paslon2;
            $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_sah;
            $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_tidak_sah;
            $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->total_suara;
            $col[] = jumlah_pemilih($row->kecamatan_id, $row->kelurahan_id, $row->tps);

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

    public function tps()
    {
        $kelurahan = $this->input->post('kelurahan');

        $tps = $this->data->get_tps($kelurahan);


        echo json_encode($tps);
    }

    public function export()
    {
        ini_set('memory_limit', '-1');

        $this->load->library('Excelgenerator');

        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
        $tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;

        $title = 'DATA PERHITUNGAN QUICK COUNT PEROLEHAN SUARA';

        $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($tps) {
            $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        } else if ($kelurahan) {
            $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        } else if ($kecamatan) {
            $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }

        $record      = $this->data->get_export_data($kecamatan, $kelurahan, $tps);

        $headers = ['No', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Suara Paslon 1', 'Suara Paslon 2', 'Suara Sah', 'Suara Tidak Sah', 'Total Suara', 'Jumlah DPT'];
        $data = [];
        $no = 1;
        foreach ($record as $row) {
            $data[] = [
                $no,
                $col[] = kecamatan($row->kecamatan_id),
                $col[] = kelurahan($row->kelurahan_id),
                $col[] = $row->tps,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_paslon1,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_paslon2,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_sah,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_tidak_sah,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->total_suara,
                $col[] = jumlah_pemilih($row->kecamatan_id, $row->kelurahan_id, $row->tps),
            ];
            $no++;
        }

        // Generate Excel
        $this->excelgenerator->generate($title, $data, $headers, kecamatan($kecamatan), kelurahan($kelurahan), $tps, strtoupper($filename) . '.xlsx', TRUE);
    }

    public function pdf()
    {
        ini_set('memory_limit', '-1');

        $this->load->library('Exportpdf');

        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
        $tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;

        $title = 'DATA PERHITUNGAN QUICK COUNT PEROLEHAN SUARA';

        // filename dari pdf ketika didownload
        $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();

        if ($tps) {
            $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . $tps . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        } else if ($kelurahan) {
            $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . kecamatan($kecamatan) . ' - ' . kelurahan($kelurahan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        } else if ($kecamatan) {
            $filename = 'REKAP DATA HASIL PERHITUNGAN QUICK COUNT PEROLEHAN SUARA - ' . kecamatan($kecamatan) . ' - ' . ddMMMyyyy(date('d-m-Y')) . ' - ' . time();
        }

        $record      = $this->data->get_export_data($kecamatan, $kelurahan, $tps);

        $headers = ['No', 'Kecamatan', 'Kelurahan/Desa', 'TPS', 'Suara Paslon 1', 'Suara Paslon 2', 'Suara Sah', 'Suara Tidak Sah', 'Total Suara', 'Jumlah DPT'];

        $columnWidths = [8, 25, 25, 10, 20, 20, 20, 20, 20, 20];

        $data = [];
        $no = 1;
        foreach ($record as $row) {
            $data[] = [
                $no,
                $col[] = kecamatan($row->kecamatan_id),
                $col[] = kelurahan($row->kelurahan_id),
                $col[] = $row->tps,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_paslon1,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_paslon2,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_sah,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->suara_tidak_sah,
                $col[] = hasil_suara_rc($row->kecamatan_id, $row->kelurahan_id, $row->tps)->total_suara,
                $col[] = jumlah_pemilih($row->kecamatan_id, $row->kelurahan_id, $row->tps),
            ];
            $no++;
        }

        // Generate PDF
        $this->exportpdf->generate($title, $data, $headers, kecamatan($kecamatan), kelurahan($kelurahan), $tps, strtoupper($filename) . '.pdf', TRUE, $columnWidths);
    }
}

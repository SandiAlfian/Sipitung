<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import extends CI_Controller {

	/**
	 * code by rifqie rusyadi
	 * email rifqie.rusyadi@gmail.com
	 */
	public $folder = 'import/';
	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('import_m', 'data');
		$this->load->helper('my_helper');
		require_once APPPATH."libraries/PHPExcel.php";
        require_once APPPATH."libraries/PHPExcel/IOFactory.php";
		//signin();
	}
	
	public function index()
	{
		$data['head'] 			= 'Import Data';
		$data['content'] 		= $this->folder.'default';
		$data['style'] 			= $this->folder.'style';
		$data['js'] 			= $this->folder.'js';

		// $files = glob('dpt/TELAGA BAUNTUNG/*xlsx');
		// //var_dump($files);
		// $no = 1;
		// $data['infotps'] = array();
		// foreach($files as $file) {
		// 	$slash = explode("/", $file);
		// 	$dash = explode("-", $slash[2]);
		// 	$kode = explode(" ", $dash[2]);
		// 	$space = explode("-", $dash[2]);
		// 	$tps = explode("_TPS ", $dash[3]);
			
		// 	$data['infotps'][] = array('no'=>$no,'filename'=>$slash[2],'kode'=>str_replace(array("(",")"),'',$kode[0]),'kecamatan'=>str_replace("_"," ",$kode[1]),'kelurahan'=>str_replace("_"," ",$tps[0]),'tps'=>sprintf("%03d",str_replace(".xlsx","",$tps[1])),'provinsi_id'=>import_kelurahan(str_replace("_"," ",$tps[0]))->provinsi_id, 'kabupatan_id'=>import_kelurahan(str_replace("_"," ",$tps[0]))->kabupaten_id,'kecamatan_id'=>import_kelurahan(str_replace("_"," ",$tps[0]))->kecamatan_id,'kelurahan_id'=>import_kelurahan(str_replace("_"," ",$tps[0]))->kode);

		// 	$provinsi_id = import_kelurahan(str_replace("_"," ",$tps[0]))->provinsi_id;
		// 	$kabupaten_id = import_kelurahan(str_replace("_"," ",$tps[0]))->kabupaten_id;
		// 	$kecamatan_id = import_kelurahan(str_replace("_"," ",$tps[0]))->kecamatan_id;
		// 	$kelurahan_id = import_kelurahan(str_replace("_"," ",$tps[0]))->kode;
		// 	$kode_tps = str_replace(array("(",")"),'',$kode[0]);
		// 	$nomor_tps = sprintf("%03d",str_replace(".xlsx","",$tps[1]));
		// 	$urut_tps = str_replace(".xlsx","",$tps[1]);
		// 	$dokumen = $slash[1].'/'.$slash[2];
		// 	$status = 0;
		// 	$no++;

		// 	$insert_data = array(
		// 			'provinsi_id'=>$provinsi_id,
		// 			'kabupaten_id'=>$kabupaten_id,
		// 			'kecamatan_id'=>$kecamatan_id,
		// 			'kelurahan_id'=>$kelurahan_id,
		// 			'kode'=>$kode_tps,
		// 			'tps'=>$nomor_tps,
		// 			'urut'=>$urut_tps,
		// 			'dokumen'=>$dokumen,
		// 			'status'=>$status
		// 		);

		// 	$find = $this->data->find_tps_id($kode_tps, $urut_tps);
		// 	if(!$find){
		// 		$this->data->insert_tps($insert_data);
		// 	}
			
		// }

		// $json = json_encode($data['infotps']);
		// print_r ($json);
		$this->load->view('template/default', $data);
	}

	public function data()
	{
		$find_tps = $this->data->get_data_tps();

		if($find_tps){
			$inputFileName = './dpt/'.$find_tps->dokumen;
		
			//$inputFileName = glob('dpt/ALUH ALUH/A-KabKo-(68035) ALUH_ALUH-BAKAMBAT_TPS 1.xlsx');
			//var_dump($inputFileName);
			
			$objPHPExcel = new PHPExcel(); 
			try {
				$inputFileType = IOFactory::identify($inputFileName);
				$objReader = IOFactory::createReader($inputFileType);
				$objPHPExcel = $objReader->load($inputFileName);
			} catch(Exception $e) {
				die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
			}

			$sheet = $objPHPExcel->getSheet(0);
			$highestRow = $sheet->getHighestRow();
			$highestColumn = $sheet->getHighestColumn();

			for ($row = 6; $row <= $highestRow; $row++){ //  Read a row of data into an array                 
					
				$rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL,TRUE,FALSE);
				//Sesuaikan sama nama kolom tabel di database                                
				$limit = 1;

				$string = $rowData[0][0];
				$char = "Rekapitulasi";

				$find = strpos($string, $char);
				if ($find !== false)
				{
					$update = $this->data->update_tps($find_tps->id);
					//var_dump($update);
					break;
				}
				
				$data[] = array(
					"urut"=> $rowData[0][0],
					"nama"=> $rowData[0][1],
					"sex"=> $rowData[0][3],
					"usia"=> $rowData[0][4],
					"alamat"=> $rowData[0][5],
					"rt"=> $rowData[0][7],
					"rw"=> $rowData[0][8],
					"ket"=> $rowData[0][9],
					"tps_id"=> $find_tps->id,
					"provinsi_id"=> $find_tps->provinsi_id,
					"kabupaten_id"=> $find_tps->kabupaten_id,
					"kecamatan_id"=> $find_tps->kecamatan_id,
					"kelurahan_id"=> $find_tps->kelurahan_id,
					"kode_tps"=> $find_tps->kode,
					"nomor_tps"=> $find_tps->tps
				);

				$dpt = array(
					"urut"=> $rowData[0][0],
					"nama"=> $rowData[0][1],
					"sex"=> $rowData[0][3],
					"usia"=> $rowData[0][4],
					"alamat"=> $rowData[0][5],
					"rt"=> $rowData[0][7],
					"rw"=> $rowData[0][8],
					"keterangan"=> $rowData[0][9],
					"tps_id"=> $find_tps->id,
					"provinsi_id"=> $find_tps->provinsi_id,
					"kabupaten_id"=> $find_tps->kabupaten_id,
					"kecamatan_id"=> $find_tps->kecamatan_id,
					"kelurahan_id"=> $find_tps->kelurahan_id,
					"kode_tps"=> $find_tps->kode,
					"nomor_tps"=> $find_tps->tps
				);

				$this->data->insert_dpt($dpt);

				if ($row == $highestRow)
				{
					$update = $this->data->update_tps($find_tps->id);
					//var_dump($update);
					break;
				}
			}

			$json = json_encode($data);
			print_r ($json);
		}else{
			print_r (FALSE);
		}
	}
}

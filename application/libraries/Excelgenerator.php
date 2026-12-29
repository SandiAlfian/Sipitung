<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;


class Excelgenerator
{

    public function generate($title, $data, $headers, $kecamatan, $kelurahan, $tps, $filename = 'document.xlsx',  $stream = TRUE)
    {
        if (empty($headers) || empty($data)) {
            throw new Exception("Data atau header kosong. Tidak dapat menghasilkan file Excel.");
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $spreadsheet->getProperties()
            ->setCreator("SISTEM PILKADA SIPITUNG")
            ->setTitle($title);

        $sheet->mergeCells('A1:' . \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(7) . '1');

        // Menetapkan nilai pada A1
        $sheet->setCellValue('A1', $title);

        // Set gaya untuk meratakan teks ke tengah
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        // Opsional: Set font bold dan ukuran font jika diperlukan
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(14);

        $sheet->setCellValue('A2', 'Kecamatan')->setCellValue('B2', $kecamatan ?: '-');
        $sheet->setCellValue('A3', 'Kelurahan')->setCellValue('B3', $kelurahan ?: '-');
        $sheet->setCellValue('A4', 'TPS')->setCellValue('B4', $tps ?: '-');

        $column = 'A';
        $rowHeader = 6;
        foreach ($headers as $header) {
            $sheet->setCellValue($column . $rowHeader, $header);
            $column++;
        }

        $headerStyleArray = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD9E1F2']
            ]
        ];
        $sheet->getStyle('A' . $rowHeader . ':' . chr(ord('A') + count($headers) - 1) . $rowHeader)
            ->applyFromArray($headerStyleArray);

        $rowNumber = $rowHeader + 1;
        foreach ($data as $row) {
            $column = 'A';
            foreach ($row as $cell) {
                $sheet->setCellValueExplicit($column . $rowNumber, $cell, DataType::TYPE_STRING);
                $column++;
            }
            $rowNumber++;
        }

        foreach (range('A', chr(ord('A') + count($headers) - 1)) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        if ($stream) {
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit();
        } else {
            $writer = new Xlsx($spreadsheet);
            $writer->save($filename);
            return $filename;
        }
    }
}

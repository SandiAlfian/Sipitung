<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Gunakan class TCPDF
use TCPDF;

class Exportpdf {
    public function generate($title, $data, $headers, $kecamatan, $kelurahan, $tps, $filename = 'document.pdf', $stream = TRUE, $columnWidths = []) {
        // Membuat objek TCPDF baru dengan orientasi landscape ('L')
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // Set metadata
        $pdf->SetCreator('SISTEM PILKADA SIPITUNG');
        $pdf->SetAuthor('SISTEM PILKADA SIPITUNG');
        $pdf->SetTitle($title);
        $pdf->SetSubject('Export PDF');
        
        // Set margin
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(TRUE, 10);

        // Tambahkan halaman baru
        $pdf->AddPage();

        // Header judul
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, $title, 0, 1, 'C');

        // Info filter
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(30, 6, 'Kecamatan', 0, 0);
        $pdf->Cell(10, 6, ' : ', 0, 0);
        $pdf->Cell(50, 6, $kecamatan ?: '-', 0, 1);
        $pdf->Cell(30, 6, 'Kelurahan', 0, 0);
        $pdf->Cell(10, 6, ' : ', 0, 0);
        $pdf->Cell(50, 6, $kelurahan ?: '-', 0, 1);
        $pdf->Cell(30, 6, 'TPS', 0, 0);
        $pdf->Cell(10, 6, ' : ', 0, 0);
        $pdf->Cell(50, 6, $tps ?: '-', 0, 1);

        // Spacer
        $pdf->Ln(5);

        // Tabel Header
        $pdf->SetFont('helvetica', 'B', 6);
        $pdf->SetFillColor(220, 220, 220);

        // Cek apakah lebar kolom disediakan, jika tidak, gunakan lebar default
        $defaultWidth = 28;

        // Membuat header tabel dengan lebar kolom sesuai input
        foreach ($headers as $index => $header) {
            $width = isset($columnWidths[$index]) ? $columnWidths[$index] : $defaultWidth;  // Gunakan lebar yang diberikan atau lebar default
            $pdf->Cell($width, 7, $header, 1, 0, 'C', 1);
        }
        $pdf->Ln();

        // Tabel Data
        $pdf->SetFont('helvetica', '', 5);
        foreach ($data as $row) {
            foreach ($row as $index => $cell) {
                $width = isset($columnWidths[$index]) ? $columnWidths[$index] : $defaultWidth; // Menggunakan lebar yang sesuai dengan index header
                $pdf->Cell($width, 7, (string)$cell, 1, 0, 'L');
            }
            $pdf->Ln();
        }

        // Output file
        if ($stream) {
            // Stream langsung ke browser
            $pdf->Output($filename, 'I');
        } else {
            // Simpan ke server
            $pdf->Output(FCPATH . 'exports/' . $filename, 'F');
            return 'exports/' . $filename;
        }
    }
}

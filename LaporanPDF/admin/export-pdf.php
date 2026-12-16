<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
require_once 'cek-login.php';
require_once '../config/database.php';
require_once '../assets/fpdf/fpdf.php';

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(277, 8, 'SMK CODING - SEKOLAH TEKNOLOGI MASA DEPAN', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(277, 7, 'LAPORAN DATA PENDAFTAR PESERTA DIDIK BARU (PPDB) ONLINE', 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(277, 6, 'Dicetak pada: ' . date('d-m-Y H:i') . ' WIB | Oleh: ' . $_SESSION['nama'] . ' (' . ucfirst($_SESSION['role']) . ')', 0, 1, 'C');

$pdf->Cell(10, 6, '', 0, 1);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(37, 99, 235);
$pdf->SetTextColor(255, 255, 255);

$pdf->Cell(12, 8, 'No.', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Nama Lengkap', 1, 0, 'C', true);
$pdf->Cell(32, 8, 'Jenis Kelamin', 1, 0, 'C', true);
$pdf->Cell(28, 8, 'Agama', 1, 0, 'C', true);
$pdf->Cell(65, 8, 'Sekolah Asal', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Tanggal Daftar', 1, 0, 'C', true);
$pdf->Cell(45, 8, 'Status Seleksi', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);

$query = mysqli_query($conn, "SELECT * FROM calon_siswa ORDER BY tanggal_daftar DESC");
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    $pdf->Cell(12, 7, $no++, 1, 0, 'C');
    $pdf->Cell(60, 7, $row['nama'], 1, 0, 'L');
    $pdf->Cell(32, 7, $row['jenis_kelamin'], 1, 0, 'C');
    $pdf->Cell(28, 7, $row['agama'], 1, 0, 'C');
    $pdf->Cell(65, 7, $row['sekolah_asal'], 1, 0, 'L');
    $pdf->Cell(35, 7, date('d-m-Y', strtotime($row['tanggal_daftar'])), 1, 0, 'C');
    $pdf->Cell(45, 7, $row['status_pendaftaran'], 1, 1, 'C');
}

$pdf->Cell(10, 5, '', 0, 1);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(277, 7, 'Total Keseluruhan Pendaftar: ' . ($no - 1) . ' Siswa', 0, 1, 'R');

mysqli_close($conn);

$pdf->Output('I', 'Laporan_PPDB_SMK_Coding.pdf');
exit;
?>
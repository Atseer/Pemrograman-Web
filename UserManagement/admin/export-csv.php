<?php
session_start();
require_once 'cek-login.php';
require_once '../config/database.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data_ppdb_smk_coding_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Nama Lengkap', 'Alamat', 'Jenis Kelamin', 'Agama', 'Sekolah Asal', 'Status', 'Tanggal Daftar']);

$query = mysqli_query($conn, "SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal, status_pendaftaran, tanggal_daftar FROM calon_siswa ORDER BY tanggal_daftar DESC");
while ($row = mysqli_fetch_assoc($query)) {
    fputcsv($output, $row);
}
fclose($output);
exit;
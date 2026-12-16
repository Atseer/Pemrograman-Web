<?php
session_start();
require_once 'cek-login.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Validasi CSRF gagal.");
}

$id                 = (int) $_POST['id'];
$nama               = trim($_POST['nama']);
$alamat             = trim($_POST['alamat']);
$jenis_kelamin      = $_POST['jenis_kelamin'];
$agama              = trim($_POST['agama']);
$sekolah_asal       = trim($_POST['sekolah_asal']);
$status_pendaftaran = $_POST['status_pendaftaran'];

$query = "UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ?, status_pendaftaran = ? WHERE id = ?";
$stmt  = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $alamat, $jenis_kelamin, $agama, $sekolah_asal, $status_pendaftaran, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: dashboard.php?status=edit_sukses");
} else {
    header("Location: dashboard.php?status=edit_gagal");
}
exit;
<?php

session_start();

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pendaftaran.php");
    exit;
}

if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    header("Location: pendaftaran.php?status=invalid");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolah_asal = trim($_POST['sekolah_asal'] ?? '');

$jenis_kelamin_valid = ['Laki-laki', 'Perempuan'];
$agama_valid = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

if (
    $nama === '' ||
    strlen($nama) > 100 ||
    $alamat === '' ||
    strlen($alamat) > 5000 ||
    !in_array($jenis_kelamin, $jenis_kelamin_valid, true) ||
    !in_array($agama, $agama_valid, true) ||
    $sekolah_asal === '' ||
    strlen($sekolah_asal) > 100
) {
    header("Location: pendaftaran.php?status=invalid");
    exit;
}

// Validasi Upload Pas Foto
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    header("Location: pendaftaran.php?status=foto_invalid");
    exit;
}

$file_tmp  = $_FILES['foto']['tmp_name'];
$file_size = $_FILES['foto']['size'];
$file_ext  = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
$allowed_ext = ['jpg', 'jpeg', 'png'];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $file_tmp);
finfo_close($finfo);
$allowed_mime = ['image/jpeg', 'image/png'];

if (
    !in_array($file_ext, $allowed_ext, true) ||
    !in_array($mime_type, $allowed_mime, true) ||
    $file_size > 2 * 1024 * 1024
) {
    header("Location: pendaftaran.php?status=foto_invalid");
    exit;
}

$upload_dir = __DIR__ . '/assets/images/siswa/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$nama_file_baru = 'siswa_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
$tujuan_upload  = $upload_dir . $nama_file_baru;

if (!move_uploaded_file($file_tmp, $tujuan_upload)) {
    header("Location: pendaftaran.php?status=gagal");
    exit;
}

$query = "INSERT INTO calon_siswa
          (nama, alamat, jenis_kelamin, agama, sekolah_asal, foto)
          VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $nama,
    $alamat,
    $jenis_kelamin,
    $agama,
    $sekolah_asal,
    $nama_file_baru
);

if (mysqli_stmt_execute($stmt)) {
    $id_baru = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: bukti-pendaftaran.php?id=" . $id_baru);
    exit;
}

// Hapus file jika gagal insert ke database
if (file_exists($tujuan_upload)) {
    unlink($tujuan_upload);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: pendaftaran.php?status=gagal");
exit;
?>
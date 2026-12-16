<?php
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

// Ambil nama foto lama dari database
$stmt_old = mysqli_prepare($conn, "SELECT foto FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt_old, "i", $id);
mysqli_stmt_execute($stmt_old);
$res_old = mysqli_stmt_get_result($stmt_old);
$data_old = mysqli_fetch_assoc($res_old);
$foto_final = $data_old['foto'] ?? null;

// Cek apakah admin mengunggah foto baru
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file_tmp  = $_FILES['foto']['tmp_name'];
    $file_size = $_FILES['foto']['size'];
    $file_ext  = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png'];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file_tmp);
    finfo_close($finfo);
    $allowed_mime = ['image/jpeg', 'image/png'];

    if (
        in_array($file_ext, $allowed_ext, true) &&
        in_array($mime_type, $allowed_mime, true) &&
        $file_size <= 2 * 1024 * 1024
    ) {
        $upload_dir = dirname(__DIR__) . '/assets/images/siswa/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $nama_file_baru = 'siswa_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
        if (move_uploaded_file($file_tmp, $upload_dir . $nama_file_baru)) {
            if (!empty($foto_final) && file_exists($upload_dir . $foto_final)) {
                unlink($upload_dir . $foto_final);
            }
            $foto_final = $nama_file_baru;
        }
    }
}

$query = "UPDATE calon_siswa SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ?, foto = ?, status_pendaftaran = ? WHERE id = ?";
$stmt  = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "sssssssi", $nama, $alamat, $jenis_kelamin, $agama, $sekolah_asal, $foto_final, $status_pendaftaran, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: dashboard.php?status=edit_sukses");
} else {
    header("Location: dashboard.php?status=edit_gagal");
}
exit;
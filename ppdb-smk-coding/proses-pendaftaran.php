<?php

session_start();

require_once 'config/database.php';

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pendaftaran.php");
    exit;
}

// Memeriksa token keamanan
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    header("Location: pendaftaran.php?status=invalid");
    exit;
}

// Mengambil data dari formulir
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolah_asal = trim($_POST['sekolah_asal'] ?? '');

// Validasi data
$jenis_kelamin_valid = ['Laki-laki', 'Perempuan'];

$agama_valid = [
    'Islam',
    'Kristen',
    'Katolik',
    'Hindu',
    'Buddha',
    'Konghucu'
];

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

// Menyimpan data menggunakan prepared statement
$query = "INSERT INTO calon_siswa
          (nama, alamat, jenis_kelamin, agama, sekolah_asal)
          VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $nama,
    $alamat,
    $jenis_kelamin,
    $agama,
    $sekolah_asal
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: pendaftaran.php?status=berhasil");
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: pendaftaran.php?status=gagal");
exit;

?>

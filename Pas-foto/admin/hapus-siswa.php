<?php
require_once 'cek-login.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['csrf_token'])) {
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Validasi CSRF gagal.");
    }

    $id = (int) $_POST['id'];

    // Hapus file foto fisik jika ada
    $stmt_foto = mysqli_prepare($conn, "SELECT foto FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt_foto, "i", $id);
    mysqli_stmt_execute($stmt_foto);
    $res_foto = mysqli_stmt_get_result($stmt_foto);
    if ($row = mysqli_fetch_assoc($res_foto)) {
        if (!empty($row['foto'])) {
            $path_foto = dirname(__DIR__) . '/assets/images/siswa/' . $row['foto'];
            if (file_exists($path_foto)) {
                unlink($path_foto);
            }
        }
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php?status=hapus_sukses");
exit;
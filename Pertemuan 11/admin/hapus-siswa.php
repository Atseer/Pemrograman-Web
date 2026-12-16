<?php
session_start();
require_once 'cek-login.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['csrf_token'])) {
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Validasi CSRF gagal.");
    }

    $id   = (int) $_POST['id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php?status=hapus_sukses");
exit;
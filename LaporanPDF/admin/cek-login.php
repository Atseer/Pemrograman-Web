<?php
session_start();

$allowed_roles = ['admin', 'pegawai', 'pengurus'];

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    !in_array($_SESSION['role'], $allowed_roles, true)
) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function wajib_role(array $roles_diizinkan) {
    if (!in_array($_SESSION['role'], $roles_diizinkan, true)) {
        header("Location: dashboard.php?status=akses_ditolak");
        exit;
    }
}
?>
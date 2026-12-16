<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    header("Location: login.php?status=invalid");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$query = mysqli_prepare(
    $conn,
    "SELECT id, nama, email, password, role FROM users WHERE email = ?"
);

mysqli_stmt_bind_param($query, "s", $email);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($query);
mysqli_close($conn);

$allowed_roles = ['admin', 'pegawai', 'pengurus'];

if (
    $user &&
    in_array($user['role'], $allowed_roles, true) &&
    password_verify($password, $user['password'])
) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    header("Location: admin/dashboard.php");
    exit;
}

header("Location: login.php?status=gagal");
exit;
?>
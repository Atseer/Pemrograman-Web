<?php
include("config.php");

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID tidak valid!");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM calon_siswa WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: list-siswa.php");
    exit;
} else {
    echo "Gagal menghapus data!";
}
?>

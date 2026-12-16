<?php
include("config.php");

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID tidak valid!");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM calon_siswa WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
</head>
<body>

    <h1>Edit Data Siswa</h1>

    <form action="proses-edit.php" method="POST">

        <input type="hidden" name="id" value="<?= $siswa['id'] ?>">

        <p>
            Nama:
            <input type="text" name="nama"
            value="<?= htmlspecialchars($siswa['nama']) ?>" required>
        </p>

        <p>
            Alamat:
            <textarea name="alamat" required><?= htmlspecialchars($siswa['alamat']) ?></textarea>
        </p>

        <p>
            Jenis Kelamin:
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?= $siswa['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $siswa['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </p>

        <p>
            Agama:
            <select name="agama" required>
                <?php
                $daftar_agama = ["Islam", "Kristen", "Katolik", "Hindu", "Buddha", "Konghucu"];

                foreach ($daftar_agama as $pilihan) {
                    $selected = $siswa['agama'] == $pilihan ? 'selected' : '';
                    echo "<option value=\"$pilihan\" $selected>$pilihan</option>";
                }
                ?>
            </select>
        </p>

        <p>
            Sekolah Asal:
            <input type="text" name="sekolah_asal"
            value="<?= htmlspecialchars($siswa['sekolah_asal']) ?>" required>
        </p>

        <button type="submit" name="edit">Simpan Perubahan</button>

    </form>

    <p><a href="list-siswa.php">Kembali</a></p>

</body>
</html>

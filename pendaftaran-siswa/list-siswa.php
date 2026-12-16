<?php
include("config.php");

$sql = "SELECT * FROM calon_siswa ORDER BY id DESC";
$query = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background: #2563eb;
            color: white;
        }
    </style>
</head>
<body>

    <h1>Daftar Siswa Terdaftar</h1>

    <p>
        <a href="form-daftar.php">+ Tambah Siswa</a>
        <a href="index.php">Kembali</a>
    </p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Sekolah Asal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($siswa = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($siswa['nama']) ?></td>
            <td><?= htmlspecialchars($siswa['alamat']) ?></td>
            <td><?= htmlspecialchars($siswa['jenis_kelamin']) ?></td>
            <td><?= htmlspecialchars($siswa['agama']) ?></td>
            <td><?= htmlspecialchars($siswa['sekolah_asal']) ?></td>
            <td>
                <a href="form-edit.php?id=<?= $siswa['id'] ?>">Edit</a>
                |
                <a href="hapus.php?id=<?= $siswa['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>

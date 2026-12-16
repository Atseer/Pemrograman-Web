<?php

require_once 'config/database.php';

// Mengambil jumlah seluruh pendaftar
$count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM calon_siswa"
);

$count_data = mysqli_fetch_assoc($count_query);
$total = $count_data['total'];

// Mengambil nama dan tanggal pendaftaran saja
$query = "SELECT nama, tanggal_daftar
          FROM calon_siswa
          ORDER BY tanggal_daftar DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pendaftar | SMK Coding</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar">
    <div class="container nav-content">

        <div class="logo">
            <div class="logo-icon">S</div>

            <div class="logo-text">
                <h2>SMK Coding</h2>
                <p>Sekolah Teknologi Masa Depan</p>
            </div>
        </div>

        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="informasi.php">Informasi</a>
            <a href="pendaftar.php" class="active">Data Pendaftar</a>
            <a href="login.php">Admin</a>
            <a href="pendaftaran.php" class="nav-button">
                Daftar Sekarang
            </a>
        </div>

    </div>
</nav>


<section class="page-banner">
    <div class="container">
        <h1>Data Pendaftar</h1>

        <p>
            Daftar calon peserta didik yang telah
            mendaftar di SMK Coding.
        </p>
    </div>
</section>


<section class="section">

    <div class="container">

        <div class="applicant-count">
            Total Pendaftar: <?php echo $total; ?> Orang
        </div>

        <div class="card">

            <h2>Daftar Calon Siswa</h2>

            <div class="table-wrapper">

                <table class="applicant-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Calon Siswa</th>
                            <th>Tanggal Pendaftaran</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (mysqli_num_rows($result) > 0) { ?>

                            <?php $no = 1; ?>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                                <tr>
                                    <td><?php echo $no++; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($row['nama']); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo date(
                                            'd-m-Y',
                                            strtotime($row['tanggal_daftar'])
                                        );
                                        ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="3" style="text-align:center;">
                                    Belum ada calon siswa yang mendaftar.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>


<section class="cta">
    <div class="container">

        <h2>Belum Mendaftar?</h2>

        <p>
            Segera daftarkan dirimu dan jadilah bagian
            dari SMK Coding.
        </p>

        <a href="pendaftaran.php" class="btn-primary">
            Daftar Sekarang →
        </a>

    </div>
</section>


<footer class="footer">
    <div class="container footer-content">

        <div>
            <h3>SMK Coding</h3>
            <p>Sekolah Teknologi Masa Depan</p>
        </div>

        <p>&copy; 2026 SMK Coding. All Rights Reserved.</p>

    </div>
</footer>

</body>
</html>

<?php
mysqli_close($conn);
?>

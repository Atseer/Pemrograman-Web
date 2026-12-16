<?php
require_once 'cek-login.php';
require_once '../config/database.php';

$query_jumlah = mysqli_query($conn, "SELECT COUNT(*) AS total FROM calon_siswa");
$data_jumlah = mysqli_fetch_assoc($query_jumlah);
$total = $data_jumlah['total'];

$query_siswa = mysqli_query(
    $conn,
    "SELECT * FROM calon_siswa ORDER BY tanggal_daftar DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <h2>SMK Coding</h2>
            <p>Admin Panel</p>
        </div>

        <nav class="sidebar-menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="../pendaftar.php">Lihat Data Publik</a>
            <a href="../index.php">Kembali ke Website</a>
        </nav>

        <form action="logout.php" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </aside>

    <main class="admin-content">

        <div class="admin-header">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>
            </div>
        </div>

        <div class="dashboard-card">
            <div>
                <p>Total Calon Siswa</p>
                <h2><?php echo $total; ?></h2>
            </div>
            <div class="dashboard-icon">👨‍🎓</div>
        </div>

        <div class="admin-table-card">
            <div class="table-heading">
                <h2>Data Calon Siswa</h2>
                <p>Daftar siswa yang telah melakukan pendaftaran.</p>
            </div>

            <div class="table-wrapper">
                <table class="applicant-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Sekolah Asal</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query_siswa) > 0) { ?>
                            <?php $no = 1; ?>
                            <?php while ($siswa = mysqli_fetch_assoc($query_siswa)) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($siswa['alamat']); ?></td>
                                    <td><?php echo htmlspecialchars($siswa['jenis_kelamin']); ?></td>
                                    <td><?php echo htmlspecialchars($siswa['agama']); ?></td>
                                    <td><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($siswa['tanggal_daftar'])); ?></td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="7" style="text-align:center;">
                                    Belum ada calon siswa yang mendaftar.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</body>
</html>

<?php
mysqli_close($conn);
?>

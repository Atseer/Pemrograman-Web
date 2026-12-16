<?php
require_once 'cek-login.php';
require_once '../config/database.php';

$query_jumlah = mysqli_query($conn, "SELECT COUNT(*) AS total FROM calon_siswa");
$data_jumlah = mysqli_fetch_assoc($query_jumlah);
$total = $data_jumlah['total'];

$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';

if ($keyword !== '') {
    $param = "%" . $keyword . "%";
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM calon_siswa WHERE nama LIKE ? OR sekolah_asal LIKE ? ORDER BY tanggal_daftar DESC"
    );
    mysqli_stmt_bind_param($stmt, "ss", $param, $param);
    mysqli_stmt_execute($stmt);
    $query_siswa = mysqli_stmt_result($stmt);
} else {
    $query_siswa = mysqli_query(
        $conn,
        "SELECT * FROM calon_siswa ORDER BY tanggal_daftar DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .toolbar-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }
        .search-form {
            display: flex;
            gap: 8px;
        }
        .search-form input {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .btn-aksi {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn-cari, .btn-export { background: #2563eb; color: #fff; }
        .btn-reset { background: #64748b; color: #fff; }
        .btn-kartu { background: #0ea5e9; color: #fff; }
        .btn-edit { background: #f59e0b; color: #fff; }
        .btn-hapus { background: #ef4444; color: #fff; }
        .thumb-3x4 {
            width: 45px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-menunggu { background: #fef3c7; color: #92400e; }
        .badge-diterima { background: #dcfce7; color: #166534; }
        .badge-ditolak { background: #fee2e2; color: #991b1b; }
        .alert-info {
            padding: 12px 16px;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
            margin-bottom: 16px;
        }
    </style>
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
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </aside>

    <main class="admin-content">

        <div class="admin-header">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>
            </div>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <div class="alert-info">
                <?php
                if ($_GET['status'] === 'edit_sukses') {
                    echo "Data calon siswa berhasil diperbarui.";
                } elseif ($_GET['status'] === 'hapus_sukses') {
                    echo "Data calon siswa berhasil dihapus.";
                } elseif ($_GET['status'] === 'edit_gagal') {
                    echo "Gagal memperbarui data calon siswa.";
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-card">
            <div>
                <p>Total Calon Siswa</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="dashboard-icon">👨‍🎓</div>
        </div>

        <div class="admin-table-card">
            <div class="table-heading">
                <h2>Data Calon Siswa</h2>
                <p>Daftar siswa yang telah melakukan pendaftaran.</p>
            </div>

            <div class="toolbar-admin">
                <form method="GET" action="dashboard.php" class="search-form">
                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari nama atau sekolah asal..."
                        value="<?= htmlspecialchars($keyword) ?>"
                    >
                    <button type="submit" class="btn-aksi btn-cari">Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="dashboard.php" class="btn-aksi btn-reset">Reset</a>
                    <?php endif; ?>
                </form>

                <a href="export-csv.php" class="btn-aksi btn-export">Download Rekap CSV</a>
            </div>

            <div class="table-wrapper">
                <table class="applicant-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pas Foto</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Sekolah Asal</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query_siswa) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($siswa = mysqli_fetch_assoc($query_siswa)): ?>
                                <?php
                                $status = $siswa['status_pendaftaran'] ?? 'Menunggu';
                                $badge_class = 'badge-menunggu';
                                if ($status === 'Diterima') $badge_class = 'badge-diterima';
                                if ($status === 'Ditolak') $badge_class = 'badge-ditolak';
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?php if (!empty($siswa['foto'])): ?>
                                            <img src="../assets/images/siswa/<?= htmlspecialchars($siswa['foto']) ?>" alt="Foto" class="thumb-3x4">
                                        <?php else: ?>
                                            <span style="font-size:0.8rem; color:#94a3b8;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($siswa['nama']) ?></td>
                                    <td><?= htmlspecialchars($siswa['alamat']) ?></td>
                                    <td><?= htmlspecialchars($siswa['jenis_kelamin']) ?></td>
                                    <td><?= htmlspecialchars($siswa['agama']) ?></td>
                                    <td><?= htmlspecialchars($siswa['sekolah_asal']) ?></td>
                                    <td>
                                        <span class="badge <?= $badge_class ?>">
                                            <?= htmlspecialchars($status) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($siswa['tanggal_daftar'])) ?></td>
                                    <td style="white-space: nowrap;">
                                        <a href="../bukti-pendaftaran.php?id=<?= $siswa['id'] ?>" target="_blank" class="btn-aksi btn-kartu">Kartu</a>
                                        <a href="edit-siswa.php?id=<?= $siswa['id'] ?>" class="btn-aksi btn-edit">Edit</a>
                                        <form action="hapus-siswa.php" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
                                            <button type="submit" class="btn-aksi btn-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" style="text-align:center;">
                                    <?= $keyword !== '' ? 'Data yang dicari tidak ditemukan.' : 'Belum ada calon siswa yang mendaftar.' ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</body>
</html>
<?php mysqli_close($conn); ?>
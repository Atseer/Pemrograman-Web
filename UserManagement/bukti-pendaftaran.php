<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: pendaftaran.php");
    exit;
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    header("Location: pendaftaran.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran | SMK Coding</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .bukti-card {
            max-width: 720px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .bukti-header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 16px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .bukti-body {
            display: flex;
            gap: 24px;
            align-items: flex-start;
            flex-wrap: wrap;
        }
        .pas-foto-3x4 {
            width: 113px;
            height: 151px;
            object-fit: cover;
            border: 2px solid #cbd5e1;
            border-radius: 6px;
            background: #f1f5f9;
        }
        .bukti-table {
            flex: 1;
            min-width: 260px;
            border-collapse: collapse;
        }
        .bukti-table td {
            padding: 8px 6px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .bukti-table td:first-child {
            font-weight: 600;
            width: 150px;
            color: #475569;
        }
        .bukti-actions {
            margin-top: 28px;
            display: flex;
            gap: 12px;
        }
        @media print {
            .navbar, .bukti-actions, .footer { display: none !important; }
            .bukti-card { box-shadow: none; border: 1px solid #000; }
        }
    </style>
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
            <a href="pendaftar.php">Data Pendaftar</a>
            <a href="login.php">Admin</a>
        </div>
    </div>
</nav>

<section class="section">
    <div class="container">
        <div class="alert alert-success" style="max-width:720px; margin: 0 auto 20px auto;">
            Pendaftaran berhasil! Simpan atau cetak kartu bukti pendaftaran berikut.
        </div>

        <div class="bukti-card">
            <div class="bukti-header">
                <div>
                    <h2 style="margin:0;">KARTU BUKTI PENDAFTARAN</h2>
                    <p style="margin:4px 0 0 0; color:#64748b;">PPDB Online SMK Coding Tahun 2026</p>
                </div>
                <div style="text-align:right;">
                    <span style="font-size:0.85rem; color:#64748b;">No. Registrasi</span><br>
                    <strong style="font-size:1.1rem; color:#2563eb;">PPDB-<?= str_pad($siswa['id'], 4, '0', STR_PAD_LEFT) ?></strong>
                </div>
            </div>

            <div class="bukti-body">
                <?php if (!empty($siswa['foto'])): ?>
                    <img src="assets/images/siswa/<?= htmlspecialchars($siswa['foto']) ?>" alt="Pas Foto 3x4" class="pas-foto-3x4">
                <?php else: ?>
                    <div class="pas-foto-3x4" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:0.8rem;">Tanpa Foto</div>
                <?php endif; ?>

                <table class="bukti-table">
                    <tr>
                        <td>Nama Lengkap</td>
                        <td>: <?= htmlspecialchars($siswa['nama']) ?></td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>: <?= htmlspecialchars($siswa['jenis_kelamin']) ?></td>
                    </tr>
                    <tr>
                        <td>Agama</td>
                        <td>: <?= htmlspecialchars($siswa['agama']) ?></td>
                    </tr>
                    <tr>
                        <td>Sekolah Asal</td>
                        <td>: <?= htmlspecialchars($siswa['sekolah_asal']) ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>: <?= nl2br(htmlspecialchars($siswa['alamat'])) ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Daftar</td>
                        <td>: <?= date('d-m-Y H:i', strtotime($siswa['tanggal_daftar'])) ?></td>
                    </tr>
                    <tr>
                        <td>Status Seleksi</td>
                        <td>: <strong><?= htmlspecialchars($siswa['status_pendaftaran'] ?? 'Menunggu') ?></strong></td>
                    </tr>
                </table>
            </div>

            <div class="bukti-actions">
                <button type="button" onclick="window.print()" class="btn-primary">Cetak / Simpan PDF</button>
                <a href="pendaftar.php" class="nav-button">Lihat Daftar Pendaftar</a>
            </div>
        </div>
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
<?php mysqli_close($conn); ?>
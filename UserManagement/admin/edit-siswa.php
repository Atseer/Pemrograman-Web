<?php
require_once 'cek-login.php';
wajib_role(['admin', 'pegawai']);
require_once '../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($conn, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);

if (!$siswa) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa | SMK Coding</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .edit-form-group {
            margin-bottom: 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .edit-form-group label {
            font-weight: 600;
            color: #1e293b;
        }
        .edit-form-group input,
        .edit-form-group textarea,
        .edit-form-group select {
            width: 100%;
            max-width: 500px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.95rem;
        }
        .edit-form-group textarea {
            min-height: 90px;
            resize: vertical;
        }
        .preview-3x4 {
            width: 90px;
            height: 120px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-simpan {
            background: #2563eb;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-batal {
            background: #64748b;
            color: #fff;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h2>SMK Coding</h2>
            <p>Panel <?= ucfirst(htmlspecialchars($_SESSION['role'])) ?></p>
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
                <h1>Edit Data Calon Siswa</h1>
                <p>Perbarui biodata, pas foto, atau status kelulusan pendaftar.</p>
            </div>
        </div>

        <div class="admin-table-card">
            <form action="proses-edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= $siswa['id'] ?>">

                <div class="edit-form-group">
                    <label>Pas Foto Saat Ini</label>
                    <?php if (!empty($siswa['foto'])): ?>
                        <img src="../assets/images/siswa/<?= htmlspecialchars($siswa['foto']) ?>" alt="Pas Foto" class="preview-3x4">
                    <?php else: ?>
                        <span style="color:#64748b; font-size:0.9rem;">Belum ada foto diunggah.</span>
                    <?php endif; ?>
                </div>

                <div class="edit-form-group">
                    <label>Ganti Pas Foto 3x4 (Opsional - kosongkan jika tidak diubah)</label>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                </div>

                <div class="edit-form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($siswa['nama']) ?>" required>
                </div>

                <div class="edit-form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" required><?= htmlspecialchars($siswa['alamat']) ?></textarea>
                </div>

                <div class="edit-form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-laki" <?= $siswa['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= $siswa['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div class="edit-form-group">
                    <label>Agama</label>
                    <input type="text" name="agama" value="<?= htmlspecialchars($siswa['agama']) ?>" required>
                </div>

                <div class="edit-form-group">
                    <label>Sekolah Asal</label>
                    <input type="text" name="sekolah_asal" value="<?= htmlspecialchars($siswa['sekolah_asal']) ?>" required>
                </div>

                <div class="edit-form-group">
                    <label>Status Seleksi</label>
                    <select name="status_pendaftaran" required>
                        <option value="Menunggu" <?= ($siswa['status_pendaftaran'] ?? 'Menunggu') === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="Diterima" <?= ($siswa['status_pendaftaran'] ?? '') === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                        <option value="Ditolak" <?= ($siswa['status_pendaftaran'] ?? '') === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-simpan">Simpan Perubahan</button>
                    <a href="dashboard.php" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>

</body>
</html>
<?php mysqli_close($conn); ?>
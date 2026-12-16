<?php
session_start();

if (!isset($_SESSION['csrf_token'])) {$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$status =$_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran | SMK Coding</title>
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
            <a href="pendaftar.php">Data Pendaftar</a>
            <a href="login.php">Admin</a>
            <a href="pendaftaran.php" class="nav-button active">Daftar Sekarang</a>
        </div>

    </div>
</nav>


<section class="page-banner">
    <div class="container">
        <h1>Formulir Pendaftaran</h1>
        <p>Lengkapi data dirimu untuk bergabung bersama SMK Coding.</p>
    </div>
</section>


<section class="section">
    <div class="container form-container">

        <div class="form-card">

            <h2>Data Calon Siswa</h2>

            <p class="form-description">
                Silakan isi seluruh informasi berikut
                dengan benar dan lengkap.
            </p>

            <?php if ($status === 'berhasil') { ?> <div class="alert alert-success"> Pendaftaran berhasil! Data kamu telah tersimpan. </div> <?php } elseif ($status === 'gagal') { ?>
                <div class="alert alert-error">
                    Pendaftaran gagal. Silakan periksa kembali data kamu.
                </div>
            <?php } elseif ($status === 'invalid') { ?> <div class="alert alert-error"> Data tidak valid. Silakan isi kembali formulir. </div> <?php } elseif ($status === 'foto_invalid') { ?>
                <div class="alert alert-error">
                    Pas foto wajib diunggah (format JPG/JPEG/PNG, maksimal 2 MB).
                </div>
            <?php } ?>

            <form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                >

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat lengkap"
                        required
                    ></textarea>
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>

                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="agama">Agama</label>

                        <select id="agama" name="agama" required>
                            <option value="">Pilih agama</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label for="sekolah_asal">Sekolah Asal</label>
                    <input
                        type="text"
                        id="sekolah_asal"
                        name="sekolah_asal"
                        placeholder="Contoh: SMP Negeri 1 Surabaya"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="foto">Pas Foto 3x4 (Format JPG/PNG, Maks. 2 MB)</label>
                    <input
                        type="file"
                        id="foto"
                        name="foto"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        required
                    >
                </div>

                <button type="submit" name="submit" class="btn-primary form-submit">
                    Kirim Pendaftaran →
                </button>

            </form>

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
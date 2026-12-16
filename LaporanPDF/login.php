<?php
session_start();

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | SMK Coding</title>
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
        </div>
    </div>
</nav>

<section class="page-banner">
    <div class="container">
        <h1>Login Admin</h1>
        <p>Masuk untuk mengelola data pendaftaran siswa.</p>
    </div>
</section>

<section class="section">
    <div class="container form-container login-container">
        <div class="form-card">
            <h2>Selamat Datang, Admin!</h2>
            <p class="form-description">
                Silakan masukkan email dan password akun admin.
            </p>

            <?php if ($status === 'gagal') { ?>
                <div class="alert alert-error">
                    Email atau password salah.
                </div>
            <?php } elseif ($status === 'invalid') { ?>
                <div class="alert alert-error">
                    Permintaan tidak valid. Silakan coba lagi.
                </div>
            <?php } ?>

            <form action="proses-login.php" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                >

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email admin"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn-primary form-submit">
                    Login
                </button>
            </form>
        </div>
    </div>
</section>

</body>
</html>

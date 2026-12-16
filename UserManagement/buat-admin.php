<?php
require_once 'config/database.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'pegawai';

    $allowed_roles = ['admin', 'pegawai', 'pengurus'];

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || !in_array($role, $allowed_roles, true)) {
        $pesan = 'Data tidak valid. Password minimal 8 karakter.';
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $pesan = 'Email tersebut sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param($query, "ssss", $nama, $email, $hash, $role);

            if (mysqli_stmt_execute($query)) {
                $pesan = 'Akun ' . ucfirst($role) . ' berhasil dibuat! Hapus file buat-admin.php setelah selesai.';
            } else {
                $pesan = 'Gagal membuat akun.';
            }

            mysqli_stmt_close($query);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Akun Multi-User</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<section class="section">
    <div class="container form-container">
        <div class="form-card">
            <h2>Buat Akun Pengguna</h2>

            <?php if ($pesan !== '') { ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Level / Role Pengguna</label>
                    <select name="role" required>
                        <option value="admin">Admin (Akses Penuh)</option>
                        <option value="pegawai">Pegawai (Kelola & Verifikasi Siswa)</option>
                        <option value="pengurus">Pengurus (Monitoring & Laporan)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password (minimal 8 karakter)</label>
                    <input type="password" name="password" minlength="8" required>
                </div>

                <button type="submit" class="btn-primary form-submit">
                    Buat Akun
                </button>
            </form>
        </div>
    </div>
</section>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran</title>
</head>
<body>

    <h1>Formulir Pendaftaran Siswa</h1>

    <form action="proses-pendaftaran.php" method="POST">

        <p>
            Nama:
            <input type="text" name="nama" required>
        </p>

        <p>
            Alamat:
            <textarea name="alamat" required></textarea>
        </p>

        <p>
            Jenis Kelamin:
            <select name="jenis_kelamin" required>
                <option value="">Pilih</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </p>

        <p>
            Agama:
            <select name="agama" required>
                <option value="">Pilih</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            </select>
        </p>

        <p>
            Sekolah Asal:
            <input type="text" name="sekolah_asal" required>
        </p>

        <button type="submit" name="daftar">Daftar</button>

    </form>

    <p><a href="index.php">Kembali</a></p>

</body>
</html>

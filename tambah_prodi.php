<?php
    session_start();
    include "koneksi.php";
    $error = "";

    // proses simpan
    if (isset($_POST['simpan'])) {
        $kd_prodi = $_POST['kd_prodi'];
        $nama_prodi = $_POST['nama_prodi'];
        $cek = mysqli_query($koneksi, "SELECT * FROM prodi WHERE kd_prodi='$kd_prodi'");
        if (mysqli_num_rows($cek) > 0 ) {
            $error = "Kode Prodi sudah digunakan!";
        } else {
            mysqli_query($koneksi, "INSERT INTO prodi VALUES(NULL,'$kd_prodi','$nama_prodi')");
            echo "<script>alert('Data berhasil disimpan'); window.location.href='prodi.php';</script>";
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Tambah Data Prodi</h2>
    <hr>
    <form method="POST" class="form-container">
        <div class="form-group">
        <label>Kode Prodi</label>
        <input type="text" name="kd_prodi" required><br><br>
        </div>
        <div class="form-group">
        <label>Nama Prodi</label>
        <input type="text" name="nama_prodi" required><br><br>
        </div>
        <div class="button-group">
            <button type="submit" name="simpan" class="submit">SIMPAN</button>
            <a href="prodi.php" class="btn-delete">BATAL</a>
        </div>
    </form>
</body>
</html>


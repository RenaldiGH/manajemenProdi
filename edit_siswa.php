<?php 
session_start();
include "koneksi.php";  

if (!isset($_SESSION['login'])) {
    header("location: index.php");
    exit ();

}
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);
    $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
    
    if (isset($_POST['update'])) {
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $tahun_ajaran = $_POST['tahun_ajaran'];
        $kd_prodi = $_POST['kd_prodi'];
        $jk = $_POST['jenis_kelamin'];
        $foto = $data['foto'];

        if (
            empty($nis) ||
            empty($nama) ||
            empty($kelas) ||
            empty($tahun_ajaran) ||
            empty($kd_prodi) ||
            empty($jk)
        ) {
            echo "<script>alert('Semua field harus diisi!');</script>";
            exit();
        } else {
           
            if (isset($_FILES['foto']) && $_FILES['foto']['name'] != '') {
                $foto = $_FILES['foto']['name'];
                $tmp_name = $_FILES['foto']['tmp_name'];
                move_uploaded_file($tmp_name, "image/" . $foto);
            }
            mysqli_query($koneksi, "UPDATE siswa SET nis='$nis', nama='$nama', kelas='$kelas', tahun_ajaran='$tahun_ajaran', kd_prodi='$kd_prodi', jenis_kelamin='$jk', foto='$foto' WHERE id='$id'");
        }

       echo "<script>alert('Data berhasil diupdate'); window.location.href='siswa.php';</script>";
        exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function previewFoto(input) {
            const preview = document.getElementById('foto-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'inline-block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</head>
<body>
    <?php include "navigasi.php"; ?>
    <div id="main">
        <div class="container">
            <h2>Edit Data Siswa</h2>
            <hr>
            <form method="POST" class="form-container" enctype="multipart/form-data">
         
                    <div class="form-group">
                        <label>FOTO PROFIL</label>
                        <div class="file-input-wrapper">
                            <div class="file-upload-section">
                                <input type="file" name="foto" id="foto-input" accept="image/*" onchange="previewFoto(this)">
                                <label for="foto-input" class="file-input-label">
                                    <span class="file-icon">📁</span>
                                    <span class="file-text">UPLOAD FILE</span>
                                </label>
                            </div>
                            <div class="current-photo-section">
                                <?php if (!empty($data['foto'])) { ?>
                                    <img id="foto-preview" class="foto-preview" src="image/<?php echo $data['foto']; ?>" alt="Preview Foto">
                                <?php } else { ?>
                                    <img id="foto-preview" class="foto-preview" style="display: none;" alt="Preview Foto">
                                  
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" name="nis" value="<?php echo $data['nis']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>NAMA</label>
                        <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>   
                    </div>
                    <div class="form-group">
                        <label>KELAS</label>
                        <input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>TAHUN AJARAN</label>
                        <input type="text" name="tahun_ajaran" value="<?php echo $data['tahun_ajaran']; ?>" required>
                    </div>

                    <div class="form-group">
                <label>JENIS KELAMIN</label>
                <div class="radio-group">
                    <input type="radio" name="jenis_kelamin" value="l" id="laki">
                    <label for="laki">Laki-laki</label>
                    <input type="radio" name="jenis_kelamin" value="p" id="perempuan">
                    <label for="perempuan">Perempuan</label>
                </div>
                </div>
                    <div class="form-group">
                        <label>PROGRAM STUDI</label>
                        <select name="kd_prodi" required>
                            <option value="">-- Pilih Prodi--</option>
                            <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
                                <option value="<?php echo $p['kd_prodi']; ?>" <?php if ($p['kd_prodi'] == $data['kd_prodi']) echo 'selected'; ?>>  
                                    <?php echo $p['nama_prodi']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
<div class="button-group">
        <button type="submit" name="update" class="submit">UPDATE</button>
        <a href="siswa.php" class="btn-delete">BATAL</a>
</div>
              
            </form>
</div>
        </div>
</body>
</html>
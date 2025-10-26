<?php
session_start();
require '../functions/functions.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["simpan"])) {
    if (InsertDataSiswa($_POST) > 0) {
        echo "
        <script>
        alert('Data berhasil dimasukkan!')
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Data gagal dimasukkan!')
        </script>
        ";
    }
}



?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Input Data Guru</title>
    <link rel="stylesheet" href="../styles/inputnilai.css">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="font-size: 3em;">🎓</div>
            <h2>Admin SMK 1</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" data-tab="dashboard"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="InputDataGuru.php" data-tab="input-nilai"><span class="icon">✏️</span> Input
                    Data Guru/Karyawan</a></li>
            <li><a href="InputDataSiswa.php"  class="active" data-tab="input-nilai"><span class="icon">✏️</span> Input Data
                    Siswa/Murid</a></li>
            <li><a href="DataGuru.php" data-tab="leaderboard"><span class="icon">👥</span> Data Guru/Karyawan</a></li>
            <li><a href="DataSiswa.php" data-tab="data-siswa"><span class="icon">👥</span> Data Siswa</a></li>
            <li><a href="register.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="container">
        <h1>Input Data Siswa/Murid</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" placeholder="Masukkan nama lengkap" name="nama" required>
            </div>

            <div class="form-group">
                <label for="nisn">Alamat</label>
                <input type="text" id="nisn" placeholder="Masukkan Alamat" name="alamat" required>
            </div>

            <div class="nilai-grid">
                <div class="form-group">
                    <label for="ipa">NISN</label>
                    <input type="text" name="nisn" maxlength="10" id="ipa" placeholder="Masukkan NISN siswa" required>
                </div>

                <div class="form-group">
                    <label for="ips">Jurusan</label>
                    <select name="jurusan" id="ips">
                        <option value="TKJ">Teknik Komputer Jaringan</option>
                        <option value="RPL">Rekayasa Perangkat Lunak</option>
                        <option value="MM">Multimedia</option>
                        <option value="AKL">Akuntansi dan Keuangan Lembaga</option>
                        <option value="OTKP">Otomatisasi Tata Kelola Perkantoran</option>
                        <option value="BDP">Bisnis Daring dan Pemasaran</option>
                    </select>
                </div>

                <div class="form-group" id="lainnya">
                    <label for="mm">Jenis Kelamin </label>
                    <select name="jeniskelamin" id="mm">
                        <option value="Laki Laki">Laki Laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" maxlength="16" name="nik" id="nik" placeholder="Masukkan NIK siswa" required>
                </div>

                <div class="form-group">
                    <label for="tgllhr">Tanggal Lahir</label>
                    <input type="date" name="tanggallahir" id="tgllhr" placeholder="Masukkan tanggal lahir siswa" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" placeholder="Masukkan email siswa" required>
                </div>

            </div>

            <div class="form-group">
                    <label>Foto </label>
                    <div class="file-upload" id="fotoUpload">
                        <input type="file" id="foto" name="foto" required>
                        <p style="font-size: 0.85em; color: #666;">Format: JPG, PNG (Max 2MB)</p>
                    </div>
                </div>

            <div class="button-group">
                <button class="btn-simpan-siswa" name="simpan" type="submit">Insert ke Database</button>
            </div>

        </form>


    </div>

    <script>
        // const selectJabatan = document.getElementById('ips');
        // const formLainnya = document.getElementById('lainnya');

        // // Sembunyikan form "lainnya" di awal
        // formLainnya.style.display = 'none';

        // selectJabatan.addEventListener('change', function () {
        //     if (this.value === 'Lainnya') {
        //         formLainnya.style.display = 'block';
        //     } else {
        //         formLainnya.style.display = 'none';
        //     }
        // });
    </script>
</body>

</html>
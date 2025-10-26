<?php
session_start();
require '../../functions/functions.php';

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["simpan"])) {
    $affected = insertNilai($_POST);

    if ($affected > 0) {
        echo "
        <script>
        alert('Nilai siswa berhasil di input!')
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Nilai siswa gagal di input!')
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
    <title>Admin Panel - Input Nilai PPDB</title>
    <link rel="stylesheet" href="../../styles/inputnilai.css">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="font-size: 3em;">🎓</div>
            <h2>Admin PPDB</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" data-tab="dashboard"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="inputnilai.php" class="active" data-tab="input-nilai"><span class="icon">✏️</span> Input Nilai</a></li>
            <li><a href="leaderboardAdmin.php" data-tab="leaderboard"><span class="icon">🏆</span> Leaderboard</a></li>
            <li><a href="datasiswa.php" data-tab="data-siswa"><span class="icon">👥</span> Data Pendaftar</a></li>
            <li><a href="register.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="container">
            <h1>Input Nilai Siswa</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="nama">Nama Siswa</label>
                <input type="text" id="nama" placeholder="Masukkan nama siswa" name="nama" required>
            </div>

            <div class="form-group">
                <label for="nisn">NISN Siswa</label>
                <input type="text" id="nisn" placeholder="Masukkan NISN siswa" name="nisn" required>
            </div>

            <div class="nilai-grid">
                <div class="form-group">
                    <label for="ipa">Nilai IPA</label>
                    <input type="number" name="ipa" id="ipa" placeholder="0-100" min="0" max="100">
                </div>

                <div class="form-group">
                    <label for="ips">Nilai IPS</label>
                    <input type="number" name="ips" id="ips" placeholder="0-100" min="0" max="100">
                </div>

                <div class="form-group">
                    <label for="mm">Nilai Matematika</label>
                    <input type="number" name="mm" id="mm" placeholder="0-100" min="0" max="100">
                </div>
            </div>

            <div class="button-group">
                <button class="btn-simpan" name="simpan" type="submit">Simpan ke Database</button>
            </div>

        </form>

        <div class="button-group">
            <button class="btn-hitung" onclick="hitungRataRata()">Hitung Rata-Rata</button>
        </div>


        <div id="hasilRata" style="display: none;" class="hasil-rata">
            Rata-rata: <span id="nilaiRata">0</span>
        </div>
    </div>

    <script>
        function hitungRataRata() {
            var ipa = parseFloat(document.getElementById('ipa').value);
            var ips = parseFloat(document.getElementById('ips').value);
            var mm = parseFloat(document.getElementById('mm').value);

            if (isNaN(ipa) || isNaN(ips) || isNaN(mm)) {
                alert('Mohon isi semua nilai dengan angka yang valid!');
                return;
            }

            if (ipa < 0 || ipa > 100 || ips < 0 || ips > 100 || mm < 0 || mm > 100) {
                alert('Nilai harus antara 0-100!');
                return;
            }

            var rataRataSekarang = ((ipa + ips + mm) / 3).toFixed(2);
            document.getElementById('nilaiRata').textContent = rataRataSekarang;
            document.getElementById('hasilRata').style.display = 'block';
        }
    </script>
</body>

</html>
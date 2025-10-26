<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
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

$hasil = shows("SELECT * FROM siswa");

if (isset($_POST["insert"])) {
    if (InsertDiterima() > 0) {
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

// define time
$tanggalSekarang = date('Y-m-d');
$tanggalMulai = '2025-10-24';
$tanggalBerhenti = '2025-10-25';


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
            <li><a href="inputnilai.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Nilai</a></li>
            <li><a href="leaderboardAdmin.php" data-tab="leaderboard"><span class="icon">🏆</span> Leaderboard</a></li>
            <li><a href="datasiswa.php" class="active" data-tab="data-siswa"><span class="icon">👥</span> Data
                    Pendaftar</a></li>
            <li><a href="register.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="container">
        <h2>Data Siswa</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>NISN</th>
                        <th>NIK</th>
                        <th>No Telepon</th>
                        <th>Jurusan 1</th>
                        <th>Jurusan 2</th>
                        <th>Diterima Di</th>
                        <th>Jalur Pendaftaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomorUrut = 1; ?>
                    <?php foreach ($hasil as $siswa): ?>
                        <tr>
                            <td><?= $nomorUrut ?></td>
                            <td><?= $siswa->nama ?></td>
                            <td><?= $siswa->nisn ?></td>
                            <td><?= $siswa->nik ?></td>
                            <td><?= $siswa->telepon ?></td>
                            <td><?= $siswa->jurusan1 ?></td>
                            <td><?= $siswa->jurusan2 ?></td>
                            <td><?= $siswa->diterima_di ?></td>
                            <td><span class="badge badge-<?= strtolower($siswa->jalur) ?>"><?= $siswa->jalur ?></span>
                            </td>
                        </tr>
                        <?php $nomorUrut++ ?>
                    <?php endforeach; ?>
                </tbody>
            </table>>
        </div>
        <?php if ($tanggalSekarang >= $tanggalMulai and $tanggalSekarang <= $tanggalBerhenti) {
            echo "
            <form action='' method='post'>
            <button style='margin-top: 30px;' type='submit' name='insert'>Masukkan yang diterima ke database</button>
            </form>
            ";
        } else {
            echo "
            <p  style='margin-top: 30px; color: grey; font-style: italic;'>
            Tombol belum tersedia! Tunggu 24 Oktober!
            </p>
            ";
        }?>

    </div>
</body>

</html>
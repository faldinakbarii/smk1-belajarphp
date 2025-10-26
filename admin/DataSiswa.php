<?php
session_start();
require '../functions/functions.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}



// Pagination
$JumlahDataSatuHalaman = 2;
$JumlahData = count(shows("SELECT * FROM murid"));
$JumlahHalaman = ceil($JumlahData / $JumlahDataSatuHalaman);
$HalamanAktif = (isset($_GET["page"])) ? $_GET["page"] : 1;
$Index = ($HalamanAktif * $JumlahDataSatuHalaman) - $JumlahDataSatuHalaman;

$hasil = shows("SELECT * FROM murid LIMIT $Index, $JumlahDataSatuHalaman");

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Input Nilai PPDB</title>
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
            <li><a href="InputDataGuru.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Data
                    Guru/Karyawan</a></li>
            <li><a href="InputDataSiswa.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Data
                    Siswa/Murid</a></li>
            <li><a href="DataGuru.php" data-tab="leaderboard"><span class="icon">👥</span> Data Guru/Karyawan</a></li>
            <li><a href="DataSiswa.php" class="active" data-tab="data-siswa"><span class="icon">👥</span> Data Siswa</a>
            </li>
            <li><a href="register.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="container">
        <h2>Data Siswa/Murid</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>NISN</th>
                        <th>NIK</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomorUrut = 1; ?>
                    <?php foreach ($hasil as $siswa): ?>
                        <tr>
                            <td><?= $nomorUrut; ?></td>
                            <td><?= $siswa->nama; ?></td>
                            <td><?= $siswa->nisn; ?></td>
                            <td><?= $siswa->nik; ?></td>
                            <td><?= $siswa->alamat; ?></td>
                            <td><?= $siswa->jeniskelamin; ?></td>
                            <td><?= $siswa->email; ?></td>
                            <td><?= $siswa->jurusan; ?></td>
                        
                            <td><img src="../img/<?= $siswa -> foto; ?>" width="80"></td>
                        </tr>
                        <?php $nomorUrut++; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- NAVIGATION PAGINATION -->
        <div class="pagination" style="display: flex; justify-content: center; align-items: center; margin: 10px; gap: 20px;">
            <?php if ($HalamanAktif > 1) : ?>
                <a href="?page=<?= $HalamanAktif - 1 ?>"><<<</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $JumlahHalaman; $i++): ?>
                <?php if ($i == $HalamanAktif) : ?>
                    <a href="?page=<?= $i ?>" style="color: red;"><?= $i ?></a>
                <?php else : ?>
                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($HalamanAktif < $JumlahHalaman) : ?>
                <a href="?page=<?= $HalamanAktif + 1 ?>">>>></a>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
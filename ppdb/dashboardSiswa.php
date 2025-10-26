<?php 
session_start();

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION["login"]) || !isset($_SESSION["data"])) {
    header("Location: index.php");
    exit;
}

$data = $_SESSION["data"];


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa</title>
    <link rel="stylesheet" href="../styles/dashboardSiswa.css">
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <h2>Profil Anda</h2>
            <img src="../img/<?= $data -> gambar ?>" alt="Foto Profil" class="profile-photo">
            <h1 class="profile-name"><?= $data -> nama ?></h1>
        </div>
        
        <div class="profile-body">
            <div class="info-section">
                <div class="info-label">NISN</div>
                <div class="info-value"><?= $data -> nisn ?></div>
            </div>
            
            <div class="info-section">
                <div class="info-label">NIK</div>
                <div class="info-value"><?= $data -> nik ?></div>
            </div>

            <div class="info-section">
                <div class="info-label">DITERIMA DI:</div>
                <div class="info-value"><?= $data -> diterima_di ?></div>
            </div>
            
            <div class="grade-section">
                <div class="grade-label">Nilai Rata-Rata</div>
                <div class="grade-value"><?= $data -> nilairatarata ?></div>
                <div class="grade-max">dari 100</div>
            </div>

            <button class="logout-btn" onclick="handleLogout()">Logout</button>

            <p style="font-style: italic; color: grey; text-align: center; margin-top: 20px;">atau</p>

            <p  style="text-align: center; margin-top: 20px;"><a href="GantiPassword.php">Ganti Password</a></p>
        </div>
    </div>

    <script>
        function handleLogout() {
            if (confirm('Yakin mau logout?')) {
                alert('Logout berhasil!');
                document.location.href = 'logout/logoutSiswa.php';
            }
        }
    </script>
</body>
</html>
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

if (isset($_POST["register"])) {
    if (registerAdmin($_POST) > 0) {
        echo "
        <script>
        alert('Admin baru berhasil ditambahkan!')
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Admin baru gagal ditambahkan!')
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
    <title>Registrasi Admin - PPDB 2025</title>
    <link rel="stylesheet" href="../../styles/registerAdmin.css">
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
            <li><a href="inputnilai.php" data-tab="input-nilai"><span class="icon">✏️</span> Input
                    Nilai</a></li>
            <li><a href="leaderboardAdmin.php" data-tab="leaderboard"><span class="icon">🏆</span> Leaderboard</a></li>
            <li><a href="datasiswa.php" data-tab="data-siswa"><span class="icon">👥</span> Data Pendaftar</a></li>
            <li><a href="register.php" class="active"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <div class="register-container">
        <div class="register-header">
            <h1 class="register-title">Registrasi Admin Baru</h1>
            <p class="register-subtitle">Tambahkan Admin Baru Untuk Mengakses Halaman Admin</p>
        </div>

        <form id="registerForm" action="" method="post">
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" class="form-input" placeholder="Masukkan username" name="username" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="nickname">Nickname</label>
                <input type="text" id="nickname" class="form-input" placeholder="Masukkan nickname" name="nickname" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" class="form-input" placeholder="Masukkan password" name="password" required>
                <p class="password-hint">Minimal 8 karakter</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirmPassword">Konfirmasi Password</label>
                <input type="password" id="confirmPassword" class="form-input" placeholder="Masukkan ulang password" name="passwordConfirmation"
                    required>
            </div>

            <button type="submit" name="register" class="submit-btn">Daftar Sekarang</button>
        </form>
    </div>

    <script>
            const username = document.getElementById('username').value;
            const nickname = document.getElementById('nickname').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorMessage = document.getElementById('errorMessage');

            // Validasi password
            if (password.length < 8) {
                alert('Password minimal 8 karakter!');
                return;
            }

            document.getElementById('confirmPassword').addEventListener('input', function () {
                document.getElementById('errorMessage').style.display = 'none';
            });
    </script>
</body>

</html>
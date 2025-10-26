<?php 
session_start();
require '../functions/functions.php';

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: index.php");
    exit;
}

if (isset($_SESSION["login"]) || isset($_SESSION["data"])) {
    header("Location: dashboardSiswa.php");
    exit;
}

if (isset($_POST["login"])) {
    $affected = loginSiswa($_POST);
    if (!$affected) {
        echo "
        <script>
        alert('Login gagal')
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
    <title>Login Siswa - PPDB 2025</title>
    <link rel="stylesheet" href="../styles/loginsiswa.css">
</head>
<body>
    <!-- Back to Home Button -->
    <div class="back-home">
        <a href="index.php">
            <span>←</span> Kembali ke Beranda
        </a>
    </div>

    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <div class="icon">🎓</div>
            <h1>Login Siswa</h1>
            <p>PPDB SMK Negeri 1 - 2025</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <!-- Info Box -->
            <div class="info-box">
                <strong>ℹ️ Info:</strong> Gunakan NISN dan password yang telah Anda daftarkan untuk login.
            </div>

            <!-- Error Message -->
            <div class="error-message" id="errorMessage">
                NISN atau password salah!
            </div>

            <!-- Success Message -->
            <div class="success-message" id="successMessage">
                Login berhasil! Mengalihkan...
            </div>

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="">
                <div class="form-group">
                    <label for="nisn">NISN</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            id="nisn" 
                            name="nisn" 
                            placeholder="Masukkan 10 digit NISN" 
                            maxlength="10"
                            required
                            autocomplete="off">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password" 
                            required>
                        <span class="password-toggle" id="togglePassword">👁️</span>
                    </div>
                </div>

                <button type="submit" class="btn-login" name="login">
                    🚀 Login
                </button>
            </form>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.textContent = type === 'password' ? '👁️' : '🙈';
        });

        // NISN Input - Only Numbers
        const nisnInput = document.getElementById('nisn');
        nisnInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
</body>
</html>
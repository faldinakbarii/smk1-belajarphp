<?php 
session_start();
require '../../functions/functions.php';

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: ../index.php");
    exit;
}

if (isset($_SESSION["login"]) || isset($_SESSION["data"])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["login"])) {
    $affected = loginAdmin($_POST);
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
    <title>Login Admin - PPDB 2025</title>
    <link rel="stylesheet" href="../../styles/loginadmin.css">
</head>
<body>
    <!-- Back to Home Button -->
    <div class="back-home">
        <a href="../">
            <span>←</span> Kembali ke Beranda
        </a>
    </div>

    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <div class="icon">🎓</div>
            <h1>Login Admin</h1>
            <p>PPDB SMK Negeri 1 - 2025</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <!-- Info Box -->
            <div class="info-box">
                <strong>ℹ️ Info:</strong> Gunakan Username dan password yang valid untuk login.
            </div>

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="">
                <div class="form-group">
                    <label for="nisn">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text"  
                            name="username" 
                            placeholder="Masukkan username" 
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
    </script>
</body>
</html>
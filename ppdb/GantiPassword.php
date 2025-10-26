<?php 
session_start();
require '../functions/functions.php';

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION["ChangePassword"])) {
    header("Location: VerifikasiPassword.php");
    exit;
}

if (isset($_POST["login"])) {
    if (GantiPassword($_POST) < 1) {
        echo "
        <script>
        alert('Ganti password gagal!')
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Ganti password berhasil!')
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
        <a href="logout/logoutGantiPassword.php">
            <span>←</span> Kembali ke Beranda
        </a>
    </div>

    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <div class="icon">🎓</div>
            <h1>Ganti Password
            </h1>
            <p>(<?= $_SESSION["data"] -> nama ?>)</p>
            <p>PPDB SMK Negeri 1 - 2025</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <!-- Info Box -->
            <div class="info-box">
                <strong>ℹ️ Info:</strong> Masukkan password Anda yang baru.
            </div>

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="">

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

                <div class="form-group">
                    <label for="password">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="passwordConfirmation" 
                            placeholder="Masukkan password" 
                            required>
                        <span class="password-toggle" id="togglePassword">👁️</span>
                    </div>
                </div>

                <button type="submit" class="btn-login" name="login">
                    🚀 Ganti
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


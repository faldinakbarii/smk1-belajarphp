<?php 
session_start();
require '../functions/functions.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST["posting"])) {
    if (TambahGaleri($_POST) > 0) {
        echo "
        <script>
        alert('Postingan berhasil ditambahkan!')
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Postingan gagal ditambahkan!')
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
    <title>Buat Postingan Galeri</title>
    <link rel="stylesheet" href="../styles/TambahGaleri.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-button">
            ← Kembali ke Beranda
        </a>

        <div class="form-card">
            <div class="form-header">
                <h1>📸 Buat Postingan Galeri</h1>
                <p>Bagikan momen terbaik Anda</p>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Judul</label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        placeholder="Masukkan judul postingan..."
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        placeholder="Ceritakan tentang foto ini..."
                        required
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="description">Uploader</label>
                    <input
                        type="text"
                        id="description" 
                        name="uploader" 
                        placeholder="Siapa yang memosting ini..?"
                        required
                    ></input>
                </div>

                <div class="form-group">
                    <label>Foto</label>
                    <div class="file-upload-wrapper">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Pilih foto untuk diupload</div>
                        <div class="upload-hint">Format: JPG, PNG, GIF (Maks. 5MB)</div>
                        <input 
                            type="file" 
                            id="photo" 
                            name="foto" 
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="submit-button" name="posting">
                    ✓ Posting Sekarang
                </button>
            </form>
        </div>
    </div>
</body>
</html>
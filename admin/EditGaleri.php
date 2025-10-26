<?php 
session_start();
require '../functions/functions.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["idntfr"];

if (!isset($id)) {
    header("Location: index.php");
    exit;
}

$hasil = shows("SELECT * FROM postingan WHERE id = '$id'")[0];

if (isset($_POST["edit"])) {
    if (EditGaleri($_POST) > 0) {
        echo "
        <script>
        alert('Postingan berhasil diedit!')
        document.location.href = 'index.php'
        </script>
        ";
    } else {
        echo "
        <script>
        alert('Postingan gagal diedit!')
        document.location.href = 'index.php'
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
    <title>Edit Postingan Galeri</title>
    <link rel="stylesheet" href="../styles/TambahGaleri.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-button">
            ← Kembali ke Beranda
        </a>

        <div class="form-card">
            <div class="form-header">
                <h1>📸 Edit Postingan Galeri</h1>
                <p>Bagikan momen terbaik Anda</p>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $hasil -> id ?>">
                <input type="hidden" name="fotolama" value="<?= $hasil -> foto ?>">
                <div class="form-group">
                    <label for="title">Judul</label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        placeholder="Masukkan judul postingan..."
                        value="<?= $hasil -> judul ?>"
                        
                    >
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        placeholder="Ceritakan tentang foto ini..."
                        
                    >
                    <?= $hasil -> deskripsi ?>
                </textarea>
                </div>

                <div class="form-group">
                    <label for="description">Uploader</label>
                    <input
                        type="text"
                        id="description" 
                        name="uploader" 
                        placeholder="Siapa yang memosting ini..?"
                        value="<?= $hasil -> uploader ?>"
                        
                    ></input>
                </div>

                <div class="form-group">
                    <label>Foto</label>
                    <img src="../img/<?= $hasil -> foto ?>" style="width: 400px; margin-bottom: 20px;">
                    <div class="file-upload-wrapper">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Pilih foto untuk diupload</div>
                        <div class="upload-hint">Format: JPG, PNG, GIF (Maks. 5MB)</div>
                        <input 
                            type="file" 
                            id="photo" 
                            name="foto" 
                        >
                    </div>
                </div>

                <button type="submit" class="submit-button" name="edit">
                    ✓ Posting Sekarang
                </button>
            </form>
        </div>
    </div>
</body>
</html>
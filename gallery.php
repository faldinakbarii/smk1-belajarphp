<?php 
session_start();
require 'functions/functions.php';
date_default_timezone_set('Asia/Jakarta');

$id = $_GET["postidntfr"];

if (!isset($id)) {
    header("Location: index.php");
    exit;
}


$hasil = shows("SELECT * FROM postingan WHERE id = '$id'")[0];

?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestasi Gemilang - SMK Negeri 1</title>
    <link rel="stylesheet" href="styles/articel.css">
</head>
<body>
    <!-- Back Button -->
    <div class="back-button">
        <a href="index.php">← Kembali</a>
    </div>

    <!-- Article Container -->
    <div class="article-container">
        <!-- Article Image -->
        <div class="article-image">
            <img src="img/<?= $hasil -> foto ?>" alt="Judul Artikel">
        </div>

        <!-- Article Header -->
        <div class="article-header">
            <div class="article-meta">
                <?= $hasil -> date ?> | <?= $hasil -> uploader ?>
            </div>
            <h1 class="article-title">
                <?= $hasil -> judul ?>
            </h1>
        </div>

        <!-- Article Content -->
        <div class="article-content">
            <p>
                <?= $hasil -> deskripsi ?>
            </p>
        </div>
    </div>
</body>
</html>
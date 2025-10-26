<?php 
session_start();
session_destroy();
session_abort();
require 'functions/functions.php';

$_SESSION = [];


$hasil = shows("SELECT * FROM postingan WHERE visibility = '1' ");


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Negeri 1 - Mencetak Generasi Unggul</title>
    <link rel="stylesheet" href="styles/index.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">🎓 SMK Negeri 1 Adan-Adan</div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#programs">Program Keahlian</a></li>
                <li><a href="#facilities">Fasilitas</a></li>
                <li><a href="#gallery">Galeri</a></li>
                <li><a href="#testimonials">Testimoni</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
            <div class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Selamat Datang di SMK Negeri 1 Adan-Adan</h1>
            <p>Mencetak Generasi Unggul, Berkarakter, dan Siap Bersaing di Era Digital</p>
            <div class="cta-buttons">
                <a href="ppdb/" class="btn-primary">📝 Daftar Sekarang</a>
                <a href="#programs" class="btn-secondary">🔍 Jelajahi Program</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number">2500+</div>
                <div class="stat-label">Siswa Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">150+</div>
                <div class="stat-label">Tenaga Pendidik</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">95%</div>
                <div class="stat-label">Tingkat Kelulusan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">80%</div>
                <div class="stat-label">Terserap Industri</div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs" id="programs">
        <h2 class="section-title">Program Keahlian</h2>
        <p class="section-subtitle">Pilih jurusan yang sesuai dengan minat dan bakatmu</p>

        <div class="programs-grid">
            <div class="program-card">
                <div class="program-icon">💻</div>
                <div class="program-content">
                    <h3>Teknik Komputer & Jaringan</h3>
                    <p>Menguasai instalasi, konfigurasi, dan troubleshooting jaringan komputer serta maintenance
                        hardware.</p>
                </div>
            </div>

            <div class="program-card">
                <div class="program-icon">📱</div>
                <div class="program-content">
                    <h3>Rekayasa Perangkat Lunak</h3>
                    <p>Belajar membuat aplikasi mobile dan web dengan teknologi terkini seperti React, Flutter, dan
                        Node.js.</p>
                </div>
            </div>

            <div class="program-card">
                <div class="program-icon">🎨</div>
                <div class="program-content">
                    <h3>Multimedia</h3>
                    <p>Mengembangkan kreativitas dalam desain grafis, animasi, video editing, dan fotografi profesional.
                    </p>
                </div>
            </div>

            <div class="program-card">
                <div class="program-icon">💰</div>
                <div class="program-content">
                    <h3>Akuntansi & Keuangan</h3>
                    <p>Mendalami pembukuan, perpajakan, dan manajemen keuangan dengan software akuntansi modern.</p>
                </div>
            </div>

            <div class="program-card">
                <div class="program-icon">📊</div>
                <div class="program-content">
                    <h3>Otomatisasi Perkantoran</h3>
                    <p>Menguasai administrasi modern, manajemen dokumen, dan sistem informasi perkantoran.</p>
                </div>
            </div>

            <div class="program-card">
                <div class="program-icon">🛒</div>
                <div class="program-content">
                    <h3>Bisnis Digital & Pemasaran</h3>
                    <p>Belajar strategi marketing online, e-commerce, dan social media management untuk bisnis modern.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="facilities" id="facilities">
        <div class="facilities-container">
            <h2 class="section-title" style="color: white;">Fasilitas Unggulan</h2>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.9);">Didukung dengan fasilitas modern untuk
                pembelajaran optimal</p>

            <div class="facilities-grid">
                <div class="facility-item">
                    <div class="facility-icon">🖥️</div>
                    <h4>Lab Komputer Modern</h4>
                    <p>20+ lab dengan 600 unit komputer terbaru</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">📚</div>
                    <h4>Perpustakaan Digital</h4>
                    <p>10.000+ koleksi buku dan e-book</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">🏢</div>
                    <h4>Ruang Kelas AC</h4>
                    <p>Nyaman dengan teknologi smart class</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">🎬</div>
                    <h4>Studio Multimedia</h4>
                    <p>Peralatan produksi profesional</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">🏃</div>
                    <h4>Lapangan Olahraga</h4>
                    <p>Lapangan basket, futsal, dan voli</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">🍽️</div>
                    <h4>Kantin Sehat</h4>
                    <p>Menu bergizi dan terjangkau</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery" id="gallery">
        <h2 class="section-title">Galeri Kegiatan dan Berita</h2>
        <p class="section-subtitle">Dokumentasi kegiatan, berita dan prestasi siswa</p>

        <div class="gallery-grid">
            <?php foreach ($hasil as $postingan) : ?>
            <div class="gallery-item" onclick="document.location.href = 'gallery.php?postidntfr=<?= $postingan -> id ?>'">
                <img src="img/<?= $postingan -> foto ?>">
                <div class="gallery-overlay">
                    <h4><?= $postingan -> judul ?></h4>
                    <p><?= $postingan -> deskripsi ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="testimonials-container">
            <h2 class="section-title">Testimoni Alumni</h2>
            <p class="section-subtitle">Apa kata mereka tentang SMK Negeri 1</p>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="quote-icon">"</div>
                    <p class="testimonial-text">Sekolah di SMK Negeri 1 jurusan RPL adalah keputusan terbaik. Sekarang
                        saya bekerja sebagai software developer di perusahaan multinasional dengan gaji yang memuaskan.
                    </p>
                    <div class="testimonial-author">Budi Santoso</div>
                    <div class="testimonial-role">Alumni 2020 - Software Developer</div>
                </div>
                <div class="testimonial-card">
                    <div class="quote-icon">"</div>
                    <p class="testimonial-text">Fasilitas lengkap dan guru-guru yang kompeten membuat saya cepat
                        menguasai skill multimedia. Sekarang saya punya bisnis creative agency sendiri.</p>
                    <div class="testimonial-author">Siti Nurhaliza</div>
                    <div class="testimonial-role">Alumni 2019 - Creative Director</div>
                </div>
                <div class="testimonial-card">
                    <div class="quote-icon">"</div>
                    <p class="testimonial-text">Program magang industri di SMK Negeri 1 sangat membantu. Langsung
                        setelah lulus, saya diterima bekerja di perusahaan tempat magang dengan posisi yang bagus.</p>
                    <div class="testimonial-author">Ahmad Rizki</div>
                    <div class="testimonial-role">Alumni 2021 - Network Engineer</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Siap Bergabung dengan Kami?</h2>
        <p>Daftarkan dirimu sekarang dan raih masa depan gemilang bersama SMK Negeri 1!</p>
        <div class="cta-buttons">
            <a href="ppdb/" class="btn-primary">📝 Daftar PPDB 2025</a>
            <a href="#" class="btn-secondary">📞 Hubungi Kami</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="footer-container">
            <div class="footer-section">
                <h3>SMK Negeri 1</h3>
                <p>Mencetak generasi unggul yang siap bersaing di era digital dengan pendidikan berkualitas dan berbasis
                    teknologi.</p>
                <div class="social-links">
                    <a href="#" class="social-link">f</a>
                    <a href="#" class="social-link">📷</a>
                    <a href="#" class="social-link">▶️</a>
                    <a href="#" class="social-link">in</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Link Cepat</h3>
                <a href="#programs">Program Keahlian</a>
                <a href="#facilities">Fasilitas</a>
                <a href="#gallery">Galeri</a>
                <a href="#testimonials">Testimoni</a>
            </div>
            <div class="footer-section">
                <h3>Informasi</h3>
                <a href="#">Profil Sekolah</a>
                <a href="#">Visi & Misi</a>
                <a href="#">Berita & Artikel</a>
                <a href="#">Prestasi</a>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>📍 Jl. Menur No.19 
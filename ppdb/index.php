<?php
session_start();
require '../functions/functions.php';

if (isset($_SESSION["login"]) || isset($_SESSION["data"])) {
    session_destroy();
    session_abort();
    $_SESSION = [];
}

if (isset($_POST["daftar"])) {
    $affected = daftar($_POST);
    if ($affected > 0) {
        echo
            "<script>
        alert('Pendaftaran berhasil!')
        </script>
        ";
    } else {
        echo
            "<script>
        alert('Pendaftaran gagal!')
        </script>
        ";
    }
}

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;

?>

<?php if ($checkStatus == 'close') : ?>
    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Ditutup</title>
    <link rel="stylesheet" href="../styles/closed.css">
</head>
<body>
    <div class="container">
        <div class="icon">🔒</div>
        
        <h1>PPDB Telah Ditutup</h1>
        
        <div class="status">PENDAFTARAN BERAKHIR</div>
        
        <div class="message">
            <p>Terima kasih atas partisipasi Anda dalam <strong>Penerimaan Peserta Didik Baru (PPDB)</strong> tahun ini.</p>
            <p>Seluruh proses pendaftaran telah selesai dan sistem kami tidak lagi menerima pendaftaran baru.</p>
        </div>

        <div class="divider"></div>

        <div class="farewell">
            Sampai Jumpa di PPDB Berikutnya! 👋
        </div>

        <p class="next-info">
            Nantikan informasi PPDB periode selanjutnya di website resmi kami
        </p>

        <div class="info-box">
            <h3>📢 Informasi Penting</h3>
            <p><strong>✓</strong> Pengumuman hasil seleksi: Cek website resmi</p>
            <p><strong>✓</strong> Jadwal daftar ulang: Akan diinformasikan kemudian</p>
            <p><strong>✓</strong> Pertanyaan: Hubungi panitia PPDB</p>
        </div>

        <div class="social-links">
            <a href="../" class="social-btn website">🌐 Website Sekolah</a>
            <a href="https://www.instagram.com/faldinakbar_ii" target="_blank"  rel="noopener noreferrer" class="social-btn instagram">📱 Instagram</a>
        </div>
    </div>
</body>
</html>
<?php else : ?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB 2025 - SMK Negeri 1</title>
    <link rel="stylesheet" href="../styles/ppdb.css">
</head>

<body>
    <div class="back-home">
        <a href="../">
            <span>←</span> Kembali ke Beranda
        </a>
    </div>

    <div class="container">
        <div class="header">
            <h1>📚 PPDB 2025</h1>
            <p>Penerimaan Peserta Didik Baru<br>SMK Negeri 1</p>
        </div>

        <div class="content">
            <div class="info-box">
                <h3>ℹ️ Informasi Pendaftaran</h3>
                <p><strong>Periode Pendaftaran:</strong> 1 Mei - 30 Juni 2025</p>
                <p><strong>Jalur Pendaftaran:</strong> Zonasi, Prestasi, dan Afirmasi</p>
                <p>Pastikan semua data yang diisi adalah benar dan sesuai dengan dokumen resmi.</p>
            </div>

            <form id="ppdbForm" method="post" action="" enctype="multipart/form-data">
                <p> Sudah melakukan pendaftaran? <a href="login.php">Login!</a> atau lihat <a href="leaderboard.php">Papan Peringkat</a> </p>
                <br>
                <h2 style="color: #667eea; margin-bottom: 20px;">Data Calon Peserta Didik</h2>

                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="namaLengkap" name="nama" required>
                    <div class="error" id="errorNama">Nama lengkap harus diisi</div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>NISN <span class="required">*</span></label>
                        <input type="text" id="nisn" name="nisn" maxlength="10" required>
                        <div class="error" id="errorNisn">NISN harus 10 digit</div>
                    </div>

                    <div class="form-group">
                        <label>NIK <span class="required">*</span></label>
                        <input type="text" id="nik" name="nik" maxlength="16" required>
                        <div class="error" id="errorNik">NIK harus 16 digit</div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Buat Password: <span class="required">*</span></label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password: <span class="required">*</span></label>
                        <input type="password" id="passwordConfirmation" name="passwordConfirmation" required>
                    </div>

                    <div class="form-group-pw">
                        <input type="checkbox" name="show" id="showPassword">
                        <label for="showPassword">Perlihatkan Password</label>
                    </div>

                    <div class="form-group">
                        <p style="font-style: italic; color: grey;">*Password anda dienkripsi</p>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Tempat Lahir <span class="required">*</span></label>
                        <input type="text" id="tempatLahir" name="tempatLahir" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir <span class="required">*</span></label>
                        <input type="date" id="tanggalLahir" name="tanggalLahir" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin <span class="required">*</span></label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" id="lakiLaki" name="jenisKelamin" value="Laki-laki" required>
                            <label for="lakiLaki" style="margin: 0;">Laki-laki</label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" id="perempuan" name="jenisKelamin" value="Perempuan" required>
                            <label for="perempuan" style="margin: 0;">Perempuan</label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Agama <span class="required">*</span></label>
                    <select id="agama" name="agama" required>
                        <option value="">Pilih Agama</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap <span class="required">*</span></label>
                    <textarea id="alamat" name="alamat" required></textarea>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>No. Telepon <span class="required">*</span></label>
                        <input type="tel" id="noTelp" name="noTelp" required>
                    </div>

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required>
                        <div class="error" id="errorEmail">Format email tidak valid</div>
                    </div>
                </div>

                <h2 style="color: #667eea; margin: 30px 0 20px;">Data Orang Tua / Wali</h2>

                <div class="form-group">
                    <label>Nama Orang Tua / Wali <span class="required">*</span></label>
                    <input type="text" id="namaOrtu" name="namaOrtu" required>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Pekerjaan Orang Tua <span class="required">*</span></label>
                        <input type="text" id="pekerjaanOrtu" name="pekerjaanOrtu" required>
                    </div>

                    <div class="form-group">
                        <label>No. Telepon Orang Tua <span class="required">*</span></label>
                        <input type="tel" id="noTelpOrtu" name="noTelpOrtu" required>
                    </div>
                </div>

                <h2 style="color: #667eea; margin: 30px 0 20px;">Pilihan Jurusan</h2>

                <div class="form-group">
                    <label>Jurusan Pilihan 1 <span class="required">*</span></label>
                    <select id="jurusan1" name="jurusan1" required>
                        <option value="">Pilih Jurusan</option>
                        <option value="TKJ">Teknik Komputer dan Jaringan</option>
                        <option value="RPL">Rekayasa Perangkat Lunak</option>
                        <option value="MM">Multimedia</option>
                        <option value="AKL">Akuntansi dan Keuangan Lembaga</option>
                        <option value="OTKP">Otomatisasi Tata Kelola Perkantoran</option>
                        <option value="BDP">Bisnis Daring dan Pemasaran</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jurusan Pilihan 2</label>
                    <select id="jurusan2" name="jurusan2">
                        <option value="">Pilih Jurusan</option>
                        <option value="TKJ">Teknik Komputer dan Jaringan</option>
                        <option value="RPL">Rekayasa Perangkat Lunak</option>
                        <option value="MM">Multimedia</option>
                        <option value="AKL">Akuntansi dan Keuangan Lembaga</option>
                        <option value="OTKP">Otomatisasi Tata Kelola Perkantoran</option>
                        <option value="BDP">Bisnis Daring dan Pemasaran</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jalur Pendaftaran <span class="required">*</span></label>
                    <select id="jalur" name="jalur" required>
                        <option value="">Pilih Jalur</option>
                        <option value="Zonasi">Zonasi</option>
                        <option value="Prestasi">Prestasi</option>
                        <option value="Afirmasi">Afirmasi</option>
                        <option value="Perpindahan">Perpindahan Orang Tua</option>
                    </select>
                </div>

                <h2 style="color: #667eea; margin: 30px 0 20px;">Upload Dokumen</h2>

                <div class="form-group">
                    <label>Foto Pas 3x4 <span class="required">*</span></label>
                    <div class="file-upload" id="fotoUpload">
                        <input type="file" id="foto" name="foto" required>
                        <p style="font-size: 0.85em; color: #666;">Format: JPG, PNG (Max 2MB)</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" id="pernyataan" name="pernyataan" required
                            style="width: auto; margin-right: 8px;">
                        Saya menyatakan bahwa data yang saya isikan adalah benar dan dapat dipertanggungjawabkan <span
                            class="required">*</span>
                    </label>
                </div>
                <button type="submit" class="btn" name="daftar">🚀 Daftar Sekarang</button>

            </form>
        </div>
    </div>

    <script>
        const password = document.getElementById('password');
        const passwordConfirmation = document.getElementById('passwordConfirmation');
        const checkbox = document.getElementById('showPassword');

        checkbox.addEventListener('change', () => {
            password.type = checkbox.checked ? 'text' : 'password';
            passwordConfirmation.type = checkbox.checked ? 'text' : 'password';
        });

        const nisnInput = document.getElementById('nisn');
        nisnInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
</body>

</html>

<?php endif; ?>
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

$pendaftar = shows("SELECT COUNT(*) AS total FROM siswa")[0];
$tertinggi = shows("SELECT nilairatarata FROM siswa ORDER BY nilairatarata DESC LIMIT 1")[0];
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Input Nilai PPDB</title>
    <link rel="stylesheet" href="../../styles/ppdbadmin.css">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="font-size: 3em;">🎓</div>
            <h2>Admin PPDB</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" data-tab="dashboard"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="inputnilai.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Nilai</a></li>
            <li><a href="leaderboardAdmin.php" data-tab="leaderboard"><span class="icon">🏆</span> Leaderboard</a></li>
            <li><a href="datasiswa.php" data-tab="data-siswa"><span class="icon">👥</span> Data Pendaftar</a></li>
            <li><a href="register.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1>Admin Panel - PPDB 2025</h1>
            <div class="admin-info">
                <div class="admin-avatar">A</div>
                <div>
                    <div class="admin-name"><?= $_SESSION["data"][0] -> nickname ?></div>
                    <div style="font-size: 0.85em; color: #666;">Administrator</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Tab -->
        <div class="tab-content active" id="dashboard">
            <!-- Stats Cards -->
            <div class="cards-container">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>Total Pendaftar</h3>
                        <div class="number" id="totalPendaftar"><?= $pendaftar -> total ?></div>
                    </div>
                    <div class="stat-icon">👥</div>
                </div>
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>Tertinggi</h3>
                        <div class="number" id="nilaiTertinggi"><?= $tertinggi -> nilairatarata ?></div>
                    </div>
                    <div class="stat-icon">🏆</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="content-card">
                <h2>Quick Actions</h2>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="inputnilai.php"><button class="btn btn-primary">➕ Input Nilai Baru</button></a>
                    <button class="btn btn-success" onclick="switchTab('leaderboardAdmin.php')">🏆 Lihat Leaderboard</button>
                    <button class="btn btn-warning" onclick="exportData()">📥 Export Data</button>
                </div>
            </div>
        </div>

        <!-- Input Nilai Tab -->
        <div class="tab-content" id="input-nilai">
            <div class="content-card">
                <h2>📝 Input Nilai Siswa</h2>

                <form id="formInputNilai">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>NISN</label>
                            <input type="text" id="nisn" maxlength="10" required placeholder="Masukkan NISN">
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" id="namaLengkap" required placeholder="Masukkan nama lengkap">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label>Sekolah Asal</label>
                            <input type="text" id="sekolahAsal" required placeholder="Nama sekolah asal">
                        </div>
                        <div class="form-group">
                            <label>Jurusan Pilihan</label>
                            <select id="jurusanPilihan" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="TKJ">Teknik Komputer dan Jaringan</option>
                                <option value="RPL">Rekayasa Perangkat Lunak</option>
                                <option value="MM">Multimedia</option>
                                <option value="AKL">Akuntansi dan Keuangan Lembaga</option>
                                <option value="OTKP">Otomatisasi Tata Kelola Perkantoran</option>
                                <option value="BDP">Bisnis Daring dan Pemasaran</option>
                            </select>
                        </div>
                    </div>

                    <h3 style="margin: 30px 0 20px; color: #667eea;">Nilai Rapor Semester 1-5</h3>

                    <div class="nilai-inputs">
                        <div class="nilai-input">
                            <label>Matematika</label>
                            <input type="number" id="nilaiMtk" min="0" max="100" step="0.01" required
                                placeholder="0-100">
                        </div>
                        <div class="nilai-input">
                            <label>Bahasa Indonesia</label>
                            <input type="number" id="nilaiBind" min="0" max="100" step="0.01" required
                                placeholder="0-100">
                        </div>
                        <div class="nilai-input">
                            <label>Bahasa Inggris</label>
                            <input type="number" id="nilaiBing" min="0" max="100" step="0.01" required
                                placeholder="0-100">
                        </div>
                        <div class="nilai-input">
                            <label>IPA</label>
                            <input type="number" id="nilaiIpa" min="0" max="100" step="0.01" required
                                placeholder="0-100">
                        </div>
                    </div>

                    <div style="margin-top: 30px; padding: 20px; background: #f8f9ff; border-radius: 10px;">
                        <h4 style="color: #333; margin-bottom: 10px;">Rata-rata Nilai</h4>
                        <div style="font-size: 2em; font-weight: bold; color: #667eea;" id="rataRataPreview">0.00</div>
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressPreview" style="width: 0%"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 15px;">
                        💾 Simpan Data Nilai
                    </button>
                </form>
            </div>
        </div>

        <!-- Leaderboard Tab -->
        <div class="tab-content" id="leaderboard">
            <div class="content-card">
                <h2>🏆 Leaderboard Nilai PPDB 2025</h2>

                <div class="filter-section">
                    <select id="filterJurusan" onchange="filterLeaderboard()">
                        <option value="">Semua Jurusan</option>
                        <option value="TKJ">TKJ</option>
                        <option value="RPL">RPL</option>
                        <option value="MM">Multimedia</option>
                        <option value="AKL">Akuntansi</option>
                        <option value="OTKP">OTKP</option>
                        <option value="BDP">BDP</option>
                    </select>
                    <button class="btn btn-primary" onclick="refreshLeaderboard()">🔄 Refresh</button>
                </div>

                <div class="search-box">
                    <input type="text" id="searchLeaderboard" placeholder="🔍 Cari nama siswa atau NISN..."
                        onkeyup="searchLeaderboard()">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Sekolah Asal</th>
                                <th>Jurusan</th>
                                <th>Rata-rata</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="leaderboardTable">
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #666;">
                                    Belum ada data nilai
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Data Siswa Tab -->
        <div class="tab-content" id="data-siswa">
            <div class="content-card">
                <h2>👥 Data Siswa Pendaftar</h2>

                <div class="search-box">
                    <input type="text" id="searchSiswa" placeholder="🔍 Cari data siswa..." onkeyup="searchSiswa()">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Sekolah Asal</th>
                                <th>Jurusan</th>
                                <th>Status Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="dataSiswaTable">
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #666;">
                                    Belum ada data siswa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        function switchTab(page) {
            document.location.href = page;
        }
    </script>

</body>

</html>
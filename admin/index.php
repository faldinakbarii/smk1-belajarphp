<?php
session_start();
require '../functions/functions.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$totalsiswa = shows("SELECT COUNT(*) AS totalsiswa FROM murid");
$totalGuru = shows("SELECT COUNT(*) AS totalguru FROM gurukaryawan");
$totalPost = shows("SELECT COUNT(*) AS totalpost FROM postingan");

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0]->status;

if ($checkStatus == 'open') {
    if (isset($_POST["UbahStatus"])) {
        mysqli_query($conn, "UPDATE ppdbstatus SET status = 'close'");
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
} else {
    if (isset($_POST["UbahStatus"])) {
        mysqli_query($conn, "UPDATE ppdbstatus SET status = 'open'");
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

$JumlahDataSatuHalaman = 5;
$JumlahData = count(shows("SELECT * FROM postingan"));
$JumlahHalaman = ceil($JumlahData / $JumlahDataSatuHalaman);
$HalamanAktif = (isset($_GET["page"])) ? $_GET["page"] : 1;
$Index = ($HalamanAktif * $JumlahDataSatuHalaman) - $JumlahDataSatuHalaman;

$hasil = shows("SELECT * FROM postingan ORDER BY id DESC LIMIT $Index, $JumlahDataSatuHalaman");
$checkVisibility = shows("SELECT visibility FROM postingan");


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SMK 1</title>
    <link rel="stylesheet" href="../styles/ppdbadmin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="font-size: 3em;">🎓</div>
            <h2>Admin SMK 1</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" data-tab="dashboard"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="InputDataGuru.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Data
                    Guru/Karyawan</a></li>
            <li><a href="InputDataSiswa.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Data
                    Siswa/Murid</a></li>
            <li><a href="DataGuru.php" data-tab="leaderboard"><span class="icon">👥</span> Data Guru/Karyawan</a></li>
            <li><a href="DataSiswa.php" data-tab="data-siswa"><span class="icon">👥</span> Data Siswa</a></li>
            <li><a href="RegistrasiAdminGeneral.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../ppdb/logout/logoutAdminGeneral.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1>Admin Panel - SMK 1</h1>
            <div class="right-side">
                <div class="status-ppdb">
                    <h4>Status PPDB:</h4>
                    <p><?= strtoupper($checkStatus) ?></p>
                </div>
                <form class="toggle-ppdb" method="post" action="">
                    <?php if ($checkStatus == 'open'): ?>
                        <button name="UbahStatus" onclick="return confirm('Apakah anda yakin ingin menutup PPDB?')">Tutup
                            PPDB</button>
                    <?php else: ?>
                        <button name="UbahStatus" onclick="return confirm('Apakah anda yakin ingin membuka PPDB?')">Buka
                            PPDB</button>
                    <?php endif; ?>
                </form>
                <div class="admin-info">
                    <div class="admin-avatar">A</div>
                    <div>
                        <div class="admin-name"><?= $_SESSION["nickname"]; ?></div>
                        <div style="font-size: 0.85em; color: #666;">Administrator</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Tab -->
        <div class="tab-content active" id="dashboard">
            <!-- Stats Cards -->
            <div class="cards-container">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3>Total Guru/Karyawan</h3>
                        <div class="number" id="totalPendaftar"><?= $totalGuru[0]->totalguru ?></div>
                    </div>
                    <div class="stat-icon">👥</div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <h3>Total Galeri/Postingan</h3>
                        <div class="number" id="totalPendaftar"><?= $totalPost[0]->totalpost ?></div>
                    </div>
                    <div class="stat-icon">📜</div>
                </div>

                <div class="stat-card">
                    <div class="stat-info">
                        <h3>Total Siswa</h3>
                        <div class="number" id="nilaiTertinggi"><?= $totalsiswa[0]->totalsiswa ?></div>
                    </div>
                    <div class="stat-icon">👥</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="content-card">
                <h2>Quick Actions</h2>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="TambahGaleri.php"><button class="btn btn-primary">➕ Tambah Galeri Baru</button></a> 
                    <button class="btn btn-warning" onclick="exportData()">📥 Export Data</button>
                </div>
            </div>

            <div class="content-card">
                <h2>Semua Postingan</h2>
                <?php foreach ($hasil as $postingan): ?>
                    <div class="activity-timeline">
                        <div class="activity-item type-input">
                            <div class="activity-content">
                                <div class="activity-header">
                                    <div class="activity-title"><?= $postingan->judul ?></div>
                                    <div class="activity-time"> <?= $postingan -> date ?>
                                    </div>
                                </div>                                              
                                <div class="activity-description">
                                    <p><?= $postingan->deskripsi ?></p>
                                </div>
                                <span class="activity-badge badge-input"> <?php if ($postingan->visibility == 1) {
                                    echo "Ditampilkan";
                                } else {
                                    echo "Disembunyikan";
                                } ?> </span>
                                <div class="actions">
                                    <a href="EditGaleri.php?idntfr=<?= $postingan -> id ?>"><i class="fa-regular fa-pen-to-square fa-xl" style="color: #74C0FC;"></i></a>
                                    <?php if ($postingan->visibility == 0): ?>
                                        <a href="EditStatus.php?stvis=1&id=<?= $postingan->id ?>"><i class="fa-regular fa-eye fa-xl" style="color: #FFD43B;"></i></a>
                                    <?php else: ?>
                                        <a href="EditStatus.php?stvis=0&id=<?= $postingan->id ?>"><i class="fa-regular fa-eye-slash fa-xl" style="color: #FFD43B;"></i></a>
                                    <?php endif; ?>
                                    <a href="HapusPostingan.php?id=<?= $postingan->id ?>" onclick="return confirm('Apakah anda yakin ingin menghapus permanen postingan ini?')"><i class="fa-solid fa-trash fa-xl" style="color: #f70820;"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="pagination"
                    style="display: flex; justify-content: center; align-items: center; margin: 10px; gap: 20px;">
                    <?php if ($HalamanAktif > 1): ?>
                        <a href="?page=<?= $HalamanAktif - 1 ?>">
                            <<<< /a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $JumlahHalaman; $i++): ?>
                                <?php if ($i == $HalamanAktif): ?>
                                    <a href="?page=<?= $i ?>" style="color: red;"><?= $i ?></a>
                                <?php else: ?>
                                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($HalamanAktif < $JumlahHalaman): ?>
                                <a href="?page=<?= $HalamanAktif + 1 ?>">>>></a>
                            <?php endif; ?>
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
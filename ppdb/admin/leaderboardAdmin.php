<?php
session_start();
require '../../functions/functions.php';

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: ../index.php");
    exit;
}

$kuota = 42;
$jurusan_list = [
    "RPL",
    "TKJ",
    "MM",
    "AKL",
    "OTKP",
    "BDP"
];

mysqli_query($conn, "UPDATE siswa SET diterima_di = NULL");

$nilaitertinggi = shows("SELECT * FROM siswa ORDER BY nilairatarata DESC");

foreach ($nilaitertinggi as $hasil) {
    $id = $hasil->id;
    $jurusan1 = $hasil->jurusan1;
    $total1 = shows("SELECT COUNT(*) AS total FROM siswa WHERE diterima_di = '$jurusan1'")[0]->total;

    if ($total1 < $kuota) {
        mysqli_query($conn, "UPDATE siswa SET diterima_di = '$jurusan1' WHERE id = '$id'");
    } else {
        $jurusan2 = $hasil->jurusan2;
        $total2 = shows("SELECT COUNT(*) AS total FROM siswa WHERE diterima_di = '$jurusan2'")[0]->total;

        if ($total2 < $kuota) {
            mysqli_query($conn, "UPDATE siswa SET diterima_di = '$jurusan2' WHERE id = '$id'");
        } else {
            mysqli_query($conn, "UPDATE siswa SET diterima_di = 'TIDAK DITERIMA' WHERE id = '$id'");
        }
    }
}


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard per Jurusan</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="../../styles/leaderboard.css">
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="font-size: 3em;">🎓</div>
            <h2>Admin PPDB</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" data-tab="dashboard"><span class="icon">📊</span> Dashboard</a></li>
            <li><a href="inputnilai.php" data-tab="input-nilai"><span class="icon">✏️</span> Input Nilai</a></li>
            <li><a href="leaderboardAdmin.php" class="active" data-tab="leaderboard"><span class="icon">🏆</span> Leaderboard</a></li>
            <li><a href="datasiswa.php" data-tab="data-siswa"><span class="icon">👥</span>Data Pendaftar</a></li>
            <li><a href="register.php"><span class="icon">⚙️</span> Registrasi Admin</a></li>
            <li><a href="../logout/logoutAdmin.php"><span class="icon">🚪</span> Logout</a></li>
        </ul>
    </div>

    <div class="container">
        <div class="header">
            <h1>🏆 Leaderboard Siswa</h1>
            <p>Ranking berdasarkan Nilai Rata-rata</p>
            <div class="filterSection">
            <label for="jurusan">Pilih Jurusan:</label>
            <select id="jurusan">
                <option value="">Semua</option>
                <option value="RPL">RPL</option>
                <option value="TKJ">TKJ</option>
                <option value="DKV">DKV</option>
                <option value="MM">MM</option>
                <option value="AKL">AKL</option>
                <option value="OTKP">OTKP</option>
            </select>
        </div>

        </div>
        

        <table>
            <thead class="leaderboard">
                <tr>
                    <td>Rank</td>
                    <td>Nama</td>
                    <td>NISN</td>
                    <td>Jurusan</td>
                    <td>Rata-rata</td>
                </tr>
            </thead>
            <tbody id="data-leaderboard"></tbody>
        </table>
    </div>

    <script>
        function loadLeaderboard(jurusan = '') {
            $.ajax({
                url: "../leaderboard_data.php",
                type: "GET",
                data: { jurusan: jurusan },
                success: function (data) {
                    $("#data-leaderboard").html(data);
                }
            });
        }

        // Load semua data pertama kali
        loadLeaderboard();

        // Filter live berdasarkan jurusan
        $("#jurusan").on("change", function () {
            let jurusan = $(this).val();
            loadLeaderboard(jurusan);
        });
    </script>

</body>

</html>
<?php
session_start();
require '../functions/functions.php';

$checkStatus = shows("SELECT status FROM ppdbstatus WHERE id = 1")[0] -> status;
if ($checkStatus == 'close') {
    header("Location: index.php");
    exit;
}

$jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

if ($jurusan != '') {
    $query = "SELECT * FROM siswa WHERE diterima_di = '$jurusan' ORDER BY nilairatarata DESC";
} else {
    $query = "SELECT * FROM siswa ORDER BY nilairatarata DESC";
}

$result = mysqli_query($conn, $query);
$rank = 1;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "
        <tr>
            <td>{$rank}</td>
            <td>{$row['nama']}</td>
            <td>{$row['nisn']}</td>
            <td>{$row['jurusan1']}</td>
            <td>{$row['nilairatarata']}</td>
        </tr>";
        $rank++;
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}
?>

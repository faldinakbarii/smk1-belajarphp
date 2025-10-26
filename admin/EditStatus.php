<?php 
session_start();
require '../functions/functions.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}


$visibilitystatus = $_GET["stvis"];
$id = $_GET["id"];

if (!isset($id) || !isset($id)) {
    header("Location: index.php");
    exit;
}

mysqli_query($conn, "UPDATE postingan SET visibility = '$visibilitystatus' WHERE id = '$id'");

if (mysqli_affected_rows($conn) > 0) {
    echo "
        <script>
        alert('Status postingan berhasil diubah!')
        document.location.href = 'index.php'
        </script>
    ";
} else {
    echo "<script>
        alert('Status postingan gagal diubah!')
        document.location.href = 'index.php'
    </script>
    ";
}


?>
<?php 
session_start();
require '../functions/functions.php';

$id = $_GET["id"];

if (!isset($id)) {
    header("Location: index.php");
    exit;
}

mysqli_query($conn, "DELETE FROM postingan WHERE id = '$id'");

if (mysqli_affected_rows($conn) > 0) {
    echo "
        <script>
        alert('Postingan berhasil dihapus!')
        document.location.href = 'index.php'
        </script>
    ";
} else {
    echo "<script>
        alert('Postingan gagal dihapus!')
        document.location.href = 'index.php'
    </script>
    ";
}


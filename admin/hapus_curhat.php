<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "RuangPulih";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}

$id_curhat = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_curhat > 0) {
    $hapus = mysqli_query($conn, "DELETE FROM curhat WHERE id_curhat = '$id_curhat'");
    
    if ($hapus) {
        echo "<script>
            alert('Curhat berhasil dihapus! 🗑️');
            window.location = 'kelola_curhat.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus curhat!');
            window.location = 'kelola_curhat.php';
        </script>";
    }
} else {
    header("Location: kelola_curhat.php");
    exit;
}
?>
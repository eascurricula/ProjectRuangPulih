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

$id_skrining = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_skrining > 0) {
    $hapus = mysqli_query($conn, "DELETE FROM skrining WHERE id_skrining = '$id_skrining'");
    
    if ($hapus) {
        echo "<script>
            alert('Data skrining berhasil dihapus! 🗑️');
            window.location = 'kelola_skrining.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data skrining!');
            window.location = 'kelola_skrining.php';
        </script>";
    }
} else {
    header("Location: kelola_skrining.php");
    exit;
}
?>
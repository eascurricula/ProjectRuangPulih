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

$id_mood = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_mood > 0) {
    $hapus = mysqli_query($conn, "DELETE FROM mood_tracker WHERE id_mood = '$id_mood'");
    
    if ($hapus) {
        echo "<script>
            alert('Data mood berhasil dihapus! 🗑️');
            window.location = 'kelola_mood.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data mood!');
            window.location = 'kelola_mood.php';
        </script>";
    }
} else {
    header("Location: kelola_mood.php");
    exit;
}
?>
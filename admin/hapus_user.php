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

$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_user > 0 && $id_user != $_SESSION['id_user']) {
    $hapus = mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id_user'");
    
    if ($hapus) {
        echo "<script>
            alert('User berhasil dihapus! 🗑️');
            window.location = 'kelola_users.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus user!');
            window.location = 'kelola_users.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Tidak dapat menghapus user ini!');
        window.location = 'kelola_users.php';
    </script>";
}
?>
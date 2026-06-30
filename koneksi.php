<?php
$host = "sql112.byetcluster.com";
$user = "if0_42299074";
$pass = "Jagung1004";
$db   = "if0_42299074_ruangpulih";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}
?>
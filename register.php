<?php
session_start();
include "koneksi.php";

if (isset($_POST['register'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script> alert ('Email Sudah Terdaftar'); </script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$password')");

        if ($query) {
            echo "<script>
            alert ('Register Berhasil');
            window.location = 'login.php';
            </script>";
        } else {
            echo "<script>
            alert ('Register Gagal');
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Ruang Pulih</title>
    <link rel="stylesheet" href="main.css">
</head>

<body>
    <div class="glass register-box">
        <span class="logo">🧚</span>
        <h2>Buat Akun Ruang Pulih</h2>
        <p class="subtitle">Mulai perjalananmu bersama kami! 🌱</p>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
            </div>
            <button type="submit" name="register" class="btn btn-sage btn-register">Daftar</button>
        </form>

        <div class="login-link">
            <a href="login.php">Sudah punya akun? Login</a>
        </div>
    </div>

    <script src="app.js"></script>
</body>

</html>
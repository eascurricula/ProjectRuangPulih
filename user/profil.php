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

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != "user") {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama']);
    $email_baru = mysqli_real_escape_string($conn, $_POST['email']);

    $cek_email = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email_baru' AND id_user != '$id_user'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah digunakan oleh user lain!');</script>";
    } else {
        $update = mysqli_query($conn, "UPDATE users SET nama = '$nama_baru', email = '$email_baru' WHERE id_user = '$id_user'");
        if ($update) {
            $_SESSION['nama'] = $nama_baru;
            echo "<script>
                alert('Profil berhasil diperbarui! ✅');
                window.location = 'profil.php';
            </script>";
        } else {
            echo "<script>alert('Gagal update profil: " . mysqli_error($conn) . "');</script>";
        }
    }
}

if (isset($_POST['ganti_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];
   
    $cek = mysqli_query($conn, "SELECT password FROM users WHERE id_user = '$id_user'");
    $data = mysqli_fetch_assoc($cek);
    
    if (!password_verify($password_lama, $data['password'])) {
        echo "<script>alert('Password lama salah!');</script>";
    } elseif ($password_baru != $konfirmasi) {
        echo "<script>alert('Password baru dan konfirmasi tidak cocok!');</script>";
    } elseif (strlen($password_baru) < 6) {
        echo "<script>alert('Password minimal 6 karakter!');</script>";
    } else {
        $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE users SET password = '$hash_baru' WHERE id_user = '$id_user'");
        if ($update) {
            echo "<script>
                alert('Password berhasil diganti! 🔒');
                window.location = 'profil.php';
            </script>";
        } else {
            echo "<script>alert('Gagal ganti password!');</script>";
        }
    }
}

$total_curhat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM curhat WHERE id_user = '$id_user'"));
$total_mood = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mood_tracker WHERE id_user = '$id_user'"));
$total_skrining = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM skrining WHERE id_user = '$id_user'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 Profil Saya</h1>
            <a href="dashboard.php" class="btn-back">← Dashboard</a>
        </div>

        <div class="profile-avatar">
            <span class="avatar">🧑‍💻</span>
            <div class="name"><?php echo htmlspecialchars($user['nama']); ?></div>
            <div class="role"><?php echo ucfirst($user['role']); ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-item">
                <div class="number"><?php echo $total_curhat; ?></div>
                <div class="label">💬 Curhat</div>
            </div>
            <div class="stat-item">
                <div class="number"><?php echo $total_mood; ?></div>
                <div class="label">🤗 Mood</div>
            </div>
            <div class="stat-item">
                <div class="number"><?php echo $total_skrining; ?></div>
                <div class="label">🧠 Skrining</div>
            </div>
        </div>

        <div class="section">
            <h3>✏️ Edit Profil</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <button type="submit" name="update" class="btn-submit">Update Profil</button>
            </form>
        </div>

        <div class="section">
            <h3>🔒 Ganti Password</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Password Lama</label>
                    <input type="password" name="password_lama" required>
                </div>
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password_baru" required minlength="6">
                    <div class="info-text">Minimal 6 karakter</div>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="konfirmasi_password" required>
                </div>
                <button type="submit" name="ganti_password" class="btn-submit btn-danger">Ganti Password</button>
            </form>
        </div>
    </div>
    <script src = "../app.js"></script>
</body>
</html>
<?php
// error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../koneksi.php";
if (!isset($conn)) {
    die("ERROR: Variabel \$conn tidak terdefinisi. Cek file koneksi.php");
}

if (!$conn) {
    die("ERROR Koneksi Database: " . mysqli_connect_error());
}

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != "user") {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama = $_SESSION['nama'];

if (isset($_POST['submit'])) {
    $isi_curhat = mysqli_real_escape_string($conn, $_POST['isi_curhat']);
    $tanggal = date("Y-m-d H:i:s");

    $query = "INSERT INTO curhat (id_user, isi_curhat, tanggal) VALUES ('$id_user', '$isi_curhat', '$tanggal')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('I hope everything works out for you, you're doing a great job!');
            window.location = 'curhat.php';
        </script>";
    } else {
        echo "<script>alert('Gagal mengirim curhat: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Curhat - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><span>🙌</span> Ruang Curhat</h1>
                <div class="user-info">
                    Halo, <strong><?php echo htmlspecialchars($nama); ?></strong> 👋
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn-back">← Dashboard</a>
            </div>
        </div>

        <div class="form-curhat">
            <h3 style="color: #4C1D95; margin-bottom: 15px;">💬 Tuliskan isi hatimu</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
                Kamu bebas menceritakan apapun bersama Ruang Pulih🙌
            </p>
            <form method="POST" action="">
                <textarea name="isi_curhat" placeholder="Tulis curhatanmu di sini... (minimal 10 karakter)" required minlength="10"></textarea>
                <br>
                <button type="submit" name="submit" class="btn-submit">Kirim Curhat 💌</button>
            </form>
        </div>

        <div class="curhat-list">
            <h3 style="color: #4C1D95; margin-bottom: 15px;">📖 Curhat Terbaru</h3>
            
            <?php
            $query = "SELECT c.*, u.nama FROM curhat c 
                      JOIN users u ON c.id_user = u.id_user 
                      ORDER BY c.tanggal DESC LIMIT 10";
            $result = mysqli_query($conn, $query);
            
            if (!$result) {
                echo "<div style='color:red;padding:15px;background:#fee;border-radius:8px;'>";
                echo "Error query: " . mysqli_error($conn);
                echo "</div>";
            } elseif (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $isi_curhat = htmlspecialchars($row['isi_curhat']);
                    $nama_curhat = htmlspecialchars($row['nama']);
                    $tanggal = date('d M Y, H:i', strtotime($row['tanggal']));
                    ?>
                    <div class="curhat-item">
                        <div class="meta">
                            <span class="nama">💜 <?php echo $nama_curhat; ?></span>
                            <span><?php echo $tanggal; ?></span>
                        </div>
                        <div class="isi"><?php echo $isi_curhat; ?></div>
                    </div>
                    <?php
                }
            } else {
                ?>
                <div class="empty-message">
                    <span class="icon">🌱</span>
                    <p>Belum ada curhat. Jadilah yang pertama berbagi!</p>
                </div>
                <?php
            }
            ?>
            
            <div style="text-align: center;">
                <a href="riwayat_curhat.php" class="btn-lihat-semua">Lihat Semua Curhat →</a>
            </div>
        </div>
    </div>
    <script src = "../app.js"></script>
</body>
</html>
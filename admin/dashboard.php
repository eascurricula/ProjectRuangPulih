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

$nama = $_SESSION['nama'];

$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_curhat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM curhat"));
$total_mood = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mood_tracker"));
$total_skrining = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM skrining"));

$query_curhat = mysqli_query($conn, "SELECT c.*, u.nama FROM curhat c 
                                      JOIN users u ON c.id_user = u.id_user 
                                      ORDER BY c.tanggal DESC LIMIT 5");

$query_users = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🛡️ Dashboard <span>Admin</span></h1>
                <div class="user-info">
                    Halo, <strong><?php echo htmlspecialchars($nama); ?></strong> 👋
                </div>
            </div>
            <a href="../logout.php" class="btn-logout">🚪 Keluar</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <span class="icon">👤</span>
                <div class="number"><?php echo $total_users; ?></div>
                <div class="label">Total Users</div>
                <a href="kelola_users.php" class="link">Kelola →</a>
            </div>
            <div class="stat-card">
                <span class="icon">💬</span>
                <div class="number"><?php echo $total_curhat; ?></div>
                <div class="label">Total Curhat</div>
                <a href="kelola_curhat.php" class="link">Kelola →</a>
            </div>
            <div class="stat-card">
                <span class="icon">🤗</span>
                <div class="number"><?php echo $total_mood; ?></div>
                <div class="label">Total Mood</div>
                <a href="kelola_mood.php" class="link">Kelola →</a>
            </div>
            <div class="stat-card">
                <span class="icon">🧠</span>
                <div class="number"><?php echo $total_skrining; ?></div>
                <div class="label">Total Tes Skrining</div>
                <a href="kelola_skrining.php" class="link">Kelola →</a>
            </div>
        </div>

        <div class="menu-grid">
            <a href="kelola_users.php" class="menu-item">
                <span class="icon">👤</span>
                <div class="title">Kelola Users</div>
                <div class="desc">Lihat & hapus user</div>
            </a>
            <a href="kelola_curhat.php" class="menu-item">
                <span class="icon">💬</span>
                <div class="title">Kelola Curhat</div>
                <div class="desc">Lihat & hapus curhat</div>
            </a>
            <a href="kelola_mood.php" class="menu-item">
                <span class="icon">🤗</span>
                <div class="title">Kelola Mood</div>
                <div class="desc">Lihat & hapus mood</div>
            </a>
            <a href="kelola_skrining.php" class="menu-item">
                <span class="icon">🧠</span>
                <div class="title">Kelola Tes Skrining</div>
                <div class="desc">Lihat & hapus tes skrining</div>
            </a>
        </div>

        <div class="row">
            <div class="card">
                <h3>💬 Curhat Terbaru</h3>
                <?php if (mysqli_num_rows($query_curhat) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query_curhat)): ?>
                        <div class="item">
                            <div class="meta">
                                <span>💜 <?php echo htmlspecialchars($row['nama']); ?></span>
                                <span><?php echo date('d M Y, H:i', strtotime($row['tanggal'])); ?></span>
                            </div>
                            <div class="content">
                                <?php echo htmlspecialchars(substr($row['isi_curhat'], 0, 50)) . (strlen($row['isi_curhat']) > 50 ? '...' : ''); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <a href="kelola_curhat.php" class="btn-link">Lihat Semua →</a>
                <?php else: ?>
                    <div class="empty">Belum ada curhat</div>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>👤 User Terbaru</h3>
                <?php if (mysqli_num_rows($query_users) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query_users)): ?>
                        <div class="item">
                            <div class="meta">
                                <span><?php echo htmlspecialchars($row['nama']); ?></span>
                                <span><?php echo htmlspecialchars($row['email']); ?></span>
                            </div>
                            <div class="content" style="font-size: 12px; color: #888;">
                                Role: <?php echo ucfirst($row['role']); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <a href="kelola_users.php" class="btn-link">Lihat Semua →</a>
                <?php else: ?>
                    <div class="empty">Belum ada user</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src = "../app.js"></script>
</body>
</html>
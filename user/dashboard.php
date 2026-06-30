<?php
include "../koneksi.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != "user") {
    header("Location: ../login.php");
    exit;
}

if (!isset($conn)) {
    die("Database connection not established. Please check koneksi.php file.");
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'");

if (!$query) {
    die("Query failed: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($query);

if (!$user) {
    die("User not found in database.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="navbar">
        <h2>🧚 Ruang Pulih</h2>

        <div>
            Halo, <b><?= htmlspecialchars($user['nama']); ?></b>
        </div>
    </div>

    <div class="container">
        <h1>Selamat Datang di Ruang Pulih</h1>
        <p>
            Ada pohon yang ditakdirkan tidak memiliki bunga yang indah, tapi ia tumbuh diberi akar yang kuat agar tidak tumbang.
        </p>

        <div class="menu">
            <div class="card">
                <h3>🧠 Tes Skrining</h3>
                <p>
                    Kenali kondisi awal kesehatan mentalmu.
                </p>

                <a href="skrining.php">
                    <button>Mulai Tes</button>
                </a>
            </div>

            <div class="card">
                <h3>🤗 Mood Tracker</h3>
                <p>
                    Bagaimana suasana hati kamu?
                </p>

                <a href="moodtracker.php">
                    <button>Mulai catat suasana hatimu</button>
                </a>
            </div>

            <div class="card">
                <h3>🙌 Ruang Curhat</h3>
                <p>
                    Luapkan perasaanmu dengan aman.
                </p>

                <a href="curhat.php">
                    <button>Mulai bercerita</button>
                </a>
            </div>

            <div class="card">
                <h3>🗓️ Riwayat Mood</h3>
                <a href="riwayat_mood.php">
                    <button>Lihat Riwayat</button>
                </a>
            </div>

            <div class="card">
                <h3>📔 Riwayat Curhat</h3>
                <a href="riwayat_curhat.php">
                    <button>Lihat Riwayat Curhat</button>
                </a>
            </div>

            <div class="card">
                <h3>👤 Profil Saya</h3>
                <p>Ubah informasi akun dan data diri</p>
                <a href="profil.php">
                    <button>Buka Profil</button>
                </a>
            </div>
        </div>

        <br>
        <a href="../logout.php">
            <button>Logout</button>
        </a>
    </div>

    <script src="../app.js"></script>
</body>

</html>
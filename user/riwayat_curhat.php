<?php
session_start();

include "../koneksi.php";

if (!isset($conn)) {
    die("ERROR: Koneksi database tidak ditemukan. Pastikan file koneksi.php ada dan benar.");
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

$query = "SELECT c.*, u.nama FROM curhat c 
          JOIN users u ON c.id_user = u.id_user 
          ORDER BY c.tanggal DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    $error = mysqli_error($conn);
    if (strpos($error, "Table 'RuangPulih.curhat' doesn't exist") !== false) {
        $create = "CREATE TABLE curhat (
            id_curhat INT PRIMARY KEY AUTO_INCREMENT,
            id_user INT NOT NULL,
            isi_curhat TEXT NOT NULL,
            tanggal DATETIME NOT NULL
        )";
        mysqli_query($conn, $create);
        $result = mysqli_query($conn, $query);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Curhat - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><span>📖</span> Riwayat Curhat</h1>
                <div class="user-info">
                    Halo, <strong><?php echo htmlspecialchars($nama); ?></strong> 👋
                </div>
            </div>
            <div>
                <a href="curhat.php" class="btn-back">← Kembali ke Curhat</a>
                <a href="dashboard.php" class="btn-back" style="margin-left: 10px;">← Dashboard</a>
            </div>
        </div>

        <div class="filter-box">
            <input type="text" id="searchInput" placeholder="🔍 Cari curhat..." onkeyup="filterCurhat()">
            <button onclick="filterCurhat()">Cari</button>
            <button onclick="resetFilter()" class="btn-reset">Reset</button>
        </div>

        <div class="total-data" id="totalData"></div>

        <div id="curhatList">
            <?php
            if (!$result) {
                echo "<div class='error-box'>";
                echo "❌ Error Query: " . mysqli_error($conn);
                echo "<br>Silakan jalankan file <strong>install.php</strong> untuk membuat tabel.";
                echo "</div>";
            } elseif (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $isi_curhat = htmlspecialchars($row['isi_curhat']);
                    $nama_curhat = htmlspecialchars($row['nama']);
                    $tanggal = date('d M Y, H:i', strtotime($row['tanggal']));
            ?>
                    <div class="curhat-item" data-search="<?php echo strtolower($isi_curhat . ' ' . $nama_curhat); ?>">
                        <div class="meta">
                            <span class="nama">💜 <?php echo $nama_curhat; ?></span>
                            <span><?php echo $tanggal; ?></span>
                        </div>
                        <div class="isi"><?php echo $isi_curhat; ?></div>
                        <?php if ($row['id_user'] == $id_user): ?>
                            <a href="hapus_curhat.php?id=<?php echo $row['id_curhat']; ?>" class="delete-btn" onclick="return confirm('Yakin ingin menghapus curhat ini?')">🗑️ Hapus</a>
                        <?php endif; ?>
                    </div>
                <?php
                }
            } else {
                ?>
                <div class="empty-message">
                    <span class="icon">📝</span>
                    <p>Belum ada curhat yang tersimpan.</p>
                    <p style="font-size: 14px; margin-top: 10px;">Yuk, tulis curhatanmu di <a href="curhat.php" style="color: #8B5CF6;">Ruang Curhat</a>!</p>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <script>
        function filterCurhat() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const items = document.querySelectorAll('.curhat-item');
            let visibleCount = 0;

            items.forEach(item => {
                const searchText = item.getAttribute('data-search');
                if (searchText && searchText.includes(search)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            document.getElementById('totalData').textContent = `Menampilkan ${visibleCount} curhat`;
        }

        function resetFilter() {
            document.getElementById('searchInput').value = '';
            filterCurhat();
        }

        document.addEventListener('DOMContentLoaded', filterCurhat);
    </script>
    <script src="../app.js"></script>
</body>

</html>
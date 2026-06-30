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

function getMoodIndex($mood_value) {
    $index = intval($mood_value) - 1;
    // Jika index di luar range 0-4, set ke 2 (Biasa)
    if ($index < 0 || $index > 4) {
        $index = 2;
    }
    return $index;
}

$query = mysqli_query($conn, "SELECT m.*, u.nama FROM mood_tracker m 
                              JOIN users u ON m.id_user = u.id_user 
                              ORDER BY m.tanggal DESC");

$emojis = ['🤕', '😣', '🫠', '🤗', '😋'];
$labels = ['Sangat Buruk', 'Buruk', 'Biasa', 'Baik', 'Sangat Baik'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mood - Admin</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🤗 Kelola <span>Mood</span></h1>
                <div class="user-info">
                    Admin: <strong><?php echo htmlspecialchars($nama); ?></strong>
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn-back">← Dashboard</a>
            </div>
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Cari catatan mood..." onkeyup="filterTable()">
            <button onclick="filterTable()">Cari</button>
            <button onclick="resetFilter()" class="btn-reset">Reset</button>
        </div>

        <div class="total-data">
            Total: <?php echo mysqli_num_rows($query); ?> data mood
        </div>

        <div class="table-wrapper">
            <table id="moodTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Mood</th>
                        <th>Catatan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): 
                            $mood_index = getMoodIndex($row['mood']);
                        ?>
                            <tr data-search="<?php echo strtolower($row['nama'] . ' ' . $row['catatan']); ?>">
                                <td>#<?php echo $row['id_mood']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td>
                                    <span class="mood-emoji"><?php echo $emojis[$mood_index]; ?></span>
                                    <?php echo $labels[$mood_index]; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['catatan'] ?: '-'); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                                <td>
                                    <a href="hapus_mood.php?id=<?php echo $row['id_mood']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Yakin ingin menghapus data mood ini?')">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-message">
                                    <span class="icon">🤗</span>
                                    <p>Belum ada data mood</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#moodTable tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const searchText = row.getAttribute('data-search');
                if (searchText && searchText.includes(search)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.querySelector('.total-data').textContent = `Menampilkan ${visibleCount} dari total mood`;
        }

        function resetFilter() {
            document.getElementById('searchInput').value = '';
            filterTable();
        }
    </script>
    <script src = "../app.js"></script>
</body>
</html>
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

$query = mysqli_query($conn, "SELECT s.*, u.nama FROM skrining s 
                              JOIN users u ON s.id_user = u.id_user 
                              ORDER BY s.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tes Skrining - Admin</title>
    <link rel="stylesheet" href="../main.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🧠 Kelola <span>Tes Skrining</span></h1>
                <div class="user-info">
                    Admin: <strong><?php echo htmlspecialchars($nama); ?></strong>
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn-back">← Dashboard</a>
            </div>
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Cari data skrining..." onkeyup="filterTable()">
            <button onclick="filterTable()">Cari</button>
            <button onclick="resetFilter()" class="btn-reset">Reset</button>
        </div>

        <div class="total-data">
            Total: <?php echo mysqli_num_rows($query); ?> data skrining
        </div>

        <div class="table-wrapper">
            <table id="skriningTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Skor</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <?php
                            $badge_class = 'badge-' . strtolower($row['kategori']);
                            ?>
                            <tr data-search="<?php echo strtolower($row['nama'] . ' ' . $row['kategori']); ?>">
                                <td>#<?php echo $row['id_skrining']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo $row['skor']; ?></td>
                                <td>
                                    <span class="badge <?php echo $badge_class; ?>">
                                        <?php echo $row['kategori']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                                <td>
                                    <a href="hapus_skrining.php?id=<?php echo $row['id_skrining']; ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Yakin ingin menghapus data skrining ini?')">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-message">
                                    <span class="icon">🧠</span>
                                    <p>Belum ada data skrining</p>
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
            const rows = document.querySelectorAll('#skriningTable tbody tr');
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

            document.querySelector('.total-data').textContent = `Menampilkan ${visibleCount} dari total skrining`;
        }

        function resetFilter() {
            document.getElementById('searchInput').value = '';
            filterTable();
        }
    </script>
    <script src="../app.js"></script>
</body>

</html>
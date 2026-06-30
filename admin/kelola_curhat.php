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

$query = mysqli_query($conn, "SELECT c.*, u.nama FROM curhat c 
                              JOIN users u ON c.id_user = u.id_user 
                              ORDER BY c.tanggal DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Curhat - Admin</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>💬 Kelola <span>Curhat</span></h1>
                <div class="user-info">
                    Admin: <strong><?php echo htmlspecialchars($nama); ?></strong>
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn-back">← Dashboard</a>
            </div>
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Cari curhat..." onkeyup="filterTable()">
            <button onclick="filterTable()">Cari</button>
            <button onclick="resetFilter()" class="btn-reset">Reset</button>
        </div>

        <div class="total-data">
            Total: <?php echo mysqli_num_rows($query); ?> curhat
        </div>

        <div class="table-wrapper">
            <table id="curhatTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Isi Curhat</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr data-search="<?php echo strtolower($row['nama'] . ' ' . $row['isi_curhat']); ?>">
                                <td>#<?php echo $row['id_curhat']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td class="curhat-text" title="<?php echo htmlspecialchars($row['isi_curhat']); ?>">
                                    <?php echo htmlspecialchars($row['isi_curhat']); ?>
                                </td>
                                <td><?php echo date('d M Y, H:i', strtotime($row['tanggal'])); ?></td>
                                <td>
                                    <a href="hapus_curhat.php?id=<?php echo $row['id_curhat']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Yakin ingin menghapus curhat ini?')">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-message">
                                    <span class="icon">💬</span>
                                    <p>Belum ada curhat</p>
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
            const rows = document.querySelectorAll('#curhatTable tbody tr');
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

            document.querySelector('.total-data').textContent = `Menampilkan ${visibleCount} dari total curhat`;
        }

        function resetFilter() {
            document.getElementById('searchInput').value = '';
            filterTable();
        }
    </script>
    <script src = "../app.js"></script>
</body>
</html>
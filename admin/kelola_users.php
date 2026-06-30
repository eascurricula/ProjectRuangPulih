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

$query = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - Admin</title>
    <link rel="stylesheet" href="../main.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>👤 Kelola <span>Users</span></h1>
                <div class="user-info">
                    Admin: <strong><?php echo htmlspecialchars($nama); ?></strong>
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn-back">← Dashboard</a>
            </div>
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Cari nama atau email..." onkeyup="filterTable()">
            <button onclick="filterTable()">Cari</button>
            <button onclick="resetFilter()" class="btn-reset">Reset</button>
        </div>

        <div class="total-data">
            Total: <?php echo mysqli_num_rows($query); ?> user
        </div>

        <div class="table-wrapper">
            <table id="userTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <tr data-search="<?php echo strtolower($row['nama'] . ' ' . $row['email']); ?>">
                                <td>#<?php echo $row['id_user']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['role'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['id_user'] != $_SESSION['id_user']): ?>
                                        <a href="hapus_user.php?id=<?php echo $row['id_user']; ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus user ini? Semua data terkait akan ikut terhapus!')">
                                            🗑️ Hapus
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #888; font-size: 12px;">(Anda)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-message">
                                    <span class="icon">👤</span>
                                    <p>Belum ada user terdaftar</p>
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
            const rows = document.querySelectorAll('#userTable tbody tr');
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

            document.querySelector('.total-data').textContent = `Menampilkan ${visibleCount} dari total user`;
        }

        function resetFilter() {
            document.getElementById('searchInput').value = '';
            filterTable();
        }
    </script>
    <script src="../app.js"></script>
</body>

</html>
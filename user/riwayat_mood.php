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

function getMoodIndex($mood_value) {
    $index = intval($mood_value) - 1;
    if ($index < 0 || $index > 4) {
        $index = 2;
    }
    return $index;
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$where = "id_user = '$id_user'";
if ($filter != 'semua') {
    $where .= " AND mood = '$filter'";
}
if ($search) {
    $where .= " AND catatan LIKE '%$search%'";
}

$query = "SELECT * FROM mood_tracker WHERE $where ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);

$emojis = ['🤕', '😣', '🫠', '🤗', '😋'];
$labels = ['Sangat Buruk', 'Buruk', 'Biasa', 'Baik', 'Sangat Baik'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Mood - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><span>📊</span> Riwayat Mood</h1>
                <div class="user-info">
                    Halo, <strong><?php echo htmlspecialchars($nama); ?></strong> 👋
                </div>
            </div>
            <div>
                <a href="moodtracker.php" class="btn-back">← Kembali ke Mood Tracker</a>
                <a href="dashboard.php" class="btn-back" style="margin-left: 10px;">← Dashboard</a>
            </div>
        </div>

        <div class="mood-stats">
            <?php
            for ($i = 0; $i < 5; $i++) {
                $mood_val = $i + 1;
                $count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mood_tracker WHERE id_user = '$id_user' AND mood = '$mood_val'"));
                $active = ($filter == $mood_val) ? 'active' : '';
                ?>
                <a href="?filter=<?php echo $mood_val; ?>" class="mood-stat <?php echo $active; ?>">
                    <span class="emoji"><?php echo $emojis[$i]; ?></span>
                    <span class="count"><?php echo $count; ?></span>
                    <span class="label"><?php echo $labels[$i]; ?></span>
                </a>
                <?php
            }
            ?>
        </div>

        <div class="filter-box">
            <form method="GET" action="" style="display: flex; gap: 10px; flex-wrap: wrap; width: 100%;">
                <input type="text" name="search" placeholder="🔍 Cari catatan..." value="<?php echo htmlspecialchars($search); ?>">
                <input type="hidden" name="filter" value="<?php echo $filter; ?>">
                <button type="submit">Cari</button>
                <a href="riwayat_mood.php" class="btn-reset" style="padding: 8px 20px; background: #e5e7eb; border-radius: 8px; text-decoration: none; color: #333;">Reset</a>
            </form>
        </div>

        <div class="total-data">
            Menampilkan <?php echo mysqli_num_rows($result); ?> data mood
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): 
                $mood_index = getMoodIndex($row['mood']);
                ?>
                <div class="mood-item">
                    <span class="date"><?php echo date('d M Y', strtotime($row['tanggal'])); ?></span>
                    <div class="mood-display">
                        <span class="emoji"><?php echo $emojis[$mood_index]; ?></span>
                        <span class="label"><?php echo $labels[$mood_index]; ?></span>
                    </div>
                    <?php if ($row['catatan']): ?>
                        <span class="catatan">"<?php echo htmlspecialchars($row['catatan']); ?>"</span>
                    <?php else: ?>
                        <span class="catatan" style="color: #ccc;">- tidak ada catatan</span>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-message">
                <span class="icon">📝</span>
                <p>Belum ada data mood yang tersimpan.</p>
                <p style="font-size: 14px; margin-top: 10px;">Yuk, catat moodmu di <a href="moodtracker.php" style="color: #8B5CF6;">Mood Tracker</a>!</p>
            </div>
        <?php endif; ?>
    </div>

    <script src = "../app.js"></script>
</body>
</html>
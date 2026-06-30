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

if (isset($_POST['submit'])) {
    $mood = intval($_POST['mood']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $tanggal = date("Y-m-d");

    if ($mood < 1 || $mood > 5) {
        $mood = 3;
    }

    $cek = mysqli_query($conn, "SELECT * FROM mood_tracker WHERE id_user = '$id_user' AND tanggal = '$tanggal'");

    if (mysqli_num_rows($cek) > 0) {
        $query = "UPDATE mood_tracker SET mood = '$mood', catatan = '$catatan' WHERE id_user = '$id_user' AND tanggal = '$tanggal'";
        $message = "Mood hari ini berhasil diperbarui! 😊";
    } else {
        // Insert mood baru
        $query = "INSERT INTO mood_tracker (id_user, mood, catatan, tanggal) VALUES ('$id_user', '$mood', '$catatan', '$tanggal')";
        $message = "Mood hari ini berhasil dicatat! 😊";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('$message');
            window.location = 'moodtracker.php';
        </script>";
    } else {
        echo "<script>alert('Gagal menyimpan mood: " . mysqli_error($conn) . "');</script>";
    }
}

$today = date("Y-m-d");
$query_today = mysqli_query($conn, "SELECT * FROM mood_tracker WHERE id_user = '$id_user' AND tanggal = '$today'");
$mood_today = mysqli_fetch_assoc($query_today);

$query_week = mysqli_query($conn, "SELECT * FROM mood_tracker WHERE id_user = '$id_user' ORDER BY tanggal DESC LIMIT 7");

$emojis = ['🤕', '😣', '🫠', '🤗', '😋'];
$labels = ['Sangat Buruk', 'Buruk', 'Biasa', 'Baik', 'Sangat Baik'];

function getMoodIndex($mood_value)
{
    $index = intval($mood_value) - 1;
    if ($index < 0 || $index > 4) {
        $index = 2;
    }
    return $index;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mood Tracker - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <div>
                <h1><span>🤗</span> Mood Tracker</h1>
                <div class="user-info">
                    Halo, <strong><?php echo htmlspecialchars($nama); ?></strong> 👋
                </div>
            </div>
            <div>
                <a href="dashboard.php" class="btn-back">← Dashboard</a>
            </div>
        </div>

        <div class="mood-today">
            <h3 style="color: #4C1D95;">📅 Mood Hari Ini</h3>
            <?php if ($mood_today && isset($mood_today['mood'])):
                $mood_index = getMoodIndex($mood_today['mood']);
            ?>
                <div class="emoji-big"><?php echo $emojis[$mood_index]; ?></div>
                <div class="status"><?php echo $labels[$mood_index]; ?></div>
                <?php if ($mood_today['catatan']): ?>
                    <p style="color: #666; margin-top: 10px;">"<?php echo htmlspecialchars($mood_today['catatan']); ?>"</p>
                <?php endif; ?>
            <?php else: ?>
                <p style="color: #999;">Belum mencatat mood hari ini. Yuk catat sekarang!</p>
            <?php endif; ?>
        </div>

        <div class="mood-form">
            <h3>✏️ Catat Mood Hari Ini</h3>
            <form method="POST" action="">
                <div class="mood-options">
                    <?php
                    $selected_mood = ($mood_today && isset($mood_today['mood'])) ? intval($mood_today['mood']) : 3;
                    if ($selected_mood < 1 || $selected_mood > 5) {
                        $selected_mood = 3;
                    }
                    for ($i = 0; $i < 5; $i++) {
                        $value = $i + 1;
                        $checked = ($selected_mood == $value) ? 'checked' : '';
                    ?>
                        <label class="mood-option <?php echo ($selected_mood == $value) ? 'selected' : ''; ?>">
                            <input type="radio" name="mood" value="<?php echo $value; ?>" <?php echo $checked; ?> required>
                            <span class="emoji"><?php echo $emojis[$i]; ?></span>
                            <span class="label"><?php echo $labels[$i]; ?></span>
                        </label>
                    <?php
                    }
                    ?>
                </div>

                <textarea name="catatan" placeholder="Tambahkan catatan (opsional)..."><?php echo ($mood_today && isset($mood_today['catatan'])) ? htmlspecialchars($mood_today['catatan']) : ''; ?></textarea>
                <br>
                <button type="submit" name="submit" class="btn-submit">Simpan Mood 📝</button>
            </form>
        </div>

        <div class="mood-history">
            <h3 style="color: #4C1D95; margin-bottom: 15px;">📊 Riwayat Mood Terakhir</h3>

            <?php if (mysqli_num_rows($query_week) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($query_week)):
                    $mood_index = getMoodIndex($row['mood']);
                ?>
                    <div class="mood-history-item">
                        <span class="date"><?php echo date('d M Y', strtotime($row['tanggal'])); ?></span>
                        <div class="mood-display">
                            <span class="emoji"><?php echo $emojis[$mood_index]; ?></span>
                            <span style="color: #333;"><?php echo $labels[$mood_index]; ?></span>
                            <?php if ($row['catatan']): ?>
                                <span class="catatan">- <?php echo htmlspecialchars($row['catatan']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>

                <div style="text-align: center;">
                    <a href="riwayat_mood.php" class="btn-lihat-semua">Lihat Semua Riwayat Mood →</a>
                </div>
            <?php else: ?>
                <div class="empty-message">
                    <span class="icon">📝</span>
                    <p>Belum ada riwayat mood. Mulai catat moodmu sekarang!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.querySelectorAll('.mood-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.mood-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
    </script>
    <script src="../app.js"></script>
</body>

</html>
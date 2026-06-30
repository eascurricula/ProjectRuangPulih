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
$query = mysqli_query($conn, "SELECT * FROM skrining WHERE id_user = '$id_user' ORDER BY id_skrining DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Skrining - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">

    <!-- TAMBAHAN CSS UNTUK MEMASTIKAN INFORMASI TAMPIL -->
    <style>
        /* FORCE tampilkan informasi - override semua kemungkinan */
        .info-wajib-tampil {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            height: auto !important;
            max-height: none !important;
            overflow: visible !important;
            background: rgba(167, 139, 250, 0.08) !important;
            border: 2px solid rgba(167, 139, 250, 0.2) !important;
            border-radius: 14px !important;
            padding: 24px !important;
            margin-top: 24px !important;
            margin-bottom: 20px !important;
            text-align: left !important;
            color: #e9ecef !important;
        }

        .info-wajib-tampil h3 {
            color: #a78bfa !important;
            font-size: 1.2rem !important;
            margin-bottom: 12px !important;
            display: block !important;
        }

        .info-wajib-tampil p {
            color: #e9ecef !important;
            font-size: 1rem !important;
            line-height: 1.7 !important;
            display: block !important;
            margin: 8px 0 !important;
        }

        .info-wajib-tampil strong {
            color: #a78bfa !important;
        }

        .info-wajib-tampil .highlight {
            background: rgba(167, 139, 250, 0.12);
            padding: 12px 16px;
            border-radius: 8px;
            margin-top: 10px;
            border-left: 3px solid #a78bfa;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 style="text-align: center; color: #e9ecef; margin-bottom: 24px;">📊 Hasil Skrining</h2>

        <?php if ($data): ?>
            <!-- ===== BOX HASIL ===== -->
            <div class="hasil-box <?php echo strtolower($data['kategori']); ?>">
                <p class="skor"><?php echo $data['skor']; ?></p>
                <p style="color: #adb5bd;">Total Skor</p>
                <p class="kategori"><?php echo $data['kategori']; ?></p>
                <p style="color: #6c757d; font-size: 0.9rem;">Tanggal: <?php echo date('d M Y', strtotime($data['tanggal'])); ?></p>
            </div>

            <!-- ===== INFORMASI - DIPAKSA TAMPIL ===== -->
            <div class="info-wajib-tampil">
                <h3>📝 Informasi Kesehatan Mental</h3>

                <?php
                $skor = $data['skor'];

                if ($skor >= 0 && $skor <= 5):
                ?>
                    <p>✅ <strong>Kondisi Normal</strong></p>
                    <div class="highlight">
                        <p>Kondisi kamu dalam keadaan baik. Stay healthy and be happy! 🌟</p>
                    </div>

                <?php elseif ($skor >= 6 && $skor <= 10): ?>
                    <p>⚠️ <strong>Gejala Ringan</strong></p>
                    <div class="highlight">
                        <p>Kamu mengalami gejala ringan. I hope you're doing good, take a good care of yourself. ❤️‍🩹</p>
                    </div>

                <?php elseif ($skor >= 11 && $skor <= 15): ?>
                    <p>🔶 <strong>Gejala Sedang</strong></p>
                    <div class="highlight">
                        <p>Kamu mengalami gejala sedang. Disarankan untuk berkonsultasi dengan tenaga profesional, don't push yourself too hard. 🫂</p>
                    </div>

                <?php elseif ($skor >= 16 && $skor <= 20): ?>
                    <p>🔴 <strong>Gejala Berat</strong></p>
                    <div class="highlight">
                        <p>Kamu mengalami gejala berat. Segera konsultasikan dengan tenaga profesional, take a break if you're tired. Keep going and don't ever give up! 🙇‍♀️</p>
                    </div>

                <?php else: ?>
                    <p>❌ Skor tidak valid. Silakan lakukan skrining ulang.</p>
                <?php endif; ?>

                <!-- Informasi detail -->
                <hr style="border-color: rgba(167, 139, 250, 0.15); margin: 16px 0;">
                <p style="font-size: 0.85rem; color: #6c757d !important;">
                    <strong>Skor:</strong> <?php echo $skor; ?> &bull;
                    <strong>Kategori:</strong> <?php echo $data['kategori']; ?> &bull;
                    <strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($data['tanggal'])); ?>
                </p>
            </div>

        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px; color: #6c757d;">
                <p style="font-size: 1.2rem;">📋 Belum ada data skrining</p>
                <p>Silakan lakukan skrining terlebih dahulu.</p>
            </div>
        <?php endif; ?>

        <!-- ===== TOMBOL ===== -->
        <div style="text-align: center; margin-top: 24px;">
            <a href="dashboard.php" class="btn-back" style="display: inline-block; padding: 10px 30px; background: rgba(167, 139, 250, 0.12); color: #a78bfa; border-radius: 9999px; border: 1px solid rgba(167, 139, 250, 0.15); transition: all 0.3s ease; text-decoration: none;">
                🏠 Kembali ke Dashboard
            </a>
            <br><br>
            <a href="skrining.php" style="display: inline-block; color: #a78bfa; text-decoration: none; transition: all 0.3s ease;">
                🔄 Lakukan Skrining Ulang
            </a>
        </div>
    </div>

    <script src="../app.js"></script>
</body>

</html>
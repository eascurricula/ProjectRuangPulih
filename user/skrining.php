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

if (isset($_POST['submit'])) {
    $id_user = $_SESSION['id_user'];
    $p1 = isset($_POST['p1']) ? intval($_POST['p1']) : 0;
    $p2 = isset($_POST['p2']) ? intval($_POST['p2']) : 0;
    $p3 = isset($_POST['p3']) ? intval($_POST['p3']) : 0;
    $p4 = isset($_POST['p4']) ? intval($_POST['p4']) : 0;
    $p5 = isset($_POST['p5']) ? intval($_POST['p5']) : 0;

    $skor = $p1 + $p2 + $p3 + $p4 + $p5;

    if ($skor <= 4) {
        $kategori = "Normal";
    } else if ($skor <= 8) {
        $kategori = "Ringan";
    } else if ($skor <= 12) {
        $kategori = "Sedang";
    } else {
        $kategori = "Berat";
    }

    $tanggal = date("Y-m-d");

    $stmt = mysqli_prepare($conn, "INSERT INTO skrining (id_user, skor, kategori, tanggal) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $id_user, $skor, $kategori, $tanggal);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: hasil_skrining.php");
        exit;
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }
    
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skrining - Ruang Pulih</title>
    <link rel="stylesheet" href="../main.css">
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
        
        <h2>🧠 Tes Skrining Kesehatan Mental</h2>
        <p class="subtitle">Pilih jawaban yang paling sesuai dengan kondisi kamu dalam 2 minggu terakhir</p>
        
        <form method="POST" action="">
            <!-- Pertanyaan 1 -->
            <div class="pertanyaan">
                <label>1. Apakah kamu sering merasa sedih atau depresi?</label>
                <input type="radio" name="p1" value="0" required> 
                <label class="option">Tidak Pernah (0)</label>
                <input type="radio" name="p1" value="1"> 
                <label class="option">Jarang (1)</label>
                <input type="radio" name="p1" value="2"> 
                <label class="option">Kadang-kadang (2)</label>
                <input type="radio" name="p1" value="3"> 
                <label class="option">Sering (3)</label>
                <input type="radio" name="p1" value="4"> 
                <label class="option">Selalu (4)</label>
            </div>

            <!-- Pertanyaan 2 -->
            <div class="pertanyaan">
                <label>2. Apakah kamu sulit tidur atau mengalami insomnia?</label>
                <input type="radio" name="p2" value="0" required> 
                <label class="option">Tidak Pernah (0)</label>
                <input type="radio" name="p2" value="1"> 
                <label class="option">Jarang (1)</label>
                <input type="radio" name="p2" value="2"> 
                <label class="option">Kadang-kadang (2)</label>
                <input type="radio" name="p2" value="3"> 
                <label class="option">Sering (3)</label>
                <input type="radio" name="p2" value="4"> 
                <label class="option">Selalu (4)</label>
            </div>

            <!-- Pertanyaan 3 -->
            <div class="pertanyaan">
                <label>3. Apakah kamu merasa cemas atau khawatir berlebihan?</label>
                <input type="radio" name="p3" value="0" required> 
                <label class="option">Tidak Pernah (0)</label>
                <input type="radio" name="p3" value="1"> 
                <label class="option">Jarang (1)</label>
                <input type="radio" name="p3" value="2"> 
                <label class="option">Kadang-kadang (2)</label>
                <input type="radio" name="p3" value="3"> 
                <label class="option">Sering (3)</label>
                <input type="radio" name="p3" value="4"> 
                <label class="option">Selalu (4)</label>
            </div>

            <!-- Pertanyaan 4 -->
            <div class="pertanyaan">
                <label>4. Apakah kamu kehilangan minat pada aktivitas sehari-hari?</label>
                <input type="radio" name="p4" value="0" required> 
                <label class="option">Tidak Pernah (0)</label>
                <input type="radio" name="p4" value="1"> 
                <label class="option">Jarang (1)</label>
                <input type="radio" name="p4" value="2"> 
                <label class="option">Kadang-kadang (2)</label>
                <input type="radio" name="p4" value="3"> 
                <label class="option">Sering (3)</label>
                <input type="radio" name="p4" value="4"> 
                <label class="option">Selalu (4)</label>
            </div>

            <!-- Pertanyaan 5 -->
            <div class="pertanyaan">
                <label>5. Apakah kamu mudah lelah atau kehilangan energi?</label>
                <input type="radio" name="p5" value="0" required> 
                <label class="option">Tidak Pernah (0)</label>
                <input type="radio" name="p5" value="1"> 
                <label class="option">Jarang (1)</label>
                <input type="radio" name="p5" value="2"> 
                <label class="option">Kadang-kadang (2)</label>
                <input type="radio" name="p5" value="3"> 
                <label class="option">Sering (3)</label>
                <input type="radio" name="p5" value="4"> 
                <label class="option">Selalu (4)</label>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" name="submit" class="btn-submit">Kirim Jawaban</button>
            </div>
        </form>
    </div>

    <script src = "../app.js"></script>
</body>
</html>
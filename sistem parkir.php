<?php
// Sistem Parkir Sederhana
// Menggunakan session untuk menyimpan data kendaraan (dalam produksi, gunakan database)

session_start();

// Inisialisasi array kendaraan jika belum ada
if (!isset($_SESSION['vehicles'])) {
    $_SESSION['vehicles'] = [];
}

// Fungsi untuk menghitung biaya (Rp 5.000 per jam)
function calculateFee($entryTime) {
    $exitTime = time();
    $duration = ($exitTime - $entryTime) / 3600; // Durasi dalam jam
    $fee = ceil($duration) * 5000; // Bulatkan ke atas
    return $fee;
}

// Proses entry kendaraan
if (isset($_POST['entry'])) {
    $plate = $_POST['plate'];
    if (!empty($plate)) {
        $_SESSION['vehicles'][$plate] = time(); // Simpan waktu masuk
        echo "<p>Kendaraan dengan plat $plate berhasil masuk.</p>";
    } else {
        echo "<p>Masukkan nomor plat!</p>";
    }
}

// Proses exit kendaraan
if (isset($_POST['exit'])) {
    $plate = $_POST['plate'];
    if (isset($_SESSION['vehicles'][$plate])) {
        $entryTime = $_SESSION['vehicles'][$plate];
        $fee = calculateFee($entryTime);
        unset($_SESSION['vehicles'][$plate]); // Hapus dari session
        echo "<p>Kendaraan dengan plat $plate keluar. Biaya parkir: Rp $fee</p>";
    } else {
        echo "<p>Kendaraan dengan plat $plate tidak ditemukan!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Parkir</title>
</head>
<body>
    <h1>Sistem Parkir Sederhana</h1>
    
    <h2>Entry Kendaraan</h2>
    <form method="post">
        <label>Nomor Plat:</label>
        <input type="text" name="plate" required>
        <button type="submit" name="entry">Masuk</button>
    </form>
    
    <h2>Exit Kendaraan</h2>
    <form method="post">
        <label>Nomor Plat:</label>
        <input type="text" name="plate" required>
        <button type="submit" name="exit">Keluar</button>
    </form>
    
    <h2>Kendaraan yang Parkir</h2>
    <ul>
        <?php
        foreach ($_SESSION['vehicles'] as $plate => $time) {
            echo "<li>$plate - Masuk pada: " . date('Y-m-d H:i:s', $time) . "</li>";
        }
        ?>
    </ul>
</body>
</html>
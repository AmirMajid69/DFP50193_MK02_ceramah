<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data daripada borang
    $nama = $_POST['nama']; // 
    $email = $_POST['email']; // 
    $tel = $_POST['tel']; // 
    $kategori = $_POST['kategori']; // 
    $bilSlot = $_POST['bilSlot']; // 
    
    // Tugas Tambahan: Pengiraan Jumlah Yuran
    $hargaUnit = 2500; 
    $jumlahYuran = $hargaUnit * $bilSlot; // cite: 28
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Pengesahan Pendaftaran</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
    <div class="container">
        <h2>Pendaftaran Berjaya Diterima!</h2>
        <div class="kad-pengesahan">
            <p><strong>Nama Penuh:</strong> <?php echo htmlspecialchars($nama); ?></p> <p><strong>E-mel:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>No. Telefon:</strong> <?php echo htmlspecialchars($tel); ?></p>
            <p><strong>Kategori:</strong> <?php echo $kategori; ?></p>
            <p><strong>Bilangan Slot:</strong> <?php echo $bilSlot; ?></p>
            <hr>
            <h3>Total Yuran: RM <?php echo number_format($jumlahYuran, 2); ?></h3> </div>
        <br>
        <a href="index.php">Kembali ke Laman Utama</a>
    </div>
</body>
</html>

<?php
} else {
    // Jika fail diakses terus tanpa post data
    header("Location: index.php");
}
?>
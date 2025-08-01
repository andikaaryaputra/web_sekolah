<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;

// Ambil data berita
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id");
$berita = mysqli_fetch_assoc($query);

if (!$berita) {
    echo "Berita tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h3><?= htmlspecialchars($berita['judul']) ?></h3>
        <p><small><?= $berita['tanggal'] ?></small></p>

        <?php if (!empty($berita['gambar'])) : ?>
            <img src="../assets/img/<?= $berita['gambar'] ?>" alt="Gambar Berita" class="img-fluid mb-3" style="max-height: 300px;">
        <?php endif; ?>

        <p><?= nl2br(htmlspecialchars($berita['isi'])) ?></p>

        <a href="berita.php" class="btn btn-secondary mt-3">← Kembali ke Daftar Berita</a>
    </div>
</div>
</body>
</html>

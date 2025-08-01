<?php
include 'config/koneksi.php';

// Cek apakah parameter ID ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Berita tidak valid!";
    exit;
}

$id = intval($_GET['id']); // Ubah ke integer untuk keamanan

// Ambil data berita berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id");
$berita = mysqli_fetch_assoc($query);

if (!$berita) {
    echo "Berita tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .detail-berita-img {
            display: block;
            max-width: 600px; /* Ukuran sedang */
            width: 100%;
            height: auto;
            object-fit: cover;
            margin: 0 auto; /* Tengah */
            border-radius: 8px;
        }
    </style>
</head>
<body>

<?php include 'partials/header.php'; ?>

<div class="container my-5">
    <div class="card shadow p-3">
        <?php if (!empty($berita['gambar'])): ?>
            <img src="assets/img/<?= $berita['gambar']; ?>" class="detail-berita-img" alt="gambar berita">
        <?php endif; ?>
        <div class="card-body">
            <h3 class="card-title text-center mt-3"><?= htmlspecialchars($berita['judul']); ?></h3>
            <p class="text-muted text-center"><?= date('d M Y', strtotime($berita['tanggal'])); ?></p>
            <p class="card-text"><?= nl2br(htmlspecialchars($berita['isi'])); ?></p>
            <a href="index.php" class="btn btn-secondary mt-3">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

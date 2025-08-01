<?php
include 'config/koneksi.php';
$berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC");
?>

<?php include 'partials/header.php'; ?>

<div class="container my-5">
    <h2 class="text-center mb-5">Semua Berita</h2>
    <div class="row g-4">
        <?php while ($row = mysqli_fetch_assoc($berita)) : ?>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <?php if ($row['gambar']) : ?>
                    <img src="assets/img/<?= $row['gambar'] ?>" class="card-img-top">
                <?php endif; ?>
                <div class="card-body">
                    <h5><?= htmlspecialchars($row['judul']) ?></h5>
                    <p class="text-muted"><?= date('d M Y', strtotime($row['tanggal'])) ?></p>
                    <p><?= substr(strip_tags($row['isi']), 0, 100) . '...'; ?></p>
                    <a href="detailberita.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'partials/footer.php'; ?>

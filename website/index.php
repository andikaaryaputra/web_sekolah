<?php include 'partials/header.php'; ?>
<?php include 'config/koneksi.php'; ?>
<?php $berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3"); ?>
<link rel="stylesheet" href="assets/css/style.css">

<!-- HERO SECTION - latar item -->
<div class="hero bg-dark text-white text-center py-5" style="background-color: #000;">
    <div style="padding: 60px 20px;">
        <h1 class="display-4">SMK 64 JAKARTA</h1>
        <p class="lead">"Sekolah Hebat, Siswa Hebat"</p>
    </div>
</div>

<div class="container mt-5">
    <h2 class="text-center mb-4">Berita Terbaru</h2>
    <div class="row g-4">
        <?php while ($row = mysqli_fetch_assoc($berita)) : ?>
        <div class="col-md-4">
            <div class="card">
                <img src="assets/img/<?= $row['gambar'] ?>" class="card-img-top" alt="gambar">
                <div class="card-body">
                    <h5 class="card-title"><?= $row['judul'] ?></h5>
                    <p class="card-text"><?= substr(strip_tags($row['isi']), 0, 100) ?>...</p>
                    <a href="detailberita.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'partials/footer.php'; ?>

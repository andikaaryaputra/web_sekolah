<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';
$berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        td:nth-child(4) {
            white-space: pre-wrap;
            max-width: 300px;
        }
        body { background-color: #f8f9fa; }
        .table-wrapper {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin-top: 40px;
        }
        .img-thumbnail {
            max-width: 120px;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="table-wrapper">
        <h3 class="mb-4">Daftar Berita</h3>

        <div class="mb-3 d-flex justify-content-between">
            <a href="tambah_berita.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Berita
            </a>
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard
            </a>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Isi</th>
                    <th>Aksi</th>
                    <th>Gambar</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($berita)) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= $row['tanggal']; ?></td>
                    <td><?= nl2br(htmlspecialchars($row['isi'])); ?></td>
                    <td class="text-center">
                        <a href="edit_berita.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning mb-1">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="hapus_berita.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin ingin hapus?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                    <td class="text-center">
                        <?php if ($row['gambar']) : ?>
                            <img src="../assets/img/<?= $row['gambar'] ?>" alt="Gambar Berita" class="img-thumbnail">
                        <?php else : ?>
                            <small class="text-muted">Tidak Ada</small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($berita) == 0): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada berita.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

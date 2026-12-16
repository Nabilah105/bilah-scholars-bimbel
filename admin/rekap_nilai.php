<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = "SELECT hasil_ujian.*, users.nama, users.kelas 
          FROM hasil_ujian 
          JOIN users ON hasil_ujian.id_user = users.id 
          ORDER BY hasil_ujian.skor DESC, hasil_ujian.tanggal DESC";

$data_nilai = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Nilai & Leaderboard — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shield-lock-fill text-success me-2"></i>Bilah Scholars <span class="badge bg-success ms-1">Admin</span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
            <a href="../logout.php" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Yakin ingin keluar?');">
                Keluar
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line-fill me-2"></i>Rekap Nilai & Peringkat Siswa</h5>
            <span class="badge bg-light text-primary rounded-pill px-3 py-2">
                Total Pengerjaan: <?= mysqli_num_rows($data_nilai); ?>
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Peringkat</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Mata Pelajaran</th>
                            <th>Skor Akhir</th>
                            <th class="pe-4">Waktu Pengerjaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data_nilai) == 0) : ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada siswa yang mengerjakan latihan atau tryout.
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php $rank = 1; while ($row = mysqli_fetch_assoc($data_nilai)) : ?>
                            <tr>
                                <td class="ps-4 fw-bold">
                                    <?php if ($rank == 1) : ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-trophy-fill me-1"></i>1</span>
                                    <?php else : ?>
                                        <?= $rank; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['kelas']); ?></td>
                                <td>
                                    <?php if ($row['kategori'] == 'tryout') : ?>
                                        <span class="badge bg-warning-subtle text-dark border border-warning">Tryout</span>
                                    <?php else : ?>
                                        <span class="badge bg-success-subtle text-success">Latihan</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['mapel']); ?></td>
                                <td>
                                    <span class="fw-bold fs-6 <?= ($row['skor'] >= 75) ? 'text-success' : 'text-danger'; ?>">
                                        <?= $row['skor']; ?>
                                    </span>
                                </td>
                                <td class="text-muted small pe-4"><?= $row['tanggal']; ?></td>
                            </tr>
                            <?php $rank++; endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
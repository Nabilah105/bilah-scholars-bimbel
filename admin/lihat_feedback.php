<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = "SELECT feedback_guru.*, users.nama AS nama_siswa, users.kelas 
          FROM feedback_guru 
          JOIN users ON feedback_guru.id_user = users.id 
          ORDER BY feedback_guru.tanggal DESC";

$data_feedback = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Siswa — Bilah Scholars</title>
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
        <div class="card-header bg-warning text-dark rounded-top-4 py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-chat-left-quote-fill me-2"></i>Evaluasi & Feedback dari Siswa</h5>
            <span class="badge bg-dark text-white rounded-pill px-3 py-2">
                Total Masukan: <?= mysqli_num_rows($data_feedback); ?>
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Siswa</th>
                            <th>Nama Guru / Mentor</th>
                            <th>Kejelasan Materi</th>
                            <th>Interaksi Kelas</th>
                            <th>Komentar / Saran</th>
                            <th class="pe-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data_feedback) == 0) : ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada feedback yang dikirimkan oleh siswa.
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($data_feedback)) : ?>
                            <tr>
                                <td class="ps-4"><?= $no++; ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($row['nama_siswa']); ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['kelas']); ?></small>
                                </td>
                                <td class="fw-semibold text-success"><?= htmlspecialchars($row['nama_guru']); ?></td>
                                <td>
                                    <span class="badge bg-warning-subtle text-dark border border-warning px-2 py-1">
                                        <i class="bi bi-star-fill text-warning me-1"></i> <?= $row['kejelasan_materi']; ?> / 5
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-dark border border-info px-2 py-1">
                                        <i class="bi bi-star-fill text-info me-1"></i> <?= $row['interaksi_kelas']; ?> / 5
                                    </span>
                                </td>
                                <td style="max-width: 300px;"><?= htmlspecialchars($row['komentar']); ?></td>
                                <td class="text-muted small pe-4"><?= $row['tanggal']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$nama_admin = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<!-- Navbar Admin -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shield-lock-fill text-success me-2"></i>Bilah Scholars <span class="badge bg-success ms-1">Admin / Guru</span>
        </a>
        <div class="d-flex align-items-center gap-3 text-white">
            <span class="small">Mentor: <strong><?= htmlspecialchars($nama_admin); ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="return confirm('Yakin ingin keluar?');">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </a>
        </div>
    </div>
</nav>

<!-- Konten Utama Dashboard Admin -->
<div class="container py-5">
    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm mb-4 border-start border-dark border-5">
        <h3 class="fw-bold mb-1">Panel Kendali Mentor & Admin</h3>
        <p class="text-muted mb-0">Kelola bank soal latihan, paket tryout, pantau nilai siswa, serta tinjau evaluasi pembelajaran.</p>
    </div>

    <!-- 3 Menu Utama POV Admin -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-success-subtle text-success p-2 rounded-3 mb-3"><i class="bi bi-database-fill-gear fs-4"></i></span>
                    <h5 class="fw-bold">Kelola Bank Soal</h5>
                    <p class="text-muted small">Tambah, ubah, dan hapus soal untuk mode Latihan Mapel maupun Tryout.</p>
                    <a href="kelola_soal.php" class="btn btn-dark btn-sm rounded-pill px-3">Buka Bank Soal</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-primary-subtle text-primary p-2 rounded-3 mb-3"><i class="bi bi-bar-chart-line-fill fs-4"></i></span>
                    <h5 class="fw-bold">Rekap Nilai & Leaderboard</h5>
                    <p class="text-muted small">Pantau riwayat pengerjaan ujian, rincian jawaban, dan peringkat siswa.</p>
                    <a href="rekap_nilai.php" class="btn btn-primary btn-sm rounded-pill px-3">Lihat Rekap</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-warning-subtle text-warning p-2 rounded-3 mb-3"><i class="bi bi-chat-left-quote-fill fs-4"></i></span>
                    <h5 class="fw-bold">Feedback Siswa</h5>
                    <p class="text-muted small">Baca rating dan catatan evaluasi dari siswa terhadap kualitas pengajaran.</p>
                    <a href="lihat_feedback.php" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold">Baca Feedback</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
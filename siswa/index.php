<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$nama_siswa = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<!-- Navbar Siswa -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Bilah Scholars <span class="badge bg-light text-success ms-1">Siswa</span>
        </a>
        <div class="d-flex align-items-center gap-3 text-white">
            <span class="small">Halo, <strong><?= htmlspecialchars($nama_siswa); ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="return confirm('Yakin ingin keluar?');">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </a>
        </div>
    </div>
</nav>

<!-- Konten Utama Dashboard Siswa -->
<div class="container py-5">
    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm mb-4 border-start border-success border-5">
        <h3 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($nama_siswa); ?>!</h3>
        <p class="text-muted mb-0">Pilih menu belajar di bawah ini untuk mulai mengasah kemampuanmu hari ini.</p>
    </div>

    <!-- 4 Menu Utama POV Siswa -->
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-success-subtle text-success p-2 rounded-3 mb-3"><i class="bi bi-journal-text fs-4"></i></span>
                    <h5 class="fw-bold">Latihan Soal Mapel</h5>
                    <p class="text-muted small">Kerjakan soal per mata pelajaran secara santai tanpa batas waktu.</p>
                    <a href="latihan.php" class="btn btn-success btn-sm rounded-pill px-3">Mulai Latihan</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-warning-subtle text-warning p-2 rounded-3 mb-3"><i class="bi bi-stopwatch fs-4"></i></span>
                    <h5 class="fw-bold">Simulasi Tryout (TO)</h5>
                    <p class="text-muted small">Uji kesiapan ujian dengan hitung mundur timer otomatis.</p>
                    <a href="tryout.php" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold">Mulai Tryout</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-primary-subtle text-primary p-2 rounded-3 mb-3"><i class="bi bi-trophy fs-4"></i></span>
                    <h5 class="fw-bold">Leaderboard Skor</h5>
                    <p class="text-muted small">Lihat peringkat skormu dibandingkan seluruh siswa aktif.</p>
                    <a href="leaderboard.php" class="btn btn-primary btn-sm rounded-pill px-3">Lihat Peringkat</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <span class="badge bg-info-subtle text-info p-2 rounded-3 mb-3"><i class="bi bi-chat-square-heart fs-4"></i></span>
                    <h5 class="fw-bold">Evaluasi & Profil</h5>
                    <p class="text-muted small">Kirim masukan untuk mentor dan perbarui data profil akunmu.</p>
                    <a href="feedback.php" class="btn btn-outline-success btn-sm rounded-pill px-3">Beri Feedback</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
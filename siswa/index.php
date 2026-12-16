<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$nama_siswa = $_SESSION['nama'];
$id_user    = $_SESSION['id'];

// Hitung statistik ringkas siswa untuk ditampilkan di kartu
$jml_soal      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM soal"));
$riwayat_saya  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM hasil_ujian WHERE id_user = '$id_user'"));
$feedback_saya = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM feedback_guru WHERE id_user = '$id_user'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa — Bilah Scholars</title>
    <link href="../assets/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/style.css" rel="stylesheet">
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

    <div class="row g-4">
        <!-- KARTU 1: LATIHAN SOAL MAPEL -->
        <div class="col-md-4">
            <div class="cause-card h-100 d-flex flex-column">
                <div class="cause-img">
                    <img src="../image/program1.jpg" alt="Latihan Soal Mapel" loading="lazy">
                    <span class="cause-tag">Mode Santai</span>
                </div>
                <div class="cause-body d-flex flex-column flex-grow-1">
                    <h5 class="font-display fw-bold">Latihan Soal Mapel</h5>
                    <p class="text-muted small mb-3">Kerjakan soal Matematika dan Bahasa Inggris secara santai tanpa batas waktu lengkap dengan pembahasannya.</p>
                    <div class="cause-progress-track mb-2">
                        <div class="cause-progress-fill" style="width: 80%;"></div>
                    </div>
                  
                    <a href="latihan.php" class="cause-donate d-block text-center text-decoration-none mt-auto">
                        Mulai Latihan <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- KARTU 2: LEADERBOARD SKOR -->
        <div class="col-md-4">
            <div class="cause-card h-100 d-flex flex-column">
                <div class="cause-img">
                    <img src="../image/program3.jpg" alt="Leaderboard Skor" loading="lazy">
                    <span class="cause-tag">Peringkat</span>
                </div>
                <div class="cause-body d-flex flex-column flex-grow-1">
                    <h5 class="font-display fw-bold">Leaderboard Skor</h5>
                    <p class="text-muted small mb-3">Lihat peringkat skormu dibandingkan seluruh siswa aktif yang mengikuti latihan di Bilah Scholars.</p>
                    <div class="cause-progress-track mb-2">
                        <div class="cause-progress-fill" style="width: 75%;"></div>
                    </div>
                 
                    <a href="leaderboard.php" class="cause-donate d-block text-center text-decoration-none mt-auto">
                        Lihat Peringkat <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- KARTU 3: EVALUASI & FEEDBACK MENTOR -->
        <div class="col-md-4">
            <div class="cause-card h-100 d-flex flex-column">
                <div class="cause-img">
                    <img src="../image/program4.jpg" alt="Evaluasi & Feedback" loading="lazy">
                    <span class="cause-tag">Evaluasi</span>
                </div>
                <div class="cause-body d-flex flex-column flex-grow-1">
                    <h5 class="font-display fw-bold">Evaluasi & Feedback</h5>
                    <p class="text-muted small mb-3">Berikan penilaian kejelasan materi, interaksi kelas, dan saran untuk peningkatan belajar bersama mentor.</p>
                    <div class="cause-progress-track mb-2">
                        <div class="cause-progress-fill" style="width: 90%;"></div>
                    </div>
                  
                    <a href="feedback.php" class="cause-donate d-block text-center text-decoration-none mt-auto">
                        Beri Feedback <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/bootstrap.bundle.min.js"></script>
</body>
</html>
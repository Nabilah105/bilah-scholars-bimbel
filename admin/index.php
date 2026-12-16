<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$nama_admin = $_SESSION['nama'];

// Hitung jumlah data dari database untuk ditampilkan di kartu
$jml_soal     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM soal"));
$jml_nilai    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM hasil_ujian"));
$jml_feedback = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM feedback_guru"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Bilah Scholars</title>
    <link href="../assets/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/style.css" rel="stylesheet">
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

<div class="container py-5">
    <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm mb-4 border-start border-dark border-5">
        <h3 class="fw-bold mb-1">Panel Kendali Mentor & Admin</h3>
        <p class="text-muted mb-0">Kelola bank soal latihan, pantau nilai & leaderboard siswa, serta tinjau evaluasi pembelajaran.</p>
    </div>

    <div class="row g-4">
        <!-- KARTU 1: KELOLA BANK SOAL -->
        <div class="col-md-4">
            <div class="cause-card h-100 d-flex flex-column">
                <div class="cause-img">
                    <img src="../image/program1.jpg" alt="Kelola Bank Soal" loading="lazy">
                    <span class="cause-tag">Bank Soal</span>
                </div>
                <div class="cause-body d-flex flex-column flex-grow-1">
                    <h5 class="font-display fw-bold">Kelola Bank Soal</h5>
                    <p class="text-muted small mb-3">Tambah, ubah, dan hapus soal latihan untuk mata pelajaran Matematika dan Bahasa Inggris.</p>
                    <div class="cause-progress-track mb-2">
                        <div class="cause-progress-fill" style="width: 80%;"></div>
                    </div>
   <a href="kelola_soal.php" class="cause-donate d-block text-center text-decoration-none mt-auto">
    Buka Bank Soal <i class="bi bi-arrow-right ms-1"></i>
</a>
                </div>
            </div>
        </div>

        <!-- KARTU 2: REKAP NILAI & LEADERBOARD -->
        <div class="col-md-4">
            <div class="cause-card h-100 d-flex flex-column">
                <div class="cause-img">
                    <img src="../image/program3.jpg" alt="Rekap Nilai & Leaderboard" loading="lazy">
                    <span class="cause-tag">Peringkat</span>
                </div>
                <div class="cause-body d-flex flex-column flex-grow-1">
                    <h5 class="font-display fw-bold">Rekap Nilai & Leaderboard</h5>
                    <p class="text-muted small mb-3">Pantau riwayat pengerjaan latihan siswa dan peringkat nilai tertinggi dari seluruh peserta.</p>
                    <div class="cause-progress-track mb-2">
                        <div class="cause-progress-fill" style="width: 75%;"></div>
                    </div>
                  
                    <a href="rekap_nilai.php" class="cause-donate d-block text-center text-decoration-none mt-auto">
    Lihat Rekap <i class="bi bi-arrow-right ms-1"></i>
</a>
                </div>
            </div>
        </div>

        <!-- KARTU 3: FEEDBACK SISWA (TERPISAH) -->
        <div class="col-md-4">
            <div class="cause-card h-100 d-flex flex-column">
                <div class="cause-img">
                   <img src="../image/program4.jpg" alt="Rekap Nilai & Leaderboard" loading="lazy">
                    <span class="cause-tag">Peringkat</span>
                </div>
                <div class="cause-body d-flex flex-column flex-grow-1">
                    <h5 class="font-display fw-bold">Feedback Siswa</h5>
                    <p class="text-muted small mb-3">Baca rating dan catatan evaluasi dari siswa terhadap kualitas pengajaran mentor.</p>
                    <div class="cause-progress-track mb-2">
                        <div class="cause-progress-fill" style="width: 90%;"></div>
                    </div>
                
                    <a href="lihat_feedback.php" class="cause-donate d-block text-center text-decoration-none mt-auto">
                        Baca Feedback <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/bootstrap.bundle.min.js"></script>
</body>
</html>
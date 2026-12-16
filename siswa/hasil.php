<?php
session_start();
require '../koneksi.php';

$id_hasil = $_GET['id'];

// 1.
$hasil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hasil_ujian WHERE id = '$id_hasil'"));

// 2.
$detail = mysqli_query($conn, "SELECT detail_jawaban.*, soal.pertanyaan, soal.kunci_jawaban, soal.pembahasan 
                               FROM detail_jawaban 
                                JOIN soal ON detail_jawaban.id_soal = soal.id 
                               WHERE detail_jawaban.id_hasil = '$id_hasil'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil & Pembahasan — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 800px;">
    <!-- Kartu Skor -->
    <div class="card p-4 text-center border-0 shadow-sm rounded-4 mb-4">
        <h5 class="text-muted">Skor <?= ucfirst($hasil['kategori']); ?> — <?= $hasil['mapel']; ?></h5>
        <h1 class="display-2 fw-bold text-success"><?= $hasil['skor']; ?></h1>
        <div class="mt-2">
            <a href="leaderboard.php" class="btn btn-primary rounded-pill px-4">Lihat Leaderboard</a>
            <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Dashboard</a>
        </div>
    </div>

    <?php $no = 1; while ($d = mysqli_fetch_assoc($detail)) : ?>
    <div class="card p-4 border-0 shadow-sm rounded-4 mb-3">
        <p class="fw-bold mb-1"><?= $no++; ?>. <?= $d['pertanyaan']; ?></p>
        <p class="small mb-2">
            Jawabanmu: <strong><?= $d['jawaban_siswa']; ?></strong> | 
            Kunci: <strong class="text-success"><?= $d['kunci_jawaban']; ?></strong>
            <?= ($d['is_benar'] == 1) ? '<span class="badge bg-success ms-2">Benar</span>' : '<span class="badge bg-danger ms-2">Salah</span>'; ?>
        </p>
        <div class="alert alert-light border small mb-0">
            <strong>Pembahasan:</strong> <?= $d['pembahasan']; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>
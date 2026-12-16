<?php
session_start();
require '../koneksi.php';

if ($_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}

// 1. JIKA TOMBOL KUMPULKAN JAWABAN DITEKAN
if (isset($_POST['submit'])) {
    $id_user = $_SESSION['id'];
    $mapel   = $_POST['mapel'];
    $jawaban = $_POST['jawaban'];

    $ambil_soal = mysqli_query($conn, "SELECT * FROM soal WHERE mapel = '$mapel'");
    $total_soal = mysqli_num_rows($ambil_soal);
    $benar      = 0;

    // Simpan riwayat ujian dulu (skor awal 0, kategori 'Mapel')
    mysqli_query($conn, "INSERT INTO hasil_ujian (id_user, kategori, mapel, skor, tanggal) 
                         VALUES ('$id_user', 'Mapel', '$mapel', 0, NOW())");
    $id_hasil = mysqli_insert_id($conn);

    // Cocokkan tiap jawaban & simpan ke detail_jawaban
    while ($s = mysqli_fetch_assoc($ambil_soal)) {
        $id_soal  = $s['id'];
        $jwb_user = $jawaban[$id_soal] ?? '-';
        $status   = ($jwb_user == $s['kunci_jawaban']) ? 1 : 0;
        $benar   += $status;

        mysqli_query($conn, "INSERT INTO detail_jawaban (id_hasil, id_soal, jawaban_siswa, is_benar) 
                             VALUES ('$id_hasil', '$id_soal', '$jwb_user', '$status')");
    }

    // Hitung skor akhir & update hasil_ujian
    $skor = ($total_soal > 0) ? round(($benar / $total_soal) * 100) : 0;
    mysqli_query($conn, "UPDATE hasil_ujian SET skor = '$skor' WHERE id = '$id_hasil'");

    header("Location: hasil.php?id=$id_hasil");
    exit;
}

// 2. AMBIL DAFTAR MAPEL & SOALNYA LANGSUNG
$list_mapel  = mysqli_query($conn, "SELECT DISTINCT mapel FROM soal");
$pertama     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT mapel FROM soal LIMIT 1"));
$mapel_aktif = $_GET['mapel'] ?? ($pertama['mapel'] ?? '');
$daftar_soal = mysqli_query($conn, "SELECT * FROM soal WHERE mapel = '$mapel_aktif'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Soal — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <a class="navbar-brand fw-bold" href="index.php">Bilah Scholars (Siswa)</a>
    <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill">Kembali</a>
</nav>

<div class="container py-4" style="max-width: 800px;">
    <!-- Form Pilih Mapel -->
    <form method="GET" class="card p-3 border-0 shadow-sm rounded-4 mb-4 d-flex flex-row gap-2">
        <select name="mapel" class="form-select" required>
            <?php while ($m = mysqli_fetch_assoc($list_mapel)) : ?>
                <option value="<?= $m['mapel']; ?>" <?= ($mapel_aktif == $m['mapel']) ? 'selected' : ''; ?>>
                    <?= $m['mapel']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-success px-4">Tampilkan</button>
    </form>

    <!-- Daftar Soal -->
    <?php if (mysqli_num_rows($daftar_soal) > 0) : ?>
    <form method="POST">
        <input type="hidden" name="mapel" value="<?= $mapel_aktif; ?>">

        <?php $no = 1; while ($s = mysqli_fetch_assoc($daftar_soal)) : ?>
        <div class="card p-4 border-0 shadow-sm rounded-4 mb-3">
            <p class="fw-bold"><?= $no++; ?>. <?= $s['pertanyaan']; ?></p>
            <?php foreach (['A' => 'opsi_a', 'B' => 'opsi_b', 'C' => 'opsi_c', 'D' => 'opsi_d'] as $huruf => $kolom) : ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jawaban[<?= $s['id']; ?>]" value="<?= $huruf; ?>" required>
                    <label class="form-check-label"><?= $huruf; ?>. <?= $s[$kolom]; ?></label>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endwhile; ?>

        <button type="submit" name="submit" class="btn btn-success btn-lg rounded-pill px-5">Kumpulkan Jawaban</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
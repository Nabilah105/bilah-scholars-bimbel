<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}

// Simpan feedback saat tombol Kirim ditekan
if (isset($_POST['kirim_feedback'])) {
    $id_user          = $_SESSION['id'];
    $nama_guru        = htmlspecialchars($_POST['nama_guru']);
    $kejelasan_materi = $_POST['kejelasan_materi'];
    $interaksi_kelas  = $_POST['interaksi_kelas'];
    $komentar         = htmlspecialchars($_POST['komentar']);

    $sql = "INSERT INTO feedback_guru (id_user, nama_guru, kejelasan_materi, interaksi_kelas, komentar, tanggal) 
            VALUES ('$id_user', '$nama_guru', '$kejelasan_materi', '$interaksi_kelas', '$komentar', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Terima kasih! Evaluasi berhasil dikirim ke Admin.');
                document.location.href = 'index.php';
              </script>";
        exit;
    } else {
        echo "Gagal mengirim feedback: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Evaluasi & Feedback Guru — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <a class="navbar-brand fw-bold" href="index.php">Bilah Scholars (Siswa)</a>
    <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill">Dashboard</a>
</nav>

<div class="container py-4" style="max-width: 600px;">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold mb-1">Evaluasi & Feedback Mentor</h4>
        <p class="text-muted small mb-4">Masukanmu akan langsung diterima oleh Admin/Guru untuk peningkatan pembelajaran.</p>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Guru / Mentor</label>
                <input type="text" name="nama_guru" class="form-control" placeholder="Contoh: Kak Nabilah / Guru Matematika" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Rating Kejelasan Materi (1–5)</label>
                    <select name="kejelasan_materi" class="form-select" required>
                        <option value="5">5 - Sangat Jelas</option>
                        <option value="4">4 - Jelas</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang Jelas</option>
                        <option value="1">1 - Tidak Jelas</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Rating Interaksi Kelas (1–5)</label>
                    <select name="interaksi_kelas" class="form-select" required>
                        <option value="5">5 - Sangat Interaktif</option>
                        <option value="4">4 - Interaktif</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang Interaktif</option>
                        <option value="1">1 - Pasif</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Komentar & Saran</label>
                <textarea name="komentar" class="form-control" rows="3" placeholder="Tuliskan pesan atau saran belajarmu..." required></textarea>
            </div>

            <button type="submit" name="kirim_feedback" class="btn btn-success w-100 rounded-pill py-2 fw-semibold">
                Kirim Evaluasi
            </button>
        </form>
    </div>
</div>

</body>
</html>
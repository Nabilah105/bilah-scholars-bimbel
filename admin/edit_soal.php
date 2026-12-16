<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// 1
if (!isset($_GET['id'])) {
    header("Location: kelola_soal.php");
    exit;
}

$id_soal = $_GET['id'];
$ambil   = mysqli_query($conn, "SELECT * FROM soal WHERE id = '$id_soal'");
$soal    = mysqli_fetch_assoc($ambil);

if (!$soal) {
    header("Location: kelola_soal.php");
    exit;
}

// 2
if (isset($_POST['update_soal'])) {
    $kategori      = $_POST['kategori'];
    $mapel         = htmlspecialchars($_POST['mapel']);
    $pertanyaan    = htmlspecialchars($_POST['pertanyaan']);
    $opsi_a        = htmlspecialchars($_POST['opsi_a']);
    $opsi_b        = htmlspecialchars($_POST['opsi_b']);
    $opsi_c        = htmlspecialchars($_POST['opsi_c']);
    $opsi_d        = htmlspecialchars($_POST['opsi_d']);
    $kunci_jawaban = $_POST['kunci_jawaban'];
    $pembahasan    = htmlspecialchars($_POST['pembahasan']);

    $query = "UPDATE soal SET 
                kategori      = '$kategori',
                mapel         = '$mapel',
                pertanyaan    = '$pertanyaan',
                opsi_a        = '$opsi_a',
                opsi_b        = '$opsi_b',
                opsi_c        = '$opsi_c',
                opsi_d        = '$opsi_d',
                kunci_jawaban = '$kunci_jawaban',
                pembahasan    = '$pembahasan'
              WHERE id = '$id_soal'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Perubahan soal berhasil disimpan!');
                document.location.href = 'kelola_soal.php';
              </script>";
        exit;
    } else {
        echo "Gagal memperbarui soal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Soal — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shield-lock-fill text-success me-2"></i>Bilah Scholars <span class="badge bg-success ms-1">Admin</span>
        </a>
        <a href="kelola_soal.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Bank Soal
        </a>
    </div>
</nav>

<div class="container py-4">
    <div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 850px;">
        <div class="card-header bg-primary text-white rounded-top-4 py-3 px-4">
            <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Soal #<?= $soal['id']; ?></h5>
        </div>
        <div class="card-body p-4">
            <form action="" method="POST">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Kategori Mode</label>
                        <select name="kategori" class="form-select" required>
                            <option value="latihan" <?= ($soal['kategori'] == 'latihan') ? 'selected' : ''; ?>>Latihan Soal Mapel</option>
                            <option value="tryout" <?= ($soal['kategori'] == 'tryout') ? 'selected' : ''; ?>>Simulasi Tryout (TO)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Mata Pelajaran</label>
                        <select name="Mapel" class="form-select" required>
                            <option value="Matematika" <?= ($soal['Mapel'] == 'Matematika') ? 'selected' : ''; ?>>Matematika</option>
                            <option value="Bahasa Inggris" <?= ($soal['Mapel'] == 'Bahasa Inggris') ? 'selected' : ''; ?>>Bahasa Inggris</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Kunci Jawaban Benar</label>
                        <select name="kunci_jawaban" class="form-select" required>
                            <option value="A" <?= ($soal['kunci_jawaban'] == 'A') ? 'selected' : ''; ?>>Opsi A</option>
                            <option value="B" <?= ($soal['kunci_jawaban'] == 'B') ? 'selected' : ''; ?>>Opsi B</option>
                            <option value="C" <?= ($soal['kunci_jawaban'] == 'C') ? 'selected' : ''; ?>>Opsi C</option>
                            <option value="D" <?= ($soal['kunci_jawaban'] == 'D') ? 'selected' : ''; ?>>Opsi D</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Pertanyaan Soal</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" required><?= htmlspecialchars($soal['pertanyaan']); ?></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan A</label>
                        <input type="text" name="opsi_a" class="form-control" value="<?= htmlspecialchars($soal['opsi_a']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan B</label>
                        <input type="text" name="opsi_b" class="form-control" value="<?= htmlspecialchars($soal['opsi_b']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan C</label>
                        <input type="text" name="opsi_c" class="form-control" value="<?= htmlspecialchars($soal['opsi_c']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan D</label>
                        <input type="text" name="opsi_d" class="form-control" value="<?= htmlspecialchars($soal['opsi_d']); ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Pembahasan Jawaban</label>
                    <textarea name="pembahasan" class="form-control" rows="2" required><?= htmlspecialchars($soal['pembahasan']); ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="update_soal" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                    <a href="kelola_soal.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
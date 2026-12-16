<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../login.php");
    exit;
}

// Ambil peringkat skor dari hasil_ujian digabung (JOIN) dengan tabel users
$query = "SELECT hasil_ujian.*, users.nama, users.kelas 
          FROM hasil_ujian 
          JOIN users ON hasil_ujian.id_user = users.id 
          ORDER BY hasil_ujian.skor DESC, hasil_ujian.tanggal DESC";

$peringkat = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Leaderboard — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success px-4">
    <a class="navbar-brand fw-bold" href="index.php">Bilah Scholars (Siswa)</a>
    <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill">Dashboard</a>
</nav>

<div class="container py-4" style="max-width: 850px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 py-3 px-4">
            <h5 class="mb-0 fw-bold"><i class="bi bi-trophy-fill text-warning me-2"></i>Papan Peringkat (Leaderboard)</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Rank</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th class="pe-4">Skor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; while ($row = mysqli_fetch_assoc($peringkat)) : ?>
                    <tr class="<?= ($row['id_user'] == $_SESSION['id']) ? 'table-success' : ''; ?>">
                        <td class="ps-4 fw-bold"><?= $rank++; ?></td>
                        <td class="fw-semibold">
                            <?= htmlspecialchars($row['nama']); ?>
                            <?= ($row['id_user'] == $_SESSION['id']) ? '<span class="badge bg-success ms-1">Kamu</span>' : ''; ?>
                        </td>
                        <td><?= htmlspecialchars($row['kelas']); ?></td>
                        <td><?= htmlspecialchars($row['mapel']); ?></td>
                        <td class="pe-4 fw-bold text-primary fs-5"><?= $row['skor']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
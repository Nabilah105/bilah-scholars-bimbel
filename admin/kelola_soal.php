<?php
session_start();
require '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') { // cek apakah user sudah login dan memiliki role admin
    header("Location: ../login.php");
    exit;
}

// 1
if (isset($_POST['simpan_soal'])) {
    $kategori      = $_POST['kategori'];
    $Mapel         = htmlspecialchars($_POST['Mapel']);
    $pertanyaan    = htmlspecialchars($_POST['pertanyaan']);
    $opsi_a        = htmlspecialchars($_POST['opsi_a']);
    $opsi_b        = htmlspecialchars($_POST['opsi_b']);
    $opsi_c        = htmlspecialchars($_POST['opsi_c']);
    $opsi_d        = htmlspecialchars($_POST['opsi_d']);
    $kunci_jawaban = $_POST['kunci_jawaban'];
    $pembahasan    = htmlspecialchars($_POST['pembahasan']);

    $query = "INSERT INTO soal (kategori, Mapel, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, kunci_jawaban, pembahasan) 
              VALUES ('$kategori', '$Mapel', '$pertanyaan', '$opsi_a', '$opsi_b', '$opsi_c', '$opsi_d', '$kunci_jawaban', '$pembahasan')";

    if (mysqli_query($conn, $query)) { // jika berhasil menyimpan soal ke database
        echo "<script>
                alert('Soal baru berhasil ditambahkan!');
                document.location.href = 'kelola_soal.php';   
              </script>"; //redirect ke halaman kelola_soal.php setelah berhasil menyimpan
        exit; 
    } else {
        echo "Gagal menyimpan soal: " . mysqli_error($conn); // tampilkan error jika gagal menyimpan
    }
}

// 2
if (isset($_GET['hapus'])) { // cek apakah ada parameter "hapus" di URL
    $id_hapus = $_GET['hapus']; // ambil id soal yang akan dihapus
    mysqli_query($conn, "DELETE FROM soal WHERE id = '$id_hapus'"); // hapus soal dari database
    echo "<script>
            alert('Soal berhasil dihapus!');
            document.location.href = 'kelola_soal.php';
          </script>"; // redirect ke halaman kelola_soal.php setelah berhasil menghapus
    exit; //hentikan eksekusi script setelah menghapus soal
}

// 3
$data_soal = mysqli_query($conn, "SELECT * FROM soal ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bank Soal — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">

<!-- Navbar Admin -->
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

    <!-- FORM TAMBAH SOAL -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-success text-white rounded-top-4 py-3 px-4">
            <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Soal Baru</h5>
        </div>
        <div class="card-body p-4">
            <form action="" method="POST">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Kategori Mode</label>
                        <select name="kategori" class="form-select" required>
                            <option value="latihan">Latihan Soal Mapel</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Mata Pelajaran</label>
                        <select name="Mapel" class="form-select" required>
                            <option value="Matematika">Matematika</option>
                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Kunci Jawaban Benar</label>
                        <select name="kunci_jawaban" class="form-select" required>
                            <option value="A">Opsi A</option>
                            <option value="B">Opsi B</option>
                            <option value="C">Opsi C</option>
                            <option value="D">Opsi D</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Pertanyaan Soal</label>
                    <textarea name="pertanyaan" class="form-control" rows="3" placeholder="Tuliskan pertanyaan soal di sini..." required></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan A</label>
                        <input type="text" name="opsi_a" class="form-control" placeholder="Jawaban A" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan B</label>
                        <input type="text" name="opsi_b" class="form-control" placeholder="Jawaban B" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan C</label>
                        <input type="text" name="opsi_c" class="form-control" placeholder="Jawaban C" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Pilihan D</label>
                        <input type="text" name="opsi_d" class="form-control" placeholder="Jawaban D" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Pembahasan Jawaban</label>
                    <textarea name="pembahasan" class="form-control" rows="2" placeholder="Jelaskan cara penyelesaian atau alasan kunci jawaban benar..." required></textarea>
                </div>

                <button type="submit" name="simpan_soal" class="btn btn-success rounded-pill px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan ke Bank Soal
                </button>
            </form>
        </div>
    </div>

    <!-- TABEL DAFTAR BANK SOAL -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Daftar Bank Soal Tersimpan</h5>
            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2"> 

                Total: <?= mysqli_num_rows($data_soal); ?> Soal 
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Mode</th>
                            <th>Mapel</th>
                            <th>Pertanyaan</th>
                            <th>Kunci</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($data_soal)) : ?> 
                        <tr>
                            <td class="ps-4"><?= $no++; ?></td>
                            <td>
                                <?php if ($row['kategori'] === 'latihan') : ?>
                                    <span class="badge bg-success-subtle text-success">Latihan</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['mapel']); ?></td>
                            <td style="max-width: 350px;"><?= htmlspecialchars($row['pertanyaan']); ?></td>
                            <td><span class="badge bg-dark"><?= $row['kunci_jawaban']; ?></span></td>
                            <td class="text-center pe-4">
                                <a href="edit_soal.php?id=<?= $row['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    Edit
                                </a>
                                <a href="kelola_soal.php?hapus=<?= $row['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Hapus soal ini?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

</body>
</html>
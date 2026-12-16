<?php
session_start(); // untuk nyimpen data login
require 'koneksi.php';

if (isset($_POST['login'])) { // cek tombol login ditekan
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1
    $ambil = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user  = mysqli_fetch_assoc($ambil); // otomatis ambil data user dari database dan simpan ke array $user

    // 2
    if ($user && password_verify($password, $user['password'])) { // cek apakah password yang dimasukkan sama dengan password di database
        $_SESSION['login'] = true;
        $_SESSION['id']    = $user['id'];
        $_SESSION['nama']  = $user['nama'];
        $_SESSION['role']  = $user['role'];

        // 3
        if ($user['role'] == 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: siswa/index.php");
        }
        exit;
    }

    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun — Bilah Scholars</title>
    
    <!-- Panggil Bootstrap, Icons, dan CSS Template Hopewell agar gaya & font sama persis dengan index.php -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Sesuaikan path CSS template Hopewell di bawah ini dengan yang ada di <head> index.php kamu -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .page-auth {
            min-height: 100vh;
            background: linear-gradient(135deg, #f3faf6 0%, #ffffff 60%, #eef7f2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }
        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(25, 135, 84, 0.12);
            box-shadow: 0 18px 45px rgba(16, 42, 30, 0.07);
            padding: 40px 36px;
        }
        .brand-badge {
            width: 42px;
            height: 42px;
            background-color: #198754;
            color: #ffffff;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body class="page-auth">

    <div class="auth-card">
        <!-- Header Logo Bilah Scholars -->
        <div class="text-center mb-4">
            <a href="index.php" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-2">
                <span class="brand-badge">
                    <i class="bi bi-heart-fill"></i>
                </span>
                <span class="fw-bold fs-4 text-dark">Bilah <span class="text-success">Scholars</span></span>
            </a>
            <h4 class="fw-bold mt-2 mb-1">Selamat Datang Kembali</h4>
            <p class="text-muted small mb-0">Masuk dengan akunmu untuk melanjutkan pembelajaran atau mengelola soal.</p>
        </div>

        
<?php if (isset($error)) : ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 rounded-3 small" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>Username atau password yang kamu masukkan salah!</div>
                    </div>
<?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="username" id="username" class="form-control border-start-0 ps-0" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="login" class="btn btn-success rounded-pill py-2 fw-semibold">
                    Masuk Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </button>
                <a href="index.php" class="btn btn-outline-secondary rounded-pill py-2 small">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <p class="text-muted small mb-0">
                Belum punya akun siswa? 
                <a href="register.php" class="text-success fw-semibold text-decoration-none">Daftar Siswa di sini</a>
            </p>
        </div>
    </div>

</body>

</html>
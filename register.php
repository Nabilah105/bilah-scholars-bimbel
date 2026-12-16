<?php
session_start(); // untuk nyimpen data login 
require 'koneksi.php';

if (isset($_POST['register'])) { // cek apakah tombol register ditekan
    $nama     = htmlspecialchars($_POST['nama']); // htmlspecialchars biar aman dari XSS
    $username = htmlspecialchars($_POST['username']);
    $role     = $_POST['role']; // role bisa "siswa" atau "admin"
    $kelas    = htmlspecialchars($_POST['kelas']);
    $password = $_POST['password']; // password diacak sebelum disimpan ke database

    // 1
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'"); // cek apakah username sudah ada di database
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah dipakai! Gunakan username lain.');</script>";
    } else {
       
    // 2
        $pw_acak = password_hash($password, PASSWORD_DEFAULT); // password diacak sebelum disimpan ke database
        $query   = "INSERT INTO users (nama, username, password, role, kelas, foto) 
                    VALUES ('$nama', '$username', '$pw_acak', '$role', '$kelas', 'default.png')"; // simpan data user baru ke database

        if (mysqli_query($conn, $query)) {
            // 3
            $_SESSION['login'] = true;
            $_SESSION['id']    = mysqli_insert_id($conn); // Ambil ID user yang baru saja masuk
            $_SESSION['nama']  = $nama;
            $_SESSION['role']  = $role;

            // 4
            if ($role == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: siswa/index.php");
            }
            exit;
        } else {
            echo "Error database: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Bilah Scholars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
            padding: 36px 34px;
        }
    </style>
</head>
<body class="page-auth">

    <div class="auth-card">
        <div class="text-center mb-4">
            <h4 class="fw-bold mb-1">Daftar Akun <span class="text-success">Bilah Scholars</span></h4>
            <p class="text-muted small mb-0">Pilih peranmu: daftar langsung masuk ke dashboard.</p>
        </div>

        <form action="" method="post">
            <div class="mb-3">
                <label for="role" class="form-label fw-semibold small">Daftar Sebagai</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="siswa">Siswa</option>
                    <option value="admin">Guru (Admin)</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <label for="username" class="form-label fw-semibold small">Username</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Username unik" required>
                </div>
                <div class="col-md-6">
                    <label for="kelas" class="form-label fw-semibold small">Kelas (Isi - jika Guru)</label>
                    <input type="text" name="kelas" id="kelas" class="form-control" placeholder="Contoh: 12 IPA 1" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Buat password" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="register" class="btn btn-success rounded-pill py-2 fw-semibold">
                    Daftar & Langsung Masuk <i class="bi bi-arrow-right ms-1"></i>
                </button>
                <a href="login.php" class="btn btn-outline-secondary rounded-pill py-2 small">
                    Sudah punya akun? Login di sini
                </a>
            </div>
        </form>
    </div>

</body>
</html>
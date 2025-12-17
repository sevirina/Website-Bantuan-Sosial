<?php
include 'config/koneksi.php';
session_start();

$message = '';

function post($k){ return trim($_POST[$k] ?? ''); }

if (isset($_POST['register'])) {
    $nama      = post('nama');
    $email     = post('email');
    $username  = post('username');
    $password  = post('password');
    $password2 = post('password2');

    if ($nama === '' || $email === '' || $username === '' || $password === '') {
        $message = "<div class='alert alert-warning text-center'>Semua field wajib diisi.</div>";
    } elseif ($password !== $password2) {
        $message = "<div class='alert alert-warning text-center'>Konfirmasi password tidak cocok.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-warning text-center'>Format email tidak valid.</div>";
    } else {
        // Cek username / email sudah digunakan
        $stmt = $koneksi->prepare("SELECT id_admin FROM admin WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<div class='alert alert-warning text-center'>Username atau email sudah digunakan.</div>";
        } else {
            $stmt->close();

            $plain = $password;
            $status = 'Aktif';

            // Simpan ke tabel admin
            $ins = $koneksi->prepare("
                INSERT INTO admin (nama_admin, username, email, password, status)
                VALUES (?, ?, ?, ?, ?)
            ");
            $ins->bind_param("sssss", $nama, $username, $email, $plain, $status);
            $ins->execute();
            $ins->close();

            $message = "<div class='alert alert-success text-center'>
                Registrasi berhasil! <a href='login.php'>Login sekarang</a>.
            </div>";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registrasi Admin | BANSOS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/bg-bansos.png') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      position: relative;
    }
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.45);
      z-index: 0;
    }
    .register-card {
      position: relative;
      z-index: 1;
      background-color: #ffffff;
      border-radius: 14px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.3);
      width: 380px;
      max-width: 90%;
      padding: 25px 25px;
    }
    .register-card img { width: 65px; }
    .register-card h3 { color: #198754; font-weight: 700; margin-bottom: 5px; }
  </style>
</head>
<body>
  <div class="register-card">
    <div class="text-center mb-3">
      <img src="assets/logo.png" alt="Logo">
      <h3 class="mt-3 mb-0">Registrasi Admin</h3>
      <p class="text-muted">Sistem Pendataan Bantuan Sosial</p>
    </div>

    <?= $message ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Masukkan email aktif" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required minlength="4">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required minlength="6">
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password2" class="form-control" placeholder="Ulangi password" required>
      </div>

      <button name="register" class="btn btn-success w-100">Daftar</button>
    </form>

    <div class="text-center mt-3 small">
      Sudah punya akun? <a href="login.php" class="fw-bold">Login Sekarang</a>
    </div>
  </div>
</body>
</html>

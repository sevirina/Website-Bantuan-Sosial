<?php
session_start();
include 'config/koneksi.php';

$message = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $message = "<div class='alert alert-warning text-center'>Masukkan username dan password.</div>";
    } else {
        $stmt = $koneksi->prepare("SELECT id_admin, nama_admin, username, password, email, status 
                                   FROM admin 
                                   WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();

        if ($user && $user['status'] === 'Aktif') {
            if ($password === $user['password']) {
                $_SESSION['id_admin'] = $user['id_admin'];
                $_SESSION['nama_admin'] = $user['nama_admin'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];

                header('Location: index.php');
                exit;
            } else {
                $message = "<div class='alert alert-danger text-center'>Password salah.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger text-center'>Username tidak ditemukan atau akun tidak aktif.</div>";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login | BANSOS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('assets/bg-bansos.png') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
      font-family: "Poppins", sans-serif;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(2px);
      z-index: 0;
    }

    .login-wrapper {
      width: 420px;
      background: white;
      border-radius: 18px;
      padding: 40px 35px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      position: relative;
      z-index: 1;
      text-align: center;
    }

    .login-wrapper img {
      width: 70px;
      margin-bottom: 10px;
    }

    .title {
      font-size: 28px;
      font-weight: 700;
      color: #198754;
    }

    .subtitle {
      font-size: 14px;
      color: #666;
      margin-top: -5px;
    }

    .form-control {
      border-radius: 10px;
      height: 46px;
    }

    .btn-login {
      background-color: #198754;
      border-radius: 10px;
      height: 45px;
      font-size: 16px;
      font-weight: 600;
      color: white;
      border: none;
    }

    .btn-login:hover {
      background-color: #157347;
    }
  </style>
</head>
<body>

<div class="login-wrapper">
  <img src="assets/logo_bansos.png" alt="Logo">
  <div class="title">Login Admin</div>
  <div class="subtitle mb-4">Login hanya untuk Admin</div>
  <?= $message ?>

  <form method="post">
    <div class="text-start fw-semibold mb-1">Username</div>
    <input type="text" name="username" class="form-control mb-3" required>
    <div class="text-start fw-semibold mb-1">Password</div>
    <input type="password" name="password" class="form-control mb-4" required>
    <button type="submit" name="login" class="btn-login w-100 mb-3">Login</button>
  </form>
  <p class="text-muted small">Silakan login menggunakan akun admin yang telah terdaftar.</p>
</div>
</body>
</html>

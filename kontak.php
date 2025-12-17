<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - BANSOS</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
            padding-top: 100px;
        }

        /* NAVBAR SAMA PERSIS DASHBOARD */
        .navbar {
            background-color: #1c5b36;
            padding: 8px 50px;
            border-bottom: 3px solid #fff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 42px;
            width: auto;
            margin-right: 10px;
        }

        .navbar-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
            margin-bottom: -2px;
        }

        .navbar-subtitle {
            font-size: 13px;
            color: #cde9d2;
            margin-top: -2px;
        }

        .nav-link-custom {
            color: #ffffff !important;
            font-weight: 500;
            text-decoration: none;
            margin: 0 25px; /* 👉 Jarak diperbesar */
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .nav-link-custom i {
            font-size: 20px; /* 👉 Ukuran ikon dibesarkan */
            margin-right: 6px;
        }

        .nav-link-custom:hover {
            color: #a8e6cf !important;
        }

        .card-contact {
            border-radius: 15px;
            padding: 25px;
        }

        .contact-icon {
            font-size: 45px;
            color: #1c5b36;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
  <a class="navbar-brand" href="dashboard.php">
    <img src="assets/logo_bansos.png" alt="Logo">
    <div>
      <div class="navbar-title">BANSOS</div>
      <div class="navbar-subtitle">Sistem Pendataan Bantuan Sosial</div>
    </div>
  </a>

  <div class="d-flex align-items-center">

    <a href="dashboard.php" class="nav-link-custom">
      <i class="bi bi-house-fill"></i> Home
    </a>

    <a href="kontak.php" class="nav-link-custom">
      <i class="bi bi-telephone-fill"></i> Kontak
    </a>

    <?php if (isset($_SESSION['username'])): ?>
      <span class="ms-3 text-white">
        Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>
      </span>
      <a href="logout.php" class="btn btn-danger btn-sm ms-3">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    <?php else: ?>
      <a href="login.php" class="btn btn-success btn-sm ms-3">
        <i class="bi bi-door-open"></i> Login
      </a>
    <?php endif; ?>

  </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <h2 class="fw-bold mb-4 text-center">Kontak Layanan Bantuan Sosial</h2>

    <div class="card shadow-sm card-contact">

        <!-- Email -->
        <div class="row mb-4">
            <div class="col-md-2 text-center">
                <i class="bi bi-envelope-fill contact-icon"></i>
            </div>
            <div class="col-md-10">
                <h5 class="fw-bold">Email Resmi BANSOS</h5>
                <p class="mb-1">Silakan hubungi untuk pertanyaan atau pelaporan:</p>
                <p class="fw-semibold mb-0">📧 bansos.resmi@gmail.com</p>
            </div>
        </div>

        <hr>

        <!-- Hotline -->
        <div class="row mb-4">
            <div class="col-md-2 text-center">
                <i class="bi bi-telephone-fill contact-icon"></i>
            </div>
            <div class="col-md-10">
                <h5 class="fw-bold">Hotline BANSOS</h5>
                <p class="mb-1">Layanan cepat untuk laporan mendesak.</p>
                <p class="fw-semibold mb-0">📞 0812-3456-7890</p>
            </div>
        </div>

        <hr>

        <!-- Alamat -->
        <div class="row">
            <div class="col-md-2 text-center">
                <i class="bi bi-geo-alt-fill contact-icon"></i>
            </div>
            <div class="col-md-10">
                <h5 class="fw-bold">Alamat Kantor</h5>
                <p class="fw-semibold mb-0">
                    📍 Jl. Merdeka No. 45, Kantor BANSOS Kabupaten  
                    <br>Indonesia
                </p>
            </div>
        </div>

    </div>
</div>

<footer class="mt-4 text-center text-muted">
    © 2025 Sistem Bantuan Sosial - Kontak Resmi
</footer>

</body>
</html>

<?php 
session_start();
include __DIR__ . '/config/koneksi.php';

// 🚨 Cegah akses tanpa login
if (!isset($_SESSION['id_admin'])) {
  header("Location: login.php");
  exit;
}

// Pastikan koneksi aktif
if (!$koneksi) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil data statistik
$totalDesa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM desa"));
$totalBantuan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jenis_bantuan"));
$totalPenerima = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penerima"));
$totalTersalurkan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM penerima WHERE status_penyaluran='Sudah Diterima'"));

// 🔹 Filter dan sorting data penerima
$where = "1=1";

// Pencarian nama/NIK
if (!empty($_GET['keyword'])) {
  $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
  $where .= " AND (p.nama_penerima LIKE '%$keyword%' OR p.nik LIKE '%$keyword%')";
}

// Filter kategori
if (!empty($_GET['kategori'])) {
  $kategori = mysqli_real_escape_string($koneksi, $_GET['kategori']);
  $where .= " AND jb.kategori = '$kategori'";
}

// Filter desa
if (!empty($_GET['desa'])) {
  $desa = intval($_GET['desa']);
  $where .= " AND p.id_desa = $desa";
}

// 🔹 Urutan data
$order = "ORDER BY p.nama_penerima ASC";
if (!empty($_GET['sort'])) {
  switch ($_GET['sort']) {
    case 'nama_desc': $order = "ORDER BY p.nama_penerima DESC"; break;
    case 'tanggal_asc': $order = "ORDER BY p.tanggal_penyaluran ASC"; break;
    case 'tanggal_desc': $order = "ORDER BY p.tanggal_penyaluran DESC"; break;
  }
}

// 🔹 Query penerima + petugas
$queryPenerima = mysqli_query($koneksi, "
  SELECT p.*, d.nama_desa, jb.nama_bantuan, jb.kategori, pt.nama_petugas
  FROM penerima p
  LEFT JOIN desa d ON p.id_desa = d.id_desa
  LEFT JOIN jenis_bantuan jb ON p.id_jenis_bantuan = jb.id_jenis_bantuan
  LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
  WHERE $where
  $order
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - BANSOS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background-color: #f8f9fa; font-family: "Poppins", sans-serif; }

    .top-navbar {
      position: fixed; top: 0; left: 0; right: 0;
      height: 70px; background-color: #1c5b36; color: white;
      display: flex; justify-content: space-between; align-items: center;
      padding: 0 25px; z-index: 1000;
      border-bottom: 3px solid #ffffff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .btn-home {
      background-color: #ffffff; color: #1c5b36;
      border: none; font-weight: 600;
    }
    .btn-home:hover { background-color: #e8f5e9; }

    .sidebar {
      width: 230px; position: fixed; top: 70px; bottom: 0; left: 0;
      background-color: #1c5b36; color: white; padding-top: 20px;
    }
    .sidebar a {
      display: block; color: white; padding: 10px 20px;
      text-decoration: none; border-left: 4px solid transparent;
    }
    .sidebar a.active {
      background-color: #0d3b23; border-left-color: #00e676; font-weight: bold;
    }
    .sidebar a:hover { background-color: #15502e; }

    .main-content { margin-left: 250px; margin-top: 90px; padding: 25px; }

    .card-stat {
      color: white; border-radius: 15px; padding: 25px;
      transition: 0.2s;
    }
    .card-stat:hover {
      transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

    .bg-blue { background-color: #007bff; }
    .bg-red { background-color: #dc3545; }
    .bg-orange { background-color: #fd7e14; }
    .bg-green { background-color: #004d34; }
  </style>
</head>

<body>

<!-- Navbar -->
<nav class="top-navbar">
  <div class="brand d-flex align-items-center gap-2">
    <img src="assets/logo_bansos.png" alt="Logo" height="42">
    <div><b>BANSOS</b><br><small>Sistem Pendataan Bantuan Sosial</small></div>
  </div>

  <div class="d-flex align-items-center gap-2">
    <span>Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>

    <a href="dashboard.php" class="btn btn-home btn-sm ms-2">
      <i class="bi bi-house-door-fill"></i> Home
    </a>

    <a href="profil.php" class="btn btn-outline-light btn-sm">
      <i class="bi bi-person-circle"></i> Profil
    </a>

    <a href="logout.php" class="btn btn-danger btn-sm">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <a href="index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="desa/index.php"><i class="bi bi-geo-alt-fill"></i> Desa</a>
  <a href="jenis_bantuan/index.php"><i class="bi bi-heart-fill"></i> Jenis Bantuan</a>
  <a href="penerima/index.php"><i class="bi bi-people-fill"></i> Penerima</a>
  <a href="petugas/index.php"><i class="bi bi-person-badge-fill"></i> Petugas</a>
</div>

<!-- Main Content -->
<div class="main-content">

  <h3 class="fw-bold">Selamat Datang Admin</h3>
  <p class="text-muted">Kelola data bansos dengan efisien</p>

  <!-- Statistik -->
  <div class="row text-center mb-4">
    <div class="col-md-3"><div class="card-stat bg-blue"><i class="bi bi-map-fill"></i><h4><?= $totalDesa ?></h4><p>Total Desa</p></div></div>
    <div class="col-md-3"><div class="card-stat bg-red"><i class="bi bi-heart-fill"></i><h4><?= $totalBantuan ?></h4><p>Total Bantuan</p></div></div>
    <div class="col-md-3"><div class="card-stat bg-orange"><i class="bi bi-people-fill"></i><h4><?= $totalPenerima ?></h4><p>Total Penerima</p></div></div>
    <div class="col-md-3"><div class="card-stat bg-green"><i class="bi bi-check-circle-fill"></i><h4><?= $totalTersalurkan ?></h4><p>Telah Disalurkan</p></div></div>
  </div>

  <!-- Filter & Table -->
  <div class="card p-4 shadow-sm mb-4">
    <h6 class="fw-bold mb-3">Daftar Penerima Bantuan</h6>

    <!-- ✨ FILTER + RESET (SEJAJAR SAMPING) -->
    <form method="GET" class="row g-3 mb-3">

      <div class="col-md-3">
        <label class="form-label fw-semibold">Cari Nama / NIK</label>
        <input type="text" name="keyword" class="form-control"
          value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label fw-semibold">Kategori</label>
        <select name="kategori" class="form-select">
          <option value="">Semua</option>
          <?php
          $kategori = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM jenis_bantuan ORDER BY kategori ASC");
          while ($kat = mysqli_fetch_assoc($kategori)) {
            $sel = (($_GET['kategori'] ?? '') == $kat['kategori']) ? 'selected' : '';
            echo "<option value='{$kat['kategori']}' $sel>{$kat['kategori']}</option>";
          }
          ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label fw-semibold">Desa</label>
        <select name="desa" class="form-select">
          <option value="">Semua Desa</option>
          <?php 
          $desa = mysqli_query($koneksi, "SELECT * FROM desa ORDER BY nama_desa ASC");
          while ($d = mysqli_fetch_assoc($desa)) {
            $sel = (($_GET['desa'] ?? '') == $d['id_desa']) ? 'selected' : '';
            echo "<option value='{$d['id_desa']}' $sel>{$d['nama_desa']}</option>";
          }
          ?>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label fw-semibold">Sortir</label>
        <select name="sort" class="form-select">
          <option value="nama_asc">Nama A–Z</option>
          <option value="nama_desc" <?= ($_GET['sort'] ?? '') == 'nama_desc' ? 'selected' : '' ?>>Nama Z–A</option>
          <option value="tanggal_asc" <?= ($_GET['sort'] ?? '') == 'tanggal_asc' ? 'selected' : '' ?>>Tanggal Lama</option>
          <option value="tanggal_desc" <?= ($_GET['sort'] ?? '') == 'tanggal_desc' ? 'selected' : '' ?>>Tanggal Baru</option>
        </select>
      </div>

      <!-- FILTER & RESET DALAM SATU BARIS -->
      <div class="col-md-1 d-flex align-items-end gap-2">

        <button class="btn btn-success w-100" type="submit">
          <i class="bi bi-funnel"></i>
        </button>

        <a href="index.php" class="btn btn-secondary w-100">
          <i class="bi bi-arrow-counterclockwise"></i>
        </a>

      </div>

    </form>

    <!-- Table -->
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-success">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>NIK</th>
          <th>Desa</th>
          <th>Jenis Bantuan</th>
          <th>Kategori</th>
          <th>Petugas</th>
          <th>Tanggal</th>
          <th>Status</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($queryPenerima) > 0) {
          while ($p = mysqli_fetch_assoc($queryPenerima)) {

            $statusBadge = ($p['status_penyaluran'] === 'Sudah Diterima')
              ? "<span class='badge bg-success'>Telah Disalurkan</span>"
              : "<span class='badge bg-secondary'>Belum Diterima</span>";

            echo "<tr>
                    <td>{$no}</td>
                    <td>{$p['nama_penerima']}</td>
                    <td>{$p['nik']}</td>
                    <td>{$p['nama_desa']}</td>
                    <td>{$p['nama_bantuan']}</td>
                    <td>{$p['kategori']}</td>
                    <td>{$p['nama_petugas']}</td>
                    <td>{$p['tanggal_penyaluran']}</td>
                    <td>{$statusBadge}</td>
                  </tr>";
            $no++;
          }
        } else {
          echo "<tr><td colspan='9' class='text-muted'>Tidak ada data ditemukan.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

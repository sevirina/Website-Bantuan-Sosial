<?php
session_start();
include __DIR__.'/config/koneksi.php';
if(!$koneksi) die("Koneksi database gagal: ".mysqli_connect_error());

// Statistik
$totalDesa        = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM desa"));
$totalBantuan     = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM jenis_bantuan"));
$totalPenerima    = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM penerima"));
$totalTersalurkan = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM penerima WHERE status_penyaluran='Sudah Diterima'"));

// Filter
$where="1=1";
if(!empty($_GET['keyword'])){
  $k=mysqli_real_escape_string($koneksi,$_GET['keyword']);
  $where.=" AND (p.nama_penerima LIKE '%$k%' OR pt.nama_petugas LIKE '%$k%' OR p.alamat LIKE '%$k%')";
}
if(!empty($_GET['kategori'])){
  $kat=mysqli_real_escape_string($koneksi,$_GET['kategori']);
  $where.=" AND jb.kategori='$kat'";
}
if(!empty($_GET['desa'])){
  $desa=intval($_GET['desa']);
  $where.=" AND p.id_desa=$desa";
}

// Sorting
$order="ORDER BY p.nama_penerima ASC";
$sort=[
  'nama_desc'=>"ORDER BY p.nama_penerima DESC",
  'tanggal_asc'=>"ORDER BY p.tanggal_penyaluran ASC",
  'tanggal_desc'=>"ORDER BY p.tanggal_penyaluran DESC"
];
if(!empty($_GET['sort'])) $order=$sort[$_GET['sort']] ?? $order;

// Query utama
$queryPenerima=mysqli_query($koneksi,"
  SELECT p.*, d.nama_desa, jb.nama_bantuan, jb.kategori, pt.nama_petugas
  FROM penerima p
  LEFT JOIN desa d ON p.id_desa=d.id_desa
  LEFT JOIN jenis_bantuan jb ON p.id_jenis_bantuan=jb.id_jenis_bantuan
  LEFT JOIN petugas pt ON p.id_petugas=pt.id_petugas
  WHERE $where $order
");

$queryKategori=mysqli_query($koneksi,"SELECT DISTINCT kategori FROM jenis_bantuan ORDER BY kategori ASC");
$queryDesa=mysqli_query($koneksi,"SELECT * FROM desa ORDER BY nama_desa ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - BANSOS</title>

<!-- FONT POPPINS -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f8f9fa;font-family:'Poppins',sans-serif;margin:0}

/* NAVBAR */
.navbar{
  background:#1c5b36;padding:6px 40px;border-bottom:3px solid #fff;
  height:65px;display:flex;align-items:center;justify-content:space-between;
  position:fixed;top:0;width:100%;z-index:1000
}
.navbar-brand{display:flex;align-items:center}
.navbar-brand img{height:40px;margin-right:10px}
.navbar-title{font-size:20px;font-weight:700;color:#fff;margin-bottom:-2px}
.navbar-subtitle{font-size:13px;color:#cde9d2;margin-top:-2px}

/* NAV MENU - SESUAI PERMINTAAN */
.nav-link-custom{
  color:#fff!important;
  font-weight:500;
  font-size:15.5px;     /* ukuran pas seperti screenshot */
  margin:0 22px;
  display:flex;
  align-items:center;
  gap:7px;
  text-decoration:none!important;
}
.nav-link-custom:hover{
  color:#a8e6cf!important;
  text-decoration:none!important;
}

/* LOGIN ADMIN */
.btn-login-admin{
  font-size:15px!important;
  font-weight:500!important;
  padding:5px 12px!important;
}

/* BANNER */
.hero-banner{position:relative;height:100vh;overflow:hidden;margin-top:65px}
.hero-image{width:100%;height:100%;object-fit:cover;filter:brightness(55%)}
.hero-overlay{
  position:absolute;top:0;left:0;width:100%;height:100%;
  display:flex;justify-content:center;align-items:center;
  flex-direction:column;text-align:center;color:#fff;background:rgba(0,0,0,.25)
}

/* CONTENT */
.main-content{margin-top:70px!important}
.card-stat{color:#fff;border-radius:15px;padding:25px;text-align:center}
.card-stat i{font-size:40px;margin-bottom:10px}
.bg-blue{background:#007bff}
.bg-red{background:#dc3545}
.bg-orange{background:#fd7e14}
.bg-green{background:#004d34}

/* FOOTER */
footer{
  background:#1c5b36;color:#fff;text-align:center;
  padding:12px 0;margin-top:30px
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
  <a class="navbar-brand" href="dashboard.php">
    <img src="assets/logo_bansos.png">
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

    <?php if(!isset($_SESSION['username'])): ?>
      <a href="login.php" class="btn btn-light btn-sm ms-4 btn-login-admin">
        <i class="bi bi-person-lock"></i> Login Admin
      </a>
    <?php else: ?>
      <span class="ms-3 text-white">Halo, <strong><?=htmlspecialchars($_SESSION['username']);?></strong></span>
      <a href="logout.php" class="btn btn-danger btn-sm ms-3">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    <?php endif; ?>

  </div>
</nav>

<!-- BANNER -->
<section class="hero-banner">
  <img src="assets/sistem.png" class="hero-image">
  <div class="hero-overlay">
    <h1 class="fw-bold">Sistem Pendataan Bantuan Sosial</h1>
    <p class="lead">Kelola dan pantau bantuan sosial secara transparan</p>
  </div>
</section>

<!-- CONTENT -->
<div class="container main-content">

<h3 class="fw-bold mb-2">Selamat Datang di BANSOS</h3>
<p class="text-muted mb-4">Statistik Data Bantuan Sosial.</p>

<div class="row text-center mb-4">
  <div class="col-md-3 mb-3"><div class="card-stat bg-blue"><i class="bi bi-map-fill"></i><h4><?=$totalDesa?></h4><p>Total Desa</p></div></div>
  <div class="col-md-3 mb-3"><div class="card-stat bg-red"><i class="bi bi-heart-fill"></i><h4><?=$totalBantuan?></h4><p>Total Bantuan</p></div></div>
  <div class="col-md-3 mb-3"><div class="card-stat bg-orange"><i class="bi bi-people-fill"></i><h4><?=$totalPenerima?></h4><p>Total Penerima</p></div></div>
  <div class="col-md-3 mb-3"><div class="card-stat bg-green"><i class="bi bi-check-circle-fill"></i><h4><?=$totalTersalurkan?></h4><p>Telah Disalurkan</p></div></div>
</div>

<!-- FILTER -->
<div class="card p-4 shadow mb-4">
<form method="GET" class="row g-3">
  <div class="col-md-3">
    <label class="fw-semibold">Pencarian</label>
    <input type="text" name="keyword" class="form-control"
      placeholder="Cari nama atau alamat"
      value="<?=htmlspecialchars($_GET['keyword']??"")?>">
  </div>

  <div class="col-md-3">
    <label class="fw-semibold">Kategori</label>
    <select name="kategori" class="form-select">
      <option value="">Semua</option>
      <?php while($kat=mysqli_fetch_assoc($queryKategori)): ?>
      <option value="<?=$kat['kategori']?>" <?=($_GET['kategori']??"")==$kat['kategori']?"selected":""?>><?=$kat['kategori']?></option>
      <?php endwhile;?>
    </select>
  </div>

  <div class="col-md-3">
    <label class="fw-semibold">Desa</label>
    <select name="desa" class="form-select">
      <option value="">Semua Desa</option>
      <?php while($d=mysqli_fetch_assoc($queryDesa)): ?>
      <option value="<?=$d['id_desa']?>" <?=($_GET['desa']??"")==$d['id_desa']?"selected":""?>><?=$d['nama_desa']?></option>
      <?php endwhile;?>
    </select>
  </div>

  <div class="col-md-2">
    <label class="fw-semibold">Sortir</label>
    <select name="sort" class="form-select">
      <option value="nama_asc">Nama A-Z</option>
      <option value="nama_desc" <?=($_GET['sort']??"")=="nama_desc"?"selected":""?>>Nama Z-A</option>
      <option value="tanggal_asc" <?=($_GET['sort']??"")=="tanggal_asc"?"selected":""?>>Tanggal Lama</option>
      <option value="tanggal_desc" <?=($_GET['sort']??"")=="tanggal_desc"?"selected":""?>>Tanggal Baru</option>
    </select>
  </div>

  <div class="col-md-1 d-flex align-items-end gap-2">
    <button class="btn btn-success w-100"><i class="bi bi-funnel"></i></button>
    <a href="index.php" class="btn btn-secondary w-100"><i class="bi bi-arrow-counterclockwise"></i></a>
  </div>
</form>
</div>

<div class="card p-4 shadow mb-4">
<h5 class="fw-bold mb-3">Daftar Penerima Bantuan</h5>

<table class="table table-bordered table-striped text-center align-middle">
<thead class="table-success">
<tr>
  <th>No</th><th>Nama</th><th>Desa</th><th>Alamat</th>
  <th>Jenis Bantuan</th><th>Kategori</th><th>Petugas</th>
  <th>Tanggal Penyaluran</th><th>Status</th>
</tr>
</thead>

<tbody>
<?php 
$no=1;
if(mysqli_num_rows($queryPenerima)>0):
  while($p=mysqli_fetch_assoc($queryPenerima)):
    $badge=($p['status_penyaluran']=='Sudah Diterima')
      ? "<span class='badge bg-success'>Sudah Diterima</span>"
      : "<span class='badge bg-secondary'>Belum Diterima</span>";
?>
<tr>
  <td><?=$no++?></td>
  <td><?=$p['nama_penerima']?></td>
  <td><?=$p['nama_desa']?></td>
  <td><?=$p['alamat']?></td>
  <td><?=$p['nama_bantuan']?></td>
  <td><?=$p['kategori']?></td>
  <td><?=$p['nama_petugas']?></td>
  <td><?=$p['tanggal_penyaluran']?></td>
  <td><?=$badge?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="9" class="text-muted">Tidak ada data.</td></tr>
<?php endif;?>
</tbody>
</table>
</div>
</div>

<footer>© 2025 Sistem Bantuan Sosial</footer>

</body>
</html>

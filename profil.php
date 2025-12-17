<?php
include __DIR__ . '/config/koneksi.php';
require __DIR__ . '/inc/header.php';

// Pastikan user login
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$username = $_SESSION['username'] ?? 'Tidak diketahui';
$email    = $_SESSION['email'] ?? 'contoh@email.com';
$tanggal_login = $_SESSION['login_time'] ?? date("d M Y H:i");
?>

<!-- Kontainer utama -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card shadow-lg border-0 rounded-4" style="width: 500px; position: relative;">
    
    <!-- Header card -->
    <div class="card-header bg-success text-white text-center rounded-top-4">
      <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i> Profil Pengguna</h5>
    </div>

    <div class="card-body text-center p-4">
      <p class="text-muted mb-4">Informasi akun pengguna yang sedang login</p>

      <!-- Foto profil -->
      <div class="mb-3">
        <i class="bi bi-person-circle text-success" style="font-size: 100px;"></i>
      </div>

      <!-- Nama -->
      <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($username) ?></h5>

      <!-- Detail Profil -->
      <table class="table table-borderless text-start mx-auto" style="width: 85%;">
        <tr>
          <th class="text-muted" width="160">Nama Pengguna</th>
          <td><?= htmlspecialchars($username) ?></td>
        </tr>
        <tr>
          <th class="text-muted">Email</th>
          <td><?= htmlspecialchars($email) ?></td>
        </tr>
        <tr>
          <th class="text-muted">Tanggal Login</th>
          <td><?= htmlspecialchars($tanggal_login) ?></td>
        </tr>
      </table>

      <!-- Tombol kembali di pojok kiri bawah -->
      <div class="text-start mt-4">
        <a href="index.php" class="btn btn-secondary px-4">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
      </div>
    </div>
  </div>
</div>

<style>
  body {
    background-color: #f8f9fa;
  }
  .card {
    border-radius: 15px;
  }
  .bi-person-circle {
    transition: transform 0.3s ease;
  }
  .bi-person-circle:hover {
    transform: scale(1.1);
  }

  .btn-secondary {
    background-color: #adb5bd;
    border: none;
  }
  .btn-secondary:hover {
    background-color: #6c757d;
  }
</style>

<?php require __DIR__ . '/inc/footer.php'; ?>

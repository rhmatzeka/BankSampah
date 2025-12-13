<?php
session_start();
if(!isset($_SESSION['is_logged_in']) || $_SESSION['role'] !=='admin') {
  header("Location: ../login.php?error=Akses ditolak!");
  exit();
}

include '../config/database.php';
include '../models/setoranModels.php'; 

$setoran_list = getAllSetoran($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin-forms.css">
  <link rel="stylesheet" href="../assets/css/dashboard-admin.css">
  <link rel="website icon" type="png" href="../assets/images/bsmam.png" />
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
  <?php include '../includes/header.php'; ?>

  <div class="dashboard-container">
    <div class="dashboard-content">
      <div class="dashboard-header">
        <div class="header-greeting">
          <h1>Selamat Datang, Admin!</h1>
          <p class="text-muted">Kelola setoran sampah dan nasabah Anda di sini</p>
        </div>
      </div>

      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
          <i data-feather="check-circle"></i>
          <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
      <?php endif; ?>
      
      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
          <i data-feather="alert-circle"></i>
          <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
      <?php endif; ?>

      <!-- Stats Section -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);">
            <i data-feather="package" style="color: #10b981;"></i>
          </div>
          <div class="stat-info">
            <p class="stat-label">Total Setoran</p>
            <h3 class="stat-value"><?php echo number_format(count($setoran_list)); ?></h3>
          </div>
        </div>
      </div>

      <!-- Laporan Setoran Section -->
      <div class="section-card">
        <div class="section-header">
          <h2>Laporan Setoran</h2>
          <p class="text-muted">Daftar lengkap semua transaksi setoran nasabah</p>
        </div>

        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Nama Nasabah</th> 
                <th>Jenis Sampah</th>
                <th>Tanggal</th>
                <th>Berat (kg)</th>
                <th>Total Harga</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($setoran_list)): ?>
                <tr class="empty-row">
                  <td colspan="5">
                    <div class="empty-state">
                      <i data-feather="inbox"></i>
                      <p>Belum ada data setoran</p>
                    </div>
                  </td> 
                </tr>
              <?php else: ?>
                <?php foreach ($setoran_list as $setoran): ?>
                  <tr>
                    <td class="name-cell"><?php echo htmlspecialchars($setoran['nama_user']); ?></td> 
                    <td><?php echo htmlspecialchars($setoran['nama_jenis']); ?></td>
                    <td class="date-cell"><?php echo date("d-m-Y", strtotime($setoran['tanggal_setor'])); ?></td>
                    <td class="weight-cell"><?php echo htmlspecialchars($setoran['berat_kg']); ?></td>
                    <td class="price-cell">Rp <?php echo number_format($setoran['total_harga'], 0, ',', '.'); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="action-buttons">
        <button type="button" class="btn btn-logout" onclick="window.location.href='../logout.php'">
          <i data-feather="log-out"></i>
          Logout
        </button>
      </div>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script>
    feather.replace();
  </script>
</body>
</html>
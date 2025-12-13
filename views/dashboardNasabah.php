<?php
session_start();
include '../config/database.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: ../login.php");
  exit;
}

$id_user = $_SESSION['user_id'];

// Hitung total setoran
$q1 = $conn->query("SELECT SUM(total_harga) AS total_setor FROM setoran WHERE id_user = '$id_user'");
$total_setor = $q1->fetch_assoc()['total_setor'] ?? 0;

// Hitung total penarikan
$q2 = $conn->query("SELECT SUM(jumlah) AS total_tarik FROM penarikan WHERE id_user = '$id_user'");
$total_tarik = $q2->fetch_assoc()['total_tarik'] ?? 0;

// Hitung saldo akhir
$saldo = $total_setor - $total_tarik;

$transaksi = [];

// Ambil riwayat transaksi setoran
$q_setoran = $conn->query("
  SELECT s.tanggal_setor AS tanggal, j.nama_jenis, s.berat_kg, s.total_harga AS nominal, 'Setoran' AS tipe
  FROM setoran s
  JOIN jenis_sampah j ON s.id_jenis = j.id_jenis
  WHERE s.id_user = '$id_user'
");
if ($q_setoran->num_rows > 0) {
    while ($row = $q_setoran->fetch_assoc()) {
        $transaksi[] = $row;
    }
}

// Ambil riwayat transaksi penarikan
$q_penarikan = $conn->query("
  SELECT tanggal_penarikan AS tanggal, metode AS nama_jenis, NULL AS berat_kg, jumlah AS nominal, 'Penarikan' AS tipe
  FROM penarikan
  WHERE id_user = '$id_user'
");
if ($q_penarikan->num_rows > 0) {
     while ($row = $q_penarikan->fetch_assoc()) {
        $transaksi[] = $row;
    }
}

// Urutkan semua transaksi berdasarkan tanggal (terbaru dulu)
usort($transaksi, function($a, $b) {
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
});

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Nasabah</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/nasabah.css">
  <link rel="stylesheet" href="../assets/css/dashboard-nasabah.css">
  <link rel="website icon" type="png" href="../assets/images/bsmam.png" />
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>

<?php include '../includes/headerNasabah.php'; ?>

  <div class="dashboard-nasabah">
    <div class="dashboard-nav">
      <button class="nav-btn active" id="btn-dashboard" onclick="showSection('dashboard')">
        <i data-feather="home"></i>
        <span>Dashboard</span>
      </button>
      <button class="nav-btn" id="btn-riwayat" onclick="showSection('riwayat')">
        <i data-feather="history"></i>
        <span>Riwayat Transaksi</span>
      </button>
      <button class="nav-btn btn-logout" onclick="window.location.href='../logout.php'">
        <i data-feather="log-out"></i>
        <span>Logout</span>
      </button>
    </div>

    <div class="dashboard-main">
      <!-- Dashboard Section -->
      <section id="dashboard" class="section active">
        <div class="section-header">
          <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
          <p class="subtitle">Kelola akun dan lihat riwayat transaksi Anda</p>
        </div>

        <div class="saldo-cards">
          <div class="saldo-card main-card">
            <div class="card-icon">
              <i data-feather="credit-card"></i>
            </div>
            <div class="card-content">
              <p class="card-label">Saldo Anda</p>
              <h2 class="saldo-amount">Rp <?php echo number_format($saldo, 0, ',', '.'); ?></h2>
            </div>
          </div>

          <div class="saldo-card info-card">
            <div class="card-icon">
              <i data-feather="arrow-down-circle"></i>
            </div>
            <div class="card-content">
              <p class="card-label">Total Setoran</p>
              <h3 class="card-value">Rp <?php echo number_format($total_setor, 0, ',', '.'); ?></h3>
            </div>
          </div>

          <div class="saldo-card warning-card">
            <div class="card-icon">
              <i data-feather="arrow-up-circle"></i>
            </div>
            <div class="card-content">
              <p class="card-label">Total Penarikan</p>
              <h3 class="card-value">Rp <?php echo number_format($total_tarik, 0, ',', '.'); ?></h3>
            </div>
          </div>
        </div>

        <div class="quick-actions">
          <h3>Aksi Cepat</h3>
          <div class="actions-grid">
            <a href="../controller/setoranController.php" class="action-btn primary">
              <i data-feather="plus-circle"></i>
              <span>Tambah Setoran</span>
            </a>
            <a href="../controller/penarikanController.php" class="action-btn secondary">
              <i data-feather="arrow-up"></i>
              <span>Penarikan Saldo</span>
            </a>
            <button class="action-btn info" onclick="showSection('riwayat')">
              <i data-feather="list"></i>
              <span>Lihat Riwayat</span>
            </button>
          </div>
        </div>
      </section>

      <!-- Riwayat Section -->
      <section id="riwayat" class="section">
        <div class="section-header">
          <h1>Riwayat Transaksi</h1>
          <p class="subtitle">Daftar lengkap semua transaksi Anda</p>
        </div>

        <div class="table-card">
          <div class="table-wrapper">
            <table class="transaction-table">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Jenis Transaksi</th>
                  <th>Detail</th>
                  <th>Nominal</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($transaksi)): ?>
                  <tr class="empty-row">
                    <td colspan="4">
                      <div class="empty-state">
                        <i data-feather="inbox"></i>
                        <p>Belum ada transaksi</p>
                      </div>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($transaksi as $trx): ?>
                    <tr class="<?php echo $trx['tipe'] == 'Setoran' ? 'setoran-row' : 'penarikan-row'; ?>">
                      <td class="date-cell">
                        <?php echo date("d M Y", strtotime($trx['tanggal'])); ?>
                      </td>
                      <td class="type-cell">
                        <?php if ($trx['tipe'] == 'Setoran'): ?>
                          <span class="badge badge-success">
                            <i data-feather="arrow-down-circle"></i>
                            Setoran
                          </span>
                        <?php else: ?>
                          <span class="badge badge-warning">
                            <i data-feather="arrow-up-circle"></i>
                            Penarikan
                          </span>
                        <?php endif; ?>
                      </td>
                      <td class="detail-cell">
                        <?php 
                        if ($trx['tipe'] == 'Setoran') {
                            echo '<strong>' . htmlspecialchars($trx['nama_jenis']) . '</strong><br>' .
                                 '<span class="text-muted">' . htmlspecialchars($trx['berat_kg']) . ' Kg</span>';
                        } else {
                            echo '<strong>Metode: ' . htmlspecialchars($trx['nama_jenis']) . '</strong>';
                        }
                        ?>
                      </td>
                      <td class="nominal-cell">
                        <?php 
                        if ($trx['tipe'] == 'Setoran') {
                            echo '<span class="nominal positive">+ Rp ' . number_format($trx['nominal'], 0, ',', '.') . '</span>';
                        } else {
                            echo '<span class="nominal negative">- Rp ' . number_format($trx['nominal'], 0, ',', '.') . '</span>';
                        }
                        ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script>
    feather.replace();

    function showSection(id) {
      // Hide all sections & deactivate all nav-btn
      document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
      document.querySelectorAll(".nav-btn").forEach(btn => btn.classList.remove("active"));
      
      // Show selected section
      const sectionToShow = document.getElementById(id);
      if (sectionToShow) {
        sectionToShow.classList.add("active");
      }
      
      // Activate button
      const buttonToActivate = document.getElementById('btn-' + id); 
      if (buttonToActivate) {
        buttonToActivate.classList.add("active");
      }
    }

    // Initialize section on page load
    window.addEventListener('DOMContentLoaded', (event) => {
      const urlParams = new URLSearchParams(window.location.search);
      const sectionParam = urlParams.get('section');

      let initialSection = 'dashboard';
      if (sectionParam === 'riwayat') {
        initialSection = 'riwayat';
      } 
      showSection(initialSection);
    });
  </script>
</body>
</html>

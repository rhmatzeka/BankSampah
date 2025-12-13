<?php
include 'config/database.php';

// Table Jenis Sampah
$query_jenis_sampah = $conn->query("SELECT nama_jenis, harga_per_kg FROM jenis_sampah ORDER BY nama_jenis ASC");
$jenis_sampah_list = []; // Siapkan array kosong
if ($query_jenis_sampah && $query_jenis_sampah->num_rows > 0) {
    $jenis_sampah_list = $query_jenis_sampah->fetch_all(MYSQLI_ASSOC);
}
// Berita
$query_berita = $conn->query("SELECT judul, konten, gambar FROM berita ORDER BY tanggal_post DESC LIMIT 6"); 
$berita_list = [];
if ($query_berita && $query_berita->num_rows > 0) {
    $berita_list = $query_berita->fetch_all(MYSQLI_ASSOC);
}
// Footer
$tahunSekarang = date("Y"); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bank Sampah Migunani Asri Madani - Ubah Sampah Menjadi Rupiah</title>
  <link rel="website icon" type="png" href="assets/images/bsmam.png" />
  <link rel="stylesheet" href="assets/css/styles-index.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="nav-container">
      <div class="logo">
        <img src="assets/images/bsmam.png" alt="Logo BSMAM" style="height: 50px; width: auto;">
        <span>BSMAM</span>
      </div>
      <button id="hamburger-menu">
        <i data-feather="menu"></i>
      </button>
      <div class="menu-overlay"></div>
      <div class="nav-right">
        <ul>
          <li><a href="#beranda">Beranda</a></li>
          <li><a href="#keuntungan">Keuntungan</a></li>
          <li><a href="#cara-kerja">Cara Kerja</a></li>
          <li><a href="#tim">Tim Kami</a></li>
          <li class="nav-dropdown">
            <a href="#" class="dropdown-toggle">Kontak</a>
            <div class="dropdown-menu">
              <a href="https://www.youtube.com/@banksampahmigunaniasrimada9587" target="_blank">
                <i data-feather="youtube"></i> YouTube
              </a>
              <a href="https://www.instagram.com/bsmam05" target="_blank">
                <i data-feather="instagram"></i> Instagram
              </a>
            </div>
          </li>
        </ul>
        <a href="login.php"><button class="login-btn">Login</button></a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero" id="beranda">
    <div class="hero-content">
      <div class="hero-text">
        <h1>Ubah Sampah Menjadi Rupiah</h1>
        <p class="hero-subtitle">Bergabunglah dengan ribuan nasabah yang telah mengubah sampah menjadi sumber penghasilan sambil menjaga lingkungan</p>
        <div class="hero-cta">
          <a href="register.php"><button class="cta-btn primary">Daftar Sekarang</button></a>
          <a href="#cara-kerja"><button class="cta-btn secondary">Pelajari Lebih Lanjut</button></a>
        </div>
        <div class="hero-stats">
          <div class="stat">
            <span class="stat-number">2,500+</span>
            <span class="stat-label">Nasabah Aktif</span>
          </div>
          <div class="stat">
            <span class="stat-number">50+ Ton</span>
            <span class="stat-label">Sampah Tertaklir</span>
          </div>
          <div class="stat">
            <span class="stat-number">100M+</span>
            <span class="stat-label">Rupiah Didistribusi</span>
          </div>
        </div>
      </div>
      <div class="hero-image">
        <div class="image-wrapper">
          <img src="assets/images/logobs1.jpg" alt="Bank Sampah">
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features" id="keuntungan">
    <div class="container">
      <div class="section-header">
        <h2>Kenapa Memilih Bank Sampah?</h2>
        <p>Dapatkan manfaat maksimal dari setiap sampah Anda</p>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <i data-feather="trending-up"></i>
          </div>
          <h3>Penghasilan Tambahan</h3>
          <p>Dapatkan uang tunai dari sampah yang biasanya dibuang. Mulai dari Rp 500 hingga Rp 5.000 per kilogram tergantung jenis sampah.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <i data-feather="leaf"></i>
          </div>
          <h3>Jaga Lingkungan</h3>
          <p>Berkontribusi nyata dalam mengurangi sampah dan polusi lingkungan. Setiap kilogram sampah yang dikumpulkan adalah upaya menyelamatkan bumi.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <i data-feather="shield-check"></i>
          </div>
          <h3>Transparan & Aman</h3>
          <p>Sistem pencatatan digital yang transparan. Akses mudah melalui aplikasi untuk melihat riwayat setoran dan saldo Anda kapan saja.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <i data-feather="award"></i>
          </div>
          <h3>Program Loyalitas</h3>
          <p>Dapatkan bonus dan reward khusus untuk nasabah setia. Semakin sering menabung, semakin banyak keuntungan yang Anda terima.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about">
    <div class="container">
      <div class="about-content">
        <div class="about-text">
          <h2>Tentang Bank Sampah Migunani Asri Madani</h2>
          <p>Kami adalah organisasi masyarakat yang berkomitmen dalam pengelolaan limbah berkelanjutan. Dengan sistem seperti perbankan, kami membantu masyarakat mengubah sampah menjadi aset bernilai ekonomi sambil menjaga kelestarian lingkungan.</p>
          
          <div class="about-missions">
            <div class="mission">
              <h3>🎯 Visi</h3>
              <p>Mewujudkan lingkungan bersih, sehat, dan berkelanjutan melalui pengelolaan sampah yang bernilai ekonomi.</p>
            </div>
            <div class="mission">
              <h3>📋 Misi</h3>
              <ul>
                <li>Meningkatkan kesadaran masyarakat tentang pentingnya pemilahan sampah</li>
                <li>Mengubah sampah menjadi sumber daya bernilai ekonomi</li>
                <li>Mendorong partisipasi aktif dalam menjaga kebersihan lingkungan</li>
                <li>Menjalin kerja sama dengan pemerintah dan mitra strategis</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="about-image">
          <img src="assets/images/logobs1.jpg" alt="Tentang Kami">
        </div>
      </div>
    </div>
  </section>

  <!-- Berita/Kegiatan Section -->
  <section class="berita" id="kegiatan">
    <div class="container">
      <div class="section-header">
        <h2>Berita & Kegiatan Terbaru</h2>
        <p>Ikuti perkembangan dan kegiatan Bank Sampah Migunani</p>
      </div>
      <div class="berita-grid">
        <?php if (empty($berita_list)): ?>
          <div class="berita-empty">
            <p>Belum ada berita atau kegiatan terbaru.</p>
          </div>
        <?php else: ?>
          <?php foreach ($berita_list as $berita): ?>
            <article class="berita-card">
              <div class="berita-image">
                <img src="assets/images/berita/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
              </div>
              <div class="berita-content">
                <h3><?php echo htmlspecialchars($berita['judul']); ?></h3>
                <p><?php 
                  $konten = htmlspecialchars($berita['konten']);
                  echo strlen($konten) > 120 ? substr($konten, 0, 120) . '...' : $konten;
                ?></p>
                <a href="#" class="berita-link">Baca Selengkapnya →</a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Cara Kerja Section -->
  <section class="cara-kerja" id="cara-kerja">
    <div class="container">
      <div class="section-header">
        <h2>Bagaimana Cara Kerjanya?</h2>
        <p>Proses mudah dalam 3 langkah sederhana</p>
      </div>
      
      <div class="steps-timeline">
        <div class="step-item">
          <div class="step-number">01</div>
          <div class="step-content">
            <h3>Kumpulkan Sampah</h3>
            <p>Kumpulkan sampah yang masih bernilai jual seperti plastik, kertas, logam, dan elektronik. Pastikan sampah bersih dan kering sebelum diserahkan.</p>
          </div>
        </div>
        <div class="step-arrow">→</div>
        <div class="step-item">
          <div class="step-number">02</div>
          <div class="step-content">
            <h3>Timbang & Verifikasi</h3>
            <p>Bawa sampah Anda ke bank sampah kami. Tim kami akan menimbang, mengelompokkan, dan memverifikasi kualitas sampah Anda dengan teliti.</p>
          </div>
        </div>
        <div class="step-arrow">→</div>
        <div class="step-item">
          <div class="step-number">03</div>
          <div class="step-content">
            <h3>Terima Saldo Rupiah</h3>
            <p>Dapatkan saldo langsung di rekening bank Anda atau ambil tunai. Saldo Anda dapat digunakan untuk pembelian di partner kami.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Pricing Section -->
  <section class="pricing" id="harga">
    <div class="container">
      <div class="section-header">
        <h2>Daftar Harga Sampah</h2>
        <p>Harga kompetitif dan transparan untuk setiap jenis sampah</p>
      </div>
      
      <div class="pricing-table-wrapper">
        <table class="pricing-table">
          <thead>
            <tr>
              <th>Jenis Sampah</th>
              <th class="price-column">Harga per Kg</th>
            </tr>
          </thead>
          <tbody id="jenisSampahTableBody">
            <?php if (empty($jenis_sampah_list)): ?>
              <tr>
                <td colspan="2" style="text-align: center;">Data jenis sampah belum tersedia.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($jenis_sampah_list as $sampah): ?>
                <tr>
                  <td><?php echo htmlspecialchars($sampah['nama_jenis']); ?></td>
                  <td class="price-column">Rp <?php echo number_format($sampah['harga_per_kg'], 0, ',', '.'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div id="paginationControls" class="pagination-controls">
        <button id="prevButton" disabled>
          <i data-feather="chevron-left"></i> Sebelumnya
        </button>
        <span id="pageInfo" class="page-info">Halaman 1</span>
        <button id="nextButton" disabled>
          Selanjutnya <i data-feather="chevron-right"></i>
        </button>
      </div>
    </div>
  </section>

  <!-- Tim Section -->
  <section class="tim" id="tim">
    <div class="container">
      <div class="section-header">
        <h2>Tim Pengurus Kami</h2>
        <p>Tim profesional yang berdedikasi untuk kesuksesan program bank sampah</p>
      </div>
      
      <div class="team-grid-redesign">
        <!-- Leadership -->
        <div class="team-section">
          <h3 class="team-section-title">Pimpinan</h3>
          <div class="team-members">
            <div class="team-member">
              <img src="assets/images/profil/4.png" alt="VIVI FITRIANI">
              <h4>Vivi Fitriani</h4>
              <p class="role-badge">Ketua</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/5.png" alt="SHINTA DEWI">
              <h4>Shinta Dewi</h4>
              <p class="role-badge">Sekretaris</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/7.png" alt="SUPRAMININGSIH">
              <h4>Supraminingsih</h4>
              <p class="role-badge">Bendahara</p>
            </div>
          </div>
        </div>

        <!-- Pembina -->
        <div class="team-section">
          <h3 class="team-section-title">Pembina</h3>
          <div class="team-members">
            <div class="team-member">
              <img src="assets/images/profil/1.png" alt="PURWONO">
              <h4>Purwono</h4>
              <p class="role-badge">Pembina</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/2.png" alt="BAMBANG SETYO TRIWIYANTO">
              <h4>Bambang Setyo Tri.</h4>
              <p class="role-badge">Pembina</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/3.png" alt="NURHILALUDIN">
              <h4>Nurhilaludin</h4>
              <p class="role-badge">Pembina</p>
            </div>
          </div>
        </div>

        <!-- Penimbangan -->
        <div class="team-section">
          <h3 class="team-section-title">Tim Penimbangan</h3>
          <div class="team-members">
            <div class="team-member">
              <img src="assets/images/profil/6.png" alt="CHRISTINA IKA ANDRIWARINI">
              <h4>Christina Ika A.</h4>
              <p class="role-badge">Penimbangan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/11.png" alt="ROHAYAH">
              <h4>Rohayah</h4>
              <p class="role-badge">Penimbangan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/12.png" alt="YANI ASTUTI">
              <h4>Yani Astuti</h4>
              <p class="role-badge">Penimbangan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/16.png" alt="SISTI IRAWATI">
              <h4>Sisti Irawati</h4>
              <p class="role-badge">Penimbangan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/17.png" alt="NITA LESTARI YANTI">
              <h4>Nita Lestari Y.</h4>
              <p class="role-badge">Penimbangan</p>
            </div>
          </div>
        </div>

        <!-- Pencatatan -->
        <div class="team-section">
          <h3 class="team-section-title">Tim Pencatatan</h3>
          <div class="team-members">
            <div class="team-member">
              <img src="assets/images/profil/8.png" alt="ISTININGSIH RAHAYU">
              <h4>Istiningsih Rahayu</h4>
              <p class="role-badge">Pencatatan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/9.png" alt="ATI KARMILA">
              <h4>Ati Karmila</h4>
              <p class="role-badge">Pencatatan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/10.png" alt="YATUN">
              <h4>Yatun</h4>
              <p class="role-badge">Pencatatan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/13.png" alt="SITI AINUN RANGKUTI">
              <h4>Siti Ainun R.</h4>
              <p class="role-badge">Pencatatan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/15.png" alt="TRI DATI NINGSIH">
              <h4>Tri Dati Ningsih</h4>
              <p class="role-badge">Pencatatan</p>
            </div>
          </div>
        </div>

        <!-- Lainnya -->
        <div class="team-section">
          <h3 class="team-section-title">Tim Operasional</h3>
          <div class="team-members">
            <div class="team-member">
              <img src="assets/images/profil/14.png" alt="KARTIKA">
              <h4>Kartika</h4>
              <p class="role-badge">Pemilahan</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/18.png" alt="YULIANSIH">
              <h4>Yuliansih</h4>
              <p class="role-badge">Anggota</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/19.png" alt="TARMINI">
              <h4>Tarmini</h4>
              <p class="role-badge">Anggota</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/20.png" alt="IDA NURSANTI">
              <h4>Ida Nursanti</h4>
              <p class="role-badge">Anggota</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/21.png" alt="IDA NURSANTI">
              <h4>Ida Nursanti</h4>
              <p class="role-badge">Anggota</p>
            </div>
            <div class="team-member">
              <img src="assets/images/profil/22.png" alt="RAMTONO">
              <h4>Ramtono</h4>
              <p class="role-badge">Tidak Tetap</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-content">
        <h2>Siap Mulai Menabung Sampah?</h2>
        <p>Bergabunglah dengan ribuan nasabah kami dan mulai mengubah sampah menjadi sumber penghasilan</p>
        <a href="register.php"><button class="cta-btn primary large">Daftar Gratis Sekarang</button></a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="main-footer">
    <div class="footer-content">
      <p>&copy; <?php echo $tahunSekarang; ?> Bank Sampah Migunani Asri Madani. All Rights Reserved.</p>
      <p>Dibuat dengan <span style="color: var(--accent);">❤</span> oleh <a href="https://github.com/draprotez">draprotez</a></p>
    </div>
  </footer>

  <script>
    // Inisialisasi Feather Icons
    feather.replace();

    // ===== NAVBAR INTERAKTIVITY =====
    const hamburgerMenu = document.getElementById('hamburger-menu');
    const navRight = document.querySelector('.nav-right');
    const menuOverlay = document.querySelector('.menu-overlay');
    const navDropdown = document.querySelector('.nav-dropdown');
    const dropdownToggle = document.querySelector('.dropdown-toggle');

    function closeAllMenus() {
      if (navRight) navRight.classList.remove('active');
      if (menuOverlay) menuOverlay.classList.remove('active');
      if (navDropdown) navDropdown.classList.remove('active');
      
      if (hamburgerMenu) {
        const icon = hamburgerMenu.querySelector('i');
        if (icon) {
          icon.setAttribute('data-feather', 'menu');
          feather.replace();
        }
      }
    }

    if (hamburgerMenu && navRight && menuOverlay) {
      hamburgerMenu.addEventListener('click', function(e) {
        e.stopPropagation();
        const isActive = navRight.classList.contains('active');
        
        closeAllMenus();
        
        if (!isActive) {
          navRight.classList.add('active');
          menuOverlay.classList.add('active');
          
          const icon = this.querySelector('i');
          if (icon) {
            icon.setAttribute('data-feather', 'x');
            feather.replace();
          }
        }
      });
    }

    if (dropdownToggle && navDropdown) {
      dropdownToggle.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
          e.preventDefault();
          e.stopPropagation();
          
          document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
            if (dropdown !== navDropdown) {
              dropdown.classList.remove('active');
            }
          });
          
          navDropdown.classList.toggle('active');
          
          if (navRight) navRight.classList.add('active');
          if (menuOverlay) menuOverlay.classList.add('active');
        }
      });

      if (window.innerWidth > 768) {
        navDropdown.addEventListener('mouseenter', function() {
          const dropdownMenu = this.querySelector('.dropdown-menu');
          if (dropdownMenu) dropdownMenu.style.display = 'block';
        });
        
        navDropdown.addEventListener('mouseleave', function() {
          const dropdownMenu = this.querySelector('.dropdown-menu');
          if (dropdownMenu) dropdownMenu.style.display = 'none';
        });
      }
    }

    if (menuOverlay) {
      menuOverlay.addEventListener('click', function() {
        closeAllMenus();
      });
    }

    document.addEventListener('click', function(e) {
      if (!e.target.closest('.navbar') && !e.target.closest('#hamburger-menu')) {
        closeAllMenus();
      }
      
      if (window.innerWidth > 768 && navDropdown) {
        if (!e.target.closest('.nav-dropdown')) {
          const dropdownMenu = navDropdown.querySelector('.dropdown-menu');
          if (dropdownMenu) dropdownMenu.style.display = 'none';
        }
      }
    });

    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        closeAllMenus();
        
        if (navDropdown) {
          const dropdownMenu = navDropdown.querySelector('.dropdown-menu');
          if (dropdownMenu) dropdownMenu.style.display = 'none';
        }
      }
    });

    // ===== SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#' && href !== '') {
          e.preventDefault();
          const target = document.querySelector(href);
          if (target) {
            const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 0;
            const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
            
            window.scrollTo({
              top: targetPosition,
              behavior: 'smooth'
            });
            
            if (window.innerWidth <= 768) {
              closeAllMenus();
            }
          }
        }
      });
    });

    // ===== PAGINATION =====
    const tableBody = document.getElementById('jenisSampahTableBody');
    const paginationControls = document.getElementById('paginationControls');
    
    if (tableBody && paginationControls) {
      const rows = tableBody.getElementsByTagName('tr');
      const prevButton = document.getElementById('prevButton');
      const nextButton = document.getElementById('nextButton');
      const pageInfo = document.getElementById('pageInfo');

      if (prevButton && nextButton && pageInfo) {
        const itemsPerPage = 10;
        const totalItems = rows.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        let currentPage = 1;

        function displayPage(page) {
          currentPage = page;
          const startIndex = (page - 1) * itemsPerPage;
          const endIndex = startIndex + itemsPerPage;

          for (let i = 0; i < totalItems; i++) {
            if (i >= startIndex && i < endIndex) {
              rows[i].style.display = "";
            } else {
              rows[i].style.display = "none";
            }
          }
          updatePaginationControls();
        }

        function updatePaginationControls() {
          pageInfo.textContent = `Halaman ${currentPage} dari ${totalPages}`;
          prevButton.disabled = currentPage === 1;
          nextButton.disabled = currentPage === totalPages;
        }

        prevButton.addEventListener('click', () => {
          if (currentPage > 1) {
            displayPage(currentPage - 1);
          }
        });

        nextButton.addEventListener('click', () => {
          if (currentPage < totalPages) {
            displayPage(currentPage + 1);
          }
        });

        if (totalItems > 0 && totalPages > 0) {
          displayPage(1);
        } else {
          paginationControls.style.display = 'none';
        }
      }
    }

    document.querySelectorAll('.dropdown-menu a').forEach(link => {
      link.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
          setTimeout(() => {
            closeAllMenus();
          }, 100);
        }
      });
    });
  </script>
  
  <script src="assets/js/main.js"></script>

</body>
</html>


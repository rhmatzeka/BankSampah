<?php
include 'config/database.php';

// Table Jenis Sampah
$query_jenis_sampah = $conn->query("SELECT nama_jenis, harga_per_kg FROM jenis_sampah ORDER BY nama_jenis ASC");
$jenis_sampah_list = []; // Siapkan array kosong
if ($query_jenis_sampah && $query_jenis_sampah->num_rows > 0) {
    $jenis_sampah_list = $query_jenis_sampah->fetch_all(MYSQLI_ASSOC);
}
// Berita
$query_berita = $conn->query("SELECT judul, konten, gambar FROM berita ORDER BY tanggal_post DESC LIMIT 5"); 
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
  <title>Bank Sampah Anda</title>
  <link rel="website icon" type="png" href="assets/images/bsmam.png" />
  <link rel="stylesheet" href="assets/css/styles-index.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="nav-container">
        <div class="logo">
            <img src="assets/images/bsmam.png" alt="" style="height: 50px; width: auto;">
            Migunani Asri Madani
        </div>
        <button id="hamburger-menu">
            <i data-feather="menu"></i>
        </button>
        <div class="menu-overlay"></div>
        <div class="nav-right"> <!-- PERBAIKI: HAPUS EXTRA 'd' -->
            <ul>
                <li><a href="#About">Beranda</a></li>
                <li><a href="#Steps">Cara Kerja</a></li>
                <li class="nav-dropdown">
                    <a href="#" class="dropdown-toggle">Kontak</a>
                    <div class="dropdown-menu">
                        <a href="https://www.youtube.com/@banksampahmigunaniasrimada9587?si=VRvTW7M_A-BuiT3E" target="_blank">YouTube BS MAM</a>
                        <a href="https://www.youtube.com/channel/UCfl4CWSqsyHxavGZdjO_6wA" target="_blank">YouTube RW.05</a>
                        <a href="https://www.instagram.com/bsmam05?igsh=bG8xYnQ0NXA0anpl" target="_blank">Instagram</a>
                    </div>
                </li>
            </ul>
            <a href="login.php"><button class="login-btn">Login</button></a>
        </div>
    </div>
</header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <div class="hero-text">
        <h2>Ubah Sampah Menjadi Rupiah</h2>
        <p style="font-size: 17px; margin-bottom: 15px;">Bergabunglah dengan kami dalam misi menjaga lingkungan sambil mendapatkan keuntungan ekonomi. Setiap sampah Anda adalah investasi untuk masa depan yang lebih baik.</p>
        <a href="register.php"><button class="cta-btn">Gabung Sekarang</button></a>
      </div>
      <div class="hero-image">
        <img src="assets/images/logobs1.jpg" alt="Bank Sampah">
      </div>
    </div>
  </section>

  <!-- Tentang Kami -->
  <section class="about" id="About">
    <h2>Tentang Bank Sampah Migunani Asri Madani</h2>
    <p>
      Kami adalah organisasi masyarakat yang berkomitmen dalam pengelolaan limbah berkelanjutan. Melalui sistem seperti perbankan, kami membantu masyarakat mengubah sampah menjadi aset bernilai ekonomi sambil menjaga kelestarian lingkungan.
    </p>
    
    <div class="visi-misi">
      <div class="visi">
        <h3>🎯 Visi</h3>
        <p>Mewujudkan lingkungan bersih, sehat, dan berkelanjutan melalui pengelolaan sampah yang bernilai ekonomi.</p>
      </div>
      <div class="misi">
        <h3>📋 Misi Kami</h3>
        <ul style="text-align: left; color: var(--text-light); font-size: 13px;">
          <li style="margin-bottom: 8px;">Meningkatkan kesadaran masyarakat tentang pentingnya pemilahan sampah</li>
          <li style="margin-bottom: 8px;">Mengubah sampah menjadi sumber daya bernilai ekonomi</li>
          <li style="margin-bottom: 8px;">Mendorong partisipasi aktif dalam menjaga kebersihan lingkungan</li>
          <li>Menjalin kerja sama dengan pemerintah dan mitra strategis</li>
        </ul>
      </div>
    </div>

    <h2>Tim Pengurus Bank Sampah</h2>
    <p style="color: var(--text-light); margin-bottom: 30px; text-align: center; font-size: 14px;">Tim profesional yang berdedikasi untuk mengelola program bank sampah dengan transparan dan bertanggung jawab.</p>
    
    <div class="team-grid">
      <div class="team-card">
        <img src="assets/images/profil/1.png" alt="PURWONO">
        <h4>PURWONO</h4>
        <p class="role">Pembina</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/2.png" alt="BAMBANG SETYO TRIWIYANTO">
        <h4>BAMBANG SETYO TRIWIYANTO</h4>
        <p class="role">Pembina</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/3.png" alt="NURHILALUDIN">
        <h4>NURHILALUDIN</h4>
        <p class="role">Pembina</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/4.png" alt="VIVI FITRIANI">
        <h4>VIVI FITRIANI</h4>
        <p class="role">Ketua</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/5.png" alt="SHINTA DEWI">
        <h4>SHINTA DEWI</h4>
        <p class="role">Sekretaris</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/7.png" alt="SUPRAMININGSIH">
        <h4>SUPRAMININGSIH</h4>
        <p class="role">Bendahara</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/6.png" alt="CHRISTINA IKA ANDRIWARINI">
        <h4>CHRISTINA IKA ANDRIWARINI</h4>
        <p class="role">Penimbangan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/11.png" alt="ROHAYAH">
        <h4>ROHAYAH</h4>
        <p class="role">Penimbangan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/12.png" alt="YANI ASTUTI">
        <h4>YANI ASTUTI</h4>
        <p class="role">Penimbangan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/16.png" alt="SISTI IRAWATI">
        <h4>SISTI IRAWATI</h4>
        <p class="role">Penimbangan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/17.png" alt="NITA LESTARI YANTI">
        <h4>NITA LESTARI YANTI</h4>
        <p class="role">Penimbangan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/8.png" alt="ISTININGSIH RAHAYU">
        <h4>ISTININGSIH RAHAYU</h4>
        <p class="role">Pencatatan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/9.png" alt="ATI KARMILA">
        <h4>ATI KARMILA</h4>
        <p class="role">Pencatatan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/10.png" alt="YATUN">
        <h4>YATUN</h4>
        <p class="role">Pencatatan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/13.png" alt="SITI AINUN RANGKUTI">
        <h4>SITI AINUN RANGKUTI</h4>
        <p class="role">Pencatatan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/15.png" alt="TRI DATI NINGSIH">
        <h4>TRI DATI NINGSIH</h4>
        <p class="role">Pencatatan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/14.png" alt="KARTIKA">
        <h4>KARTIKA</h4>
        <p class="role">Pemilahan</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/18.png" alt="YULIANSIH">
        <h4>YULIANSIH</h4>
        <p class="role">Anggota</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/19.png" alt="TARMINI">
        <h4>TARMINI</h4>
        <p class="role">Anggota</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/20.png" alt="IDA NURSANTI">
        <h4>IDA NURSANTI</h4>
        <p class="role">Anggota</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/21.png" alt="IDA NURSANTI">
        <h4>IDA NURSANTI</h4>
        <p class="role">Anggota</p>
      </div>
      <div class="team-card">
        <img src="assets/images/profil/22.png" alt="RAMTONO">
        <h4>RAMTONO</h4>
        <p class="role">Anggota (Tidak Tetap)</p>
      </div>
    </div>

    <!-- Struktur Carousel -->
    <div class="struktur-carousel">
      <button class="arrow prev">&#10094;</button>
      <div class="struktur-track">
        
        <?php if (empty($berita_list)): ?>
            <div class="struktur-card">
              <p style="text-align:center; padding: 20px;">Belum ada berita atau kegiatan.</p>
            </div>
        <?php else: ?>
            <?php foreach ($berita_list as $berita): ?>
              <div class="struktur-card">
                <img src="assets/images/berita/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                <p>
                    <strong><?php echo htmlspecialchars($berita['judul']); ?></strong><br>
                    <?php 
                        $konten_singkat = htmlspecialchars($berita['konten']);
                        if (strlen($konten_singkat) > 100) {
                            $konten_singkat = substr($konten_singkat, 0, 100) . '...';
                        }
                        echo $konten_singkat;
                    ?>
                </p>
              </div>
            <?php endforeach; ?>
        <?php endif; ?>

      </div>
      <button class="arrow next">&#10095;</button>
    </div>
  </section>

  <!-- Cara Kerja Section -->
  <section class="steps" id="Steps">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 5%;">
      <h2>Bagaimana Cara Kerjanya?</h2>
      <p style="color: var(--text-light); margin-bottom: 40px; font-size: 15px;">Proses yang mudah dan transparan untuk membantu Anda menukar sampah dengan uang tunai</p>
      
      <div class="step-container">
        <div class="step">
          <img src="assets/images/logobs9.png" alt="Kumpulkan Sampah">
          <p>📦 Kumpulkan Sampah</p>
          <p style="font-size: 12px; color: var(--text-light); margin-top: 8px;">Kumpulkan sampah yang masih bernilai jual dengan hati-hati</p>
        </div>
        <div class="step">
          <img src="assets/images/logobs8.png" alt="Timbang">
          <p>⚖️ Timbang di Bank Sampah</p>
          <p style="font-size: 12px; color: var(--text-light); margin-top: 8px;">Bawa ke bank sampah kami untuk ditimbang dan diverifikasi</p>
        </div>
        <div class="step">
          <img src="assets/images/logobs7.png" alt="Terima Saldo">
          <p>💰 Dapatkan Saldo Rupiah</p>
          <p style="font-size: 12px; color: var(--text-light); margin-top: 8px;">Terima saldo langsung ke rekening atau tunai</p>
        </div>
      </div>

      <h3>Daftar Harga Sampah yang Kami Terima</h3>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Jenis Sampah</th>
              <th>Harga per Kg (Rp)</th>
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
                  <td>Rp <?php echo number_format($sampah['harga_per_kg'], 0, ',', '.'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div id="paginationControls" class="pagination-controls">
        <button id="prevButton" disabled>← Sebelumnya</button>
        <span id="pageInfo" class="page-info">Halaman 1 dari 1</span>
        <button id="nextButton" disabled>Selanjutnya →</button>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="main-footer">
  <div class="footer-content">
    <p>&copy; <?php echo $tahunSekarang; ?> <a href="https://github.com/draprotez">draprotez</a>. All Rights Reserved.</p>
    </div>
  </footer>

  <script>
    // Inisialisasi Feather Icons
    feather.replace();

    // Deklarasi variabel global
    const hamburgerMenu = document.getElementById('hamburger-menu');
    const navRight = document.querySelector('.nav-right');
    const menuOverlay = document.querySelector('.menu-overlay');
    const navDropdown = document.querySelector('.nav-dropdown');
    const dropdownToggle = document.querySelector('.dropdown-toggle');

    // ===== FIX: FUNGSI UNTUK MENUTUP SEMUA MENU =====
    function closeAllMenus() {
        if (navRight) navRight.classList.remove('active');
        if (menuOverlay) menuOverlay.classList.remove('active');
        if (navDropdown) navDropdown.classList.remove('active');
        
        // Kembalikan icon ke menu
        if (hamburgerMenu) {
            const icon = hamburgerMenu.querySelector('i');
            if (icon) {
                icon.setAttribute('data-feather', 'menu');
                feather.replace();
            }
        }
    }

    // ===== HAMBURGER MENU =====
    if (hamburgerMenu && navRight && menuOverlay) {
        hamburgerMenu.addEventListener('click', function(e) {
            e.stopPropagation();
            const isActive = navRight.classList.contains('active');
            
            // Tutup semua menu dulu
            closeAllMenus();
            
            // Jika sebelumnya tidak aktif, buka menu utama
            if (!isActive) {
                navRight.classList.add('active');
                menuOverlay.classList.add('active');
                
                // Ganti icon ke close
                const icon = this.querySelector('i');
                if (icon) {
                    icon.setAttribute('data-feather', 'x');
                    feather.replace();
                }
            }
        });
    }

    // ===== DROPDOWN KONTAK - FIXED VERSION =====
    if (dropdownToggle && navDropdown) {
        dropdownToggle.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                e.stopPropagation();
                
                // Tutup dropdown lain jika ada yang terbuka
                document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
                    if (dropdown !== navDropdown) {
                        dropdown.classList.remove('active');
                    }
                });
                
                // Toggle dropdown yang diklik
                navDropdown.classList.toggle('active');
                
                // Pastikan menu utama tetap terbuka di mobile
                if (navRight) navRight.classList.add('active');
                if (menuOverlay) menuOverlay.classList.add('active');
            }
        });

        // Untuk desktop - hover functionality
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

    // ===== OVERLAY UNTUK MENUTUP MENU =====
    if (menuOverlay) {
        menuOverlay.addEventListener('click', function() {
            closeAllMenus();
        });
    }

    // ===== TUTUP MENU SAAT KLIK DI LUAR - FIXED =====
    document.addEventListener('click', function(e) {
        // Jika klik di luar navbar dan bukan hamburger menu
        if (!e.target.closest('.navbar') && !e.target.closest('#hamburger-menu')) {
            closeAllMenus();
        }
        
        // Jika klik di luar dropdown kontak di desktop
        if (window.innerWidth > 768 && navDropdown) {
            if (!e.target.closest('.nav-dropdown')) {
                const dropdownMenu = navDropdown.querySelector('.dropdown-menu');
                if (dropdownMenu) dropdownMenu.style.display = 'none';
            }
        }
        
        // Jika klik di luar dropdown kontak di mobile
        if (window.innerWidth <= 768 && navDropdown) {
            if (!e.target.closest('.nav-dropdown')) {
                navDropdown.classList.remove('active');
            }
        }
    });

    // ===== RESIZE HANDLER - FIXED =====
    window.addEventListener('resize', function() {
        // Reset semua menu saat resize ke desktop
        if (window.innerWidth > 768) {
            closeAllMenus();
            
            // Reset dropdown display untuk desktop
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
                    // Hitung offset untuk navbar fixed
                    const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Tutup menu mobile setelah klik link
                    if (window.innerWidth <= 768) {
                        closeAllMenus();
                    }
                }
            }
        });
    });

    // ===== CAROUSEL FUNCTIONALITY =====
    const prev = document.querySelector('.prev');
    const next = document.querySelector('.next');
    const track = document.querySelector('.struktur-track');
    
    if (prev && next && track) {
        let position = 0;
        const cardWidth = 320;
        const totalCards = track.children.length;
        const maxPosition = -((totalCards - 1) * cardWidth);

        next.addEventListener('click', () => {
            position -= cardWidth;
            if (position < maxPosition) position = 0;
            track.style.transform = `translateX(${position}px)`;
        });

        prev.addEventListener('click', () => {
            position += cardWidth;
            if (position > 0) position = maxPosition;
            track.style.transform = `translateX(${position}px)`;
        });
    }

    // ===== PAGINATION FUNCTIONALITY =====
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
                        rows[i].classList.remove('hidden-row');
                        rows[i].style.display = "";
                    } else {
                        rows[i].classList.add('hidden-row');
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

    // ===== FIX: EVENT LISTENER UNTUK LINK DROPDOWN =====
    document.querySelectorAll('.dropdown-menu a').forEach(link => {
        link.addEventListener('click', function(e) {
            // Biarkan link berfungsi normal
            if (window.innerWidth <= 768) {
                // Tutup menu mobile setelah klik link dropdown
                setTimeout(() => {
                    closeAllMenus();
  <script src="assets/js/main.js"></script>

</body>
</html>


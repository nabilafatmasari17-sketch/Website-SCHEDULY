<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: $role/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> - SCHEDULY - Sistem Informasi Penjadwalan Kuliah Akademik</title>
    <meta name="description" content="SCHEDULY - Platform modern untuk mengelola jadwal perkuliahan secara efisien. Universitas Lampung.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="landing-nav">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <div class="nav-logo"><i class="fas fa-calendar-alt"></i></div>
                <span>SCHEDULY<span>
            </a>
            <div class="nav-links">
                <a href="#features">Fitur</a>
                <a href="#about">Tentang</a>
                <a href="#roles">Pengguna</a>
                <a href="#contact">Kontak</a>
            </div>
            <div class="nav-actions">
                <a href="login.php" class="btn btn-outline-light btn-sm">Masuk</a>
                <a href="register.php" class="btn btn-accent btn-sm">Daftar</a>
            </div>
            <button class="nav-mobile-toggle" id="navToggle"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero-section">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge"><i class="fas fa-rocket"></i> Platform Akademik Modern</div>
                <h1>Kelola Jadwal Kuliah<br><span class="gradient-text">Lebih Cerdas & Efisien</span></h1>
                <p>SCHEDULY adalah sistem informasi manajemen jadwal kuliah yang dirancang untuk memudahkan seluruh civitas akademika dalam mengatur, melihat, dan mengelola jadwal perkuliahan secara efektif dan terstruktur.</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn btn-primary btn-lg"><i class="fas fa-user-plus"></i> Daftar Sekarang</a>
                    <a href="#features" class="btn btn-ghost btn-lg"><i class="fas fa-arrow-down"></i> Pelajari Lebih Lanjut</a>
                </div>
                
            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features-section" id="features">
        <div class="section-container">
            <div class="section-header">
                <div class="section-badge">Fitur Unggulan</div>
                <h2>Semua yang Anda Butuhkan<br>dalam Satu Platform</h2>
                <p>SCHEDULY hadir dengan berbagai fitur untuk mendukung manajemen jadwal perkuliahan agar lebih mudah diakses dan dikelola oleh pengguna.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h3>Manajemen Jadwal</h3>
                    <p>Buat, edit, dan kelola jadwal perkuliahan dengan mudah. Deteksi otomatis konflik ruang dan dosen.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                    <h3>Multi-Role Access</h3>
                    <p>Tiga level akses: Admin, Dosen, dan Mahasiswa. Setiap role memiliki dashboard dan fitur tersendiri.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-search"></i></div>
                    <h3>Pencarian Cepat</h3>
                    <p>Temukan jadwal, dosen, mata kuliah, dan ruang kelas dalam hitungan detik.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <h3>Pengumuman</h3>
                    <p>Sistem pengumuman terintegrasi untuk info akademik, perubahan jadwal, dan berita penting lainnya.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Responsif</h3>
                    <p>Akses dari perangkat apapun — desktop, tablet, maupun smartphone dengan tampilan optimal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about-section" id="about">
        <div class="section-container">
            <div class="about-grid">
                <div class="about-content">
                    <div class="section-badge">Tentang SCHEDULY</div>
                    <h2>Dibangun untuk Kampus Modern</h2>
                    <p>SCHEDULY (Sistem Cerdas Pengelolaan Jadwal Kuliah) adalah platform berbasis web yang dikembangkan khusus untuk Program Studi Pendidikan Teknologi Informasi, Universitas Lampung.</p>
                    <p>Sistem ini dirancang untuk menggantikan pengelolaan jadwal manual yang rentan error, dengan solusi digital yang cepat, akurat, dan mudah digunakan oleh seluruh civitas akademika.</p>
                    <div class="about-highlights">
                        <div class="highlight"><i class="fas fa-check-circle"></i> Deteksi konflik jadwal otomatis</div>
                        <div class="highlight"><i class="fas fa-check-circle"></i> Manajemen data terpusat</div>
                        <div class="highlight"><i class="fas fa-check-circle"></i> Keamanan data dengan enkripsi password</div>
                        <div class="highlight"><i class="fas fa-check-circle"></i> Log aktivitas untuk audit trail</div>
                    </div>
                </div>
                <div class="about-visual">
                    <div class="about-card">
                        <div class="about-icon-big"><i class="fas fa-graduation-cap"></i></div>
                        <h3>Universitas Lampung</h3>
                        <p>Program Studi Pendidikan Teknologi Informasi</p>
                        <p>Fakultas Keguruan dan Ilmu Pendidikan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ROLES -->
    <section class="roles-section" id="roles">
        <div class="section-container">
            <div class="section-header">
                <div class="section-badge">Siapa yang Bisa Menggunakan?</div>
                <h2>Tiga Role, Satu Platform</h2>
                <p>Daftar sesuai peran Anda dan nikmati fitur yang dirancang khusus.</p>
            </div>
            <div class="roles-grid">
                <div class="role-card role-admin">
                    <div class="role-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Administrator</h3>
                    <p>Kelola seluruh sistem: jadwal, dosen, mahasiswa, ruang, mata kuliah, pengumuman, dan pengguna.</p>
                    <ul>
                        <li><i class="fas fa-check"></i> CRUD semua data</li>
                        <li><i class="fas fa-check"></i> Manajemen pengguna</li>
                        <li><i class="fas fa-check"></i> Log aktivitas</li>
                        <li><i class="fas fa-check"></i> Pengumuman</li>
                    </ul>
                </div>
                <div class="role-card role-dosen">
                    <div class="role-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3>Dosen</h3>
                    <p>Lihat jadwal mengajar, kelola profil, dan dapatkan informasi akademik terbaru.</p>
                    <ul>
                        <li><i class="fas fa-check"></i> Jadwal mengajar</li>
                        <li><i class="fas fa-check"></i> Filter per hari</li>
                        <li><i class="fas fa-check"></i> Profil & password</li>
                        <li><i class="fas fa-check"></i> Pengumuman</li>
                    </ul>
                </div>
                <div class="role-card role-mahasiswa">
                    <div class="role-icon"><i class="fas fa-user-graduate"></i></div>
                    <h3>Mahasiswa</h3>
                    <p>Akses jadwal kuliah, lihat informasi kelas, dan pantau pengumuman dari dosen/admin.</p>
                    <ul>
                        <li><i class="fas fa-check"></i> Jadwal kuliah</li>
                        <li><i class="fas fa-check"></i> Filter per hari</li>
                        <li><i class="fas fa-check"></i> Profil & password</li>
                        <li><i class="fas fa-check"></i> Pengumuman</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="section-container">
            <div class="cta-box">
                <h2>Siap Mengelola Jadwal Lebih Baik?</h2>
                <p>Daftar sekarang dan rasakan kemudahan mengatur jadwal perkuliahan secara digital.</p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn btn-accent btn-lg"><i class="fas fa-user-plus"></i> Daftar Gratis</a>
                    <a href="login.php" class="btn btn-outline-light btn-lg"><i class="fas fa-sign-in-alt"></i> Sudah Punya Akun?</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="landing-footer" id="contact">
        <div class="section-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo"><div class="nav-logo"><i class="fas fa-calendar-alt"></i></div><span>SCHEDULY</span></div>
                    <p>Sistem Cerdas Pengelolaan Jadwal Kuliah — Platform modern untuk pengelolaan jadwal perkuliahan.</p>
                </div>
                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <a href="#features">Fitur</a>
                    <a href="#about">Tentang</a>
                    <a href="#roles">Pengguna</a>
                    <a href="login.php">Login</a>
                    <a href="register.php">Daftar</a>
                </div>
                <div class="footer-links">
                    <h4>Kontak</h4>
                    <a href="#"><i class="fas fa-map-marker-alt"></i> Universitas Lampung</a>
                    <a href="#"><i class="fas fa-envelope"></i> info@scheduly.unila.ac.id</a>
                    <a href="#"><i class="fas fa-phone"></i> (0721) 701609</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> SCHEDULY — Program Studi Pendidikan Teknologi Informasi, Universitas Lampung.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>

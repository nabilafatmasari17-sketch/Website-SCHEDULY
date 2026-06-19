

-- Tabel Users (untuk login semua role)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    role ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
    avatar VARCHAR(255) DEFAULT NULL,
    last_login DATETIME DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Tahun Akademik
CREATE TABLE IF NOT EXISTS tahun_akademik (
    id_ta INT AUTO_INCREMENT PRIMARY KEY,
    tahun VARCHAR(20) NOT NULL,
    semester ENUM('Ganjil','Genap') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_ta (tahun, semester)
) ENGINE=InnoDB;

-- Tabel Program Studi
CREATE TABLE IF NOT EXISTS program_studi (
    id_prodi INT AUTO_INCREMENT PRIMARY KEY,
    kode_prodi VARCHAR(20) NOT NULL UNIQUE,
    nama_prodi VARCHAR(100) NOT NULL,
    jenjang ENUM('S1','S2','S3','D3','D4') NOT NULL DEFAULT 'S1',
    fakultas VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Dosen
CREATE TABLE IF NOT EXISTS dosen (
    id_dosen INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    nip VARCHAR(30) NOT NULL UNIQUE,
    nama_dosen VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_telp VARCHAR(20) DEFAULT NULL,
    bidang_keahlian VARCHAR(200) DEFAULT NULL,
    id_prodi INT DEFAULT NULL,
    status ENUM('Aktif','Nonaktif','Cuti') NOT NULL DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (id_prodi) REFERENCES program_studi(id_prodi) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    npm VARCHAR(20) NOT NULL UNIQUE,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    no_telp VARCHAR(20) DEFAULT NULL,
    kelas VARCHAR(20) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    id_prodi INT DEFAULT NULL,
    status ENUM('Aktif','Nonaktif','Cuti','Lulus') NOT NULL DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (id_prodi) REFERENCES program_studi(id_prodi) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Mata Kuliah
CREATE TABLE IF NOT EXISTS mata_kuliah (
    id_matkul INT AUTO_INCREMENT PRIMARY KEY,
    kode_matkul VARCHAR(20) NOT NULL UNIQUE,
    nama_matkul VARCHAR(100) NOT NULL,
    sks INT NOT NULL DEFAULT 2,
    semester_matkul VARCHAR(10) DEFAULT NULL,
    jenis ENUM('Wajib','Pilihan') NOT NULL DEFAULT 'Wajib',
    id_prodi INT DEFAULT NULL,
    deskripsi TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_prodi) REFERENCES program_studi(id_prodi) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Ruang
CREATE TABLE IF NOT EXISTS ruang (
    id_ruang INT AUTO_INCREMENT PRIMARY KEY,
    kode_ruang VARCHAR(20) NOT NULL UNIQUE,
    nama_ruang VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL DEFAULT 30,
    gedung VARCHAR(50) DEFAULT NULL,
    lantai INT DEFAULT NULL,
    fasilitas TEXT DEFAULT NULL,
    status ENUM('Tersedia','Tidak Tersedia','Maintenance') NOT NULL DEFAULT 'Tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Jadwal
CREATE TABLE IF NOT EXISTS jadwal (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_dosen INT NOT NULL,
    id_matkul INT NOT NULL,
    id_ruang INT NOT NULL,
    id_ta INT DEFAULT NULL,
    hari ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    status ENUM('Aktif','Nonaktif','Dibatalkan') NOT NULL DEFAULT 'Aktif',
    catatan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_dosen) REFERENCES dosen(id_dosen) ON DELETE CASCADE,
    FOREIGN KEY (id_matkul) REFERENCES mata_kuliah(id_matkul) ON DELETE CASCADE,
    FOREIGN KEY (id_ruang) REFERENCES ruang(id_ruang) ON DELETE CASCADE,
    FOREIGN KEY (id_ta) REFERENCES tahun_akademik(id_ta) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Log Aktivitas
CREATE TABLE IF NOT EXISTS activity_log (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel Pengumuman
CREATE TABLE IF NOT EXISTS pengumuman (
    id_pengumuman INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    kategori ENUM('Umum','Akademik','Jadwal','Penting') NOT NULL DEFAULT 'Umum',
    user_id INT NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- DATA AWAL (SAMPLE DATA)
-- ============================================

-- Tahun Akademik
INSERT INTO tahun_akademik (tahun, semester, is_active) VALUES
('2024/2025', 'Genap', 1),
('2024/2025', 'Ganjil', 0);

-- Program Studi
INSERT INTO program_studi (kode_prodi, nama_prodi, jenjang, fakultas) VALUES
('PTI', 'Pendidikan Teknologi Informasi', 'S1', 'Fakultas Keguruan dan Ilmu Pendidikan');

-- Admin default (password: admin123 -> bcrypt)
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@unila.ac.id', 'admin');

-- Dosen
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('dosen1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Budi Santoso, M.Kom.', 'budi@unila.ac.id', 'dosen'),
('dosen2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Margaretha K. Sagala, S.T., M.Pd.', 'margaretha@unila.ac.id', 'dosen'),
('dosen3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Prof. Andi Wijaya, Ph.D.', 'andi@unila.ac.id', 'dosen');

INSERT INTO dosen (user_id, nip, nama_dosen, email, bidang_keahlian, id_prodi) VALUES
(2, '198501012010011001', 'Dr. Budi Santoso, M.Kom.', 'budi@unila.ac.id', 'Sistem Informasi & Database', 1),
(3, '199003152015042001', 'Margaretha K. Sagala, S.T., M.Pd.', 'margaretha@unila.ac.id', 'Pemrograman Web & Mobile', 1),
(4, '197812202005011002', 'Prof. Andi Wijaya, Ph.D.', 'andi@unila.ac.id', 'Jaringan Komputer & Keamanan', 1);

-- Mahasiswa
INSERT INTO users (username, password, nama_lengkap, email, role) VALUES
('2453025003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nabila Fatma Sari', 'nabila@students.unila.ac.id', 'mahasiswa'),
('2453025010', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmad Rizki', 'ahmad@students.unila.ac.id', 'mahasiswa');

INSERT INTO mahasiswa (user_id, npm, nama_mahasiswa, email, kelas, semester, id_prodi) VALUES
(5, '2453025003', 'Nabila Fatma Sari', 'nabila@students.unila.ac.id', 'PTI 24 A', '2', 1),
(6, '2453025010', 'Ahmad Rizki', 'ahmad@students.unila.ac.id', 'PTI 24 A', '2', 1);

-- Mata Kuliah
INSERT INTO mata_kuliah (kode_matkul, nama_matkul, sks, semester_matkul, jenis, id_prodi) VALUES
('PTI201', 'Proyek Teknologi Informasi', 3, '2', 'Wajib', 1),
('PTI202', 'Basis Data', 3, '2', 'Wajib', 1),
('PTI203', 'Pemrograman Web', 3, '2', 'Wajib', 1),
('PTI204', 'Algoritma dan Struktur Data', 3, '2', 'Wajib', 1),
('PTI205', 'Jaringan Komputer', 2, '2', 'Wajib', 1),
('PTI206', 'Sistem Operasi', 2, '2', 'Pilihan', 1);

-- Ruang
INSERT INTO ruang (kode_ruang, nama_ruang, kapasitas, gedung, lantai, fasilitas) VALUES
('GIK-01', 'Lab Komputer 1', 40, 'Gedung Informatika', 1, 'AC, Proyektor, 40 PC'),
('GIK-02', 'Lab Komputer 2', 35, 'Gedung Informatika', 1, 'AC, Proyektor, 35 PC'),
('GIK-03', 'Ruang Teori A', 50, 'Gedung Informatika', 2, 'AC, Proyektor, Whiteboard'),
('GIK-04', 'Ruang Teori B', 45, 'Gedung Informatika', 2, 'AC, Proyektor, Whiteboard');

-- Jadwal
INSERT INTO jadwal (id_dosen, id_matkul, id_ruang, id_ta, hari, jam_mulai, jam_selesai, kelas, semester) VALUES
(1, 1, 1, 1, 'Senin', '08:00:00', '10:30:00', 'PTI 24 A', '2'),
(2, 2, 2, 1, 'Senin', '13:00:00', '15:30:00', 'PTI 24 A', '2'),
(3, 3, 1, 1, 'Selasa', '08:00:00', '10:30:00', 'PTI 24 A', '2'),
(1, 4, 3, 1, 'Rabu', '10:00:00', '12:30:00', 'PTI 24 A', '2'),
(2, 5, 2, 1, 'Kamis', '08:00:00', '09:40:00', 'PTI 24 A', '2'),
(3, 6, 4, 1, 'Jumat', '13:00:00', '14:40:00', 'PTI 24 A', '2');

-- Pengumuman
INSERT INTO pengumuman (judul, isi, kategori, user_id) VALUES
('Selamat Datang di SIMJAKU', 'Sistem Informasi Manajemen Jadwal Kuliah telah aktif. Silakan gunakan sistem ini untuk melihat dan mengelola jadwal perkuliahan.', 'Umum', 1),
('Perubahan Jadwal Semester Genap', 'Jadwal perkuliahan semester genap 2024/2025 telah diperbarui. Silakan cek jadwal terbaru masing-masing.', 'Jadwal', 1);

-- Note: Semua password default adalah "password" (bcrypt hash)
-- Login:
--   Admin: username=admin, password=password
--   Dosen: username=dosen1/dosen2/dosen3, password=password
--   Mahasiswa: username=2453025003/2453025010, password=password

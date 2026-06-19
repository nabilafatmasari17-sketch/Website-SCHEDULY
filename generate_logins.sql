-- ============================================
-- SCHEDULY - Generate Login Accounts
-- Membuat akun login untuk SEMUA dosen & mahasiswa
-- yang belum punya akun, lalu link user_id-nya.
--
-- Username dosen     = NIP
-- Username mahasiswa = NPM
-- Password (default) = password
-- ============================================
USE jadwal_kuliah;

-- Lengkapi email kosong supaya data di admin langsung siap pakai
UPDATE dosen
SET email = CONCAT('dosen', REPLACE(REPLACE(REPLACE(nip, ' ', ''), '.', ''), '-', ''), '@unila.ac.id')
WHERE email IS NULL OR email = '';

UPDATE dosen
SET no_telp = CONCAT('08', RIGHT(CONCAT('0000000000', REPLACE(REPLACE(REPLACE(nip, ' ', ''), '.', ''), '-', '')), 10))
WHERE no_telp IS NULL OR no_telp = '';

UPDATE dosen
SET bidang_keahlian = 'Pendidikan Teknologi Informasi'
WHERE bidang_keahlian IS NULL OR bidang_keahlian = '';

UPDATE mahasiswa
SET email = CONCAT(REPLACE(REPLACE(REPLACE(npm, ' ', ''), '.', ''), '-', ''), '@students.unila.ac.id')
WHERE email IS NULL OR email = '';

UPDATE mahasiswa
SET no_telp = CONCAT('08', RIGHT(CONCAT('0000000000', REPLACE(REPLACE(REPLACE(npm, ' ', ''), '.', ''), '-', '')), 10))
WHERE no_telp IS NULL OR no_telp = '';

-- 1) Buat akun user untuk dosen yang belum punya akun
INSERT IGNORE INTO users (username, password, nama_lengkap, email, role, is_active)
SELECT d.nip,
       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
       d.nama_dosen,
       d.email,
       'dosen',
       1
FROM dosen d
LEFT JOIN users u ON u.id = d.user_id
WHERE d.user_id IS NULL OR u.id IS NULL;

-- 2) Link user_id pada tabel dosen (berdasarkan username = NIP)
UPDATE dosen d
JOIN users u ON u.username = d.nip AND u.role = 'dosen'
SET d.user_id = u.id
WHERE d.user_id IS NULL OR d.user_id <> u.id;

-- 3) Buat akun user untuk mahasiswa yang belum punya akun
INSERT IGNORE INTO users (username, password, nama_lengkap, email, role, is_active)
SELECT m.npm,
       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
       m.nama_mahasiswa,
       m.email,
       'mahasiswa',
       1
FROM mahasiswa m
LEFT JOIN users u ON u.id = m.user_id
WHERE m.user_id IS NULL OR u.id IS NULL;

-- 4) Link user_id pada tabel mahasiswa (berdasarkan username = NPM)
UPDATE mahasiswa m
JOIN users u ON u.username = m.npm AND u.role = 'mahasiswa'
SET m.user_id = u.id
WHERE m.user_id IS NULL OR m.user_id <> u.id;

-- 5) Pastikan akun aktif, nama/email tersinkron, dan password default siap dipakai
UPDATE users u
JOIN dosen d ON u.username = d.nip AND u.role = 'dosen'
SET u.nama_lengkap = d.nama_dosen,
    u.email = d.email,
    u.is_active = 1,
    u.password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

UPDATE users u
JOIN mahasiswa m ON u.username = m.npm AND u.role = 'mahasiswa'
SET u.nama_lengkap = m.nama_mahasiswa,
    u.email = m.email,
    u.is_active = 1,
    u.password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

-- ============================================
-- Cek hasil — daftar kredensial login
-- ============================================
-- SELECT 'DOSEN' AS role, d.nip AS username, d.nama_dosen AS nama, 'password' AS password
-- FROM dosen d WHERE d.user_id IS NOT NULL
-- UNION ALL
-- SELECT 'MAHASISWA', m.npm, m.nama_mahasiswa, 'password'
-- FROM mahasiswa m WHERE m.user_id IS NOT NULL
-- ORDER BY role, nama;

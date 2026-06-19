-- Tambah kolom status ke tabel dosen
ALTER TABLE dosen
  ADD COLUMN IF NOT EXISTS status ENUM('Aktif','Nonaktif','Cuti')
  NOT NULL DEFAULT 'Aktif';

-- Tambah kolom status ke tabel mahasiswa
ALTER TABLE mahasiswa
  ADD COLUMN IF NOT EXISTS status ENUM('Aktif','Nonaktif','Cuti','Lulus')
  NOT NULL DEFAULT 'Aktif';

-- Tambah kolom status ke tabel ruang
ALTER TABLE ruang
  ADD COLUMN IF NOT EXISTS status ENUM('Tersedia','Tidak Tersedia','Maintenance')
  NOT NULL DEFAULT 'Tersedia';

-- Tambah kolom status ke tabel jadwal
ALTER TABLE jadwal
  ADD COLUMN IF NOT EXISTS status ENUM('Aktif','Nonaktif','Dibatalkan')
  NOT NULL DEFAULT 'Aktif';

-- Tambah kolom catatan ke jadwal (opsional, bila belum ada)
ALTER TABLE jadwal
  ADD COLUMN IF NOT EXISTS catatan TEXT NULL;

-- Set semua data lama menjadi Aktif/Tersedia
UPDATE dosen SET status='Aktif' WHERE status IS NULL OR status='';
UPDATE mahasiswa SET status='Aktif' WHERE status IS NULL OR status='';
UPDATE ruang SET status='Tersedia' WHERE status IS NULL OR status='';
UPDATE jadwal SET status='Aktif' WHERE status IS NULL OR status='';

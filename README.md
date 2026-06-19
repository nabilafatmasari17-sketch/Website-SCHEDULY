# SIMJAKU v3 - Sistem Informasi Manajemen Jadwal Kuliah

## Instalasi
1. Copy folder `simjaku` ke `htdocs` atau `www`
2. Buat database di MySQL, lalu import file `sql/database.sql`
3. Sesuaikan konfigurasi di `includes/config.php`
4. Akses via browser: `http://localhost/simjaku/`

## Fitur
- **Landing Page** - Halaman utama dengan penjelasan web dan fitur
- **Registrasi** - Daftar akun sebagai Mahasiswa atau Dosen
- **Login** - Masuk sesuai role masing-masing
- **Dashboard Admin** - Kelola semua data (jadwal, dosen, mahasiswa, ruang, matkul, user, pengumuman)
- **Dashboard Dosen** - Lihat jadwal mengajar, profil, pengumuman
- **Dashboard Mahasiswa** - Lihat jadwal kuliah, profil, pengumuman
- **Deteksi Konflik Jadwal** - Otomatis cek bentrok ruang/dosen

## Akun Default Admin
- Username: `admin`
- Password: `password`

## Registrasi
Siapapun bisa mendaftar sebagai Dosen atau Mahasiswa melalui halaman Daftar.

# CARA LOGIN — SCHEDULY

## 1. Jalankan SQL pembuat akun

Buka phpMyAdmin → pilih database `jadwal_kuliah` → tab **SQL** →
Import / paste isi file:

    sql/generate_logins.sql

Script ini akan:
- Membuat akun user untuk SEMUA dosen di tabel `dosen` (username = NIP)
- Membuat akun user untuk SEMUA mahasiswa di tabel `mahasiswa` (username = NPM)
- Mengisi email kosong otomatis (`@unila.ac.id` untuk dosen dan `@students.unila.ac.id` untuk mahasiswa)
- Meng-link `user_id` di tabel dosen & mahasiswa, supaya jadwal yang
  diinput admin langsung muncul di dashboard masing-masing user.
- Menyetel akun dosen/mahasiswa menjadi aktif dan password default `password`.

> Aman dijalankan ulang. Akun yang sudah ada tidak akan terduplikasi.

## 2. Password default semua akun

    password

(Ganti via menu Profil setelah login.)

## 3. Username

| Role      | Username                          |
| --------- | --------------------------------- |
| Admin     | `admin`                           |
| Dosen     | NIP dosen (lihat menu Kelola Dosen) |
| Mahasiswa | NPM mahasiswa (lihat menu Kelola Mahasiswa) |

## 4. Lihat daftar lengkap username

Jalankan query ini di phpMyAdmin:

```sql
SELECT 'DOSEN' AS role, nip AS username, nama_dosen AS nama
FROM dosen
UNION ALL
SELECT 'MAHASISWA', npm, nama_mahasiswa
FROM mahasiswa
ORDER BY role, nama;
```

## 5. Setelah login

- Mahasiswa → otomatis melihat jadwal sesuai **kelas** yang diinput admin.
  Kalau 1 mata kuliah punya beberapa dosen pengampu, akan muncul **1 baris**
  dengan semua dosen tercantum di bawahnya.
- Dosen → otomatis melihat jadwal mengajar sesuai `id_dosen` yang dipilih
  admin saat input jadwal.

## Catatan penting

Saat admin **menambah dosen / mahasiswa baru** lewat menu admin, akun login
sekarang otomatis dibuat dan jadwalnya langsung tampil di sisi user.

Kalau dosen/mahasiswa sudah terlanjur dibuat tanpa akun, jalankan ulang
`sql/generate_logins.sql` untuk membuat dan menyinkronkan akun yang masih kosong.

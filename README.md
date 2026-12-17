# Mini Digital Library

Aplikasi perpustakaan mini menggunakan PHP Native, MySQLi, dan Bootstrap 5.

## Kebutuhan
- XAMPP (Apache dan MySQL)
- PHP 8+
- Browser dan editor kode

## Instalasi
1. Salin folder `project_perpustakaan` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan Apache dan MySQL.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
4. Import file `db_perpustakaan.sql` melalui menu Import di phpMyAdmin. Setelah database berhasil dibuat, buka `http://localhost/project_perpustakaan/setup.php` untuk membuat tabel dan akun awal.
5. Pastikan pengaturan database pada `config/koneksi.php` sesuai XAMPP.
6. Buat folder `uploads` jika belum ada dan pastikan PHP boleh menulis ke folder tersebut.
7. Buka `http://localhost/project_perpustakaan/`.
8. Login awal: username `admin`, password `admin123`.
9. Setelah setup berhasil, hapus `setup.php`.

## Fitur
- Login dengan password hash, session, dan Remember Me cookie.
- Dashboard hanya dapat diakses setelah login.
- CRUD data buku.
- Upload sampul JPG/PNG maksimal 2 MB.
- Status otomatis: stok lebih dari 0 = Tersedia; stok 0 = Dipinjam.
- Sampul lama dihapus ketika diganti atau buku dihapus.

## Struktur
- `config/`: koneksi database, autentikasi, dan fungsi upload.
- `uploads/`: file sampul buku.
- `index.php`: halaman login.
- `dashboard.php`: daftar buku.
- `tambah_buku.php`, `proses_tambah.php`: proses tambah.
- `edit_buku.php`, `proses_edit.php`: proses edit.
- `hapus_buku.php`: proses hapus.
- `logout.php`: keluar aplikasi.
- `db_perpustakaan.sql`: struktur database.

## Dokumentasi pengumpulan
Tambahkan screenshot halaman login, dashboard, form tambah, form edit, dan hasil upload. Rekam video demo alur login, tambah, tampil, edit, hapus, dan logout. Buat repository GitHub, lalu push seluruh source code beserta file SQL ini.

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Implementasi autentikasi, otorisasi berbasis role, password hashing, dan manajemen sesi PHP pada kerangka aplikasi modular PHP OOP (`Lab11Web`).

## Identitas
- Nama: Cantika Fitri Hania Nasution
- NIM: 312510093
- Kelas: I252A
- Mata Kuliah: Pemrograman Web

## Struktur Direktori
```text
Lab11Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── docs/
│   └── screenshots/
│       ├── 1_struktur_direktori.png
│       ├── 2_registrasi.png
│       ├── 3_database_hash.png
│       ├── 4_login.png
│       ├── 5_dashboard_profil.png
│       ├── 6_crud_artikel.png
│       ├── 7_akses_ditolak_403.png
│       └── 8_admin_kelola.png
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   └── dashboard/
│       ├── index.php
│       └── profil.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

![Struktur Direktori Lab11Web](docs/screenshots/1_struktur_direktori.png)

## Konfigurasi Database
Pengaturan koneksi database berada pada file `config.php`:
- Host: `localhost`
- Username: `root`
- Password: `` (kosong)
- Database: `latihan1`

## Skema Tabel Users
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

## Daftar Route
| Route | Akses | Keterangan |
| :--- | :--- | :--- |
| `/artikel/index` | Publik | Menampilkan daftar artikel / data barang |
| `/artikel/tambah` | Login | Menambah data baru |
| `/artikel/ubah` | Login | Mengubah data yang dipilih |
| `/artikel/hapus` | Login | Menghapus data yang dipilih |
| `/auth/register` | Publik | Halaman pendaftaran akun baru |
| `/auth/login` | Publik | Halaman masuk pengguna |
| `/auth/logout` | Publik | Menghapus sesi dan keluar sistem |
| `/dashboard/index` | Login | Halaman utama pengguna terautentikasi |
| `/dashboard/profil` | Login | Menampilkan informasi sesi profil pengguna |
| `/admin/kelola` | Admin | Halaman manajemen khusus role `admin` |

## Akun Uji
- Akun Admin: `admin@example.com` (ubah kolom `role` menjadi `admin` melalui phpMyAdmin setelah registrasi; password tidak dicantumkan)
- Akun User Biasa: `user@example.com` (role default `user` saat registrasi; password tidak dicantumkan)

## Langkah Menjalankan dan Menguji Aplikasi

### 1. Penempatan Folder dan Layanan Web Server
1. Ekstrak folder `Lab11Web` ke dalam direktori root web server (`htdocs` pada XAMPP atau `www` pada Laragon).
2. Pastikan modul `mod_rewrite` aktif pada Apache serta layanan **Apache** dan **MySQL** sudah dijalankan.

### 2. Persiapan Database
1. Buka `http://localhost/phpmyadmin`.
2. Buat database `latihan1` lalu impor file `database.sql`.
3. Jika tabel `users` sudah ada sebelumnya tanpa kolom `password_hash` dan `role`, jalankan perintah `ALTER TABLE users` yang tersedia di dalam `database.sql`.

### 3. Registrasi Pengguna dan Verifikasi Password Hash
1. Akses `http://localhost/Lab11Web/auth/register`.
2. Isi nama, email, password (minimal 8 karakter), dan konfirmasi password, lalu klik **Daftar**.
3. Periksa tabel `users` di phpMyAdmin untuk memastikan kolom `password_hash` tersimpan sebagai hash (`$2y$...`) dan `role` bernilai `user`.

![Halaman Registrasi]![alt text](image.png)
![Verifikasi Hash Password di Database]![alt text](image-1.png)

### 4. Login, Dashboard, dan Navigasi Dinamis
1. Akses `http://localhost/Lab11Web/auth/login` dan masuk menggunakan email serta password terdaftar.
2. Setelah login berhasil, sistem memanggil `session_regenerate_id(true)`, menyimpan data sesi ke `$_SESSION["user"]`, dan mengarahkan ke `http://localhost/Lab11Web/dashboard/index`.
3. Periksa halaman profil di `http://localhost/Lab11Web/dashboard/profil` serta perubahan menu navigasi pada sidebar.

![Halaman Login]![alt text](image-2.png)
![Halaman Dashboard]![alt text](image-3.png)

### 5. Pengujian Proteksi CRUD Artikel
1. Akses `http://localhost/Lab11Web/artikel/index`.
2. Pastikan tombol tambah, ubah, dan hapus hanya dapat digunakan setelah login dan rute `/artikel/tambah`, `/artikel/ubah`, serta `/artikel/hapus` terlindungi oleh `Auth::requireLogin()`.

![Halaman CRUD Artikel]![alt text](image-4.png)

### 6. Pengujian Hak Akses Role (403 Forbidden vs Admin)
1. Saat masuk sebagai pengguna dengan role `user`, akses `http://localhost/Lab11Web/admin/kelola` dan pastikan server menolak dengan respon `403 Anda tidak memiliki hak akses.`.
2. Ubah kolom `role` akun uji menjadi `admin` melalui phpMyAdmin (`UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';`), lalu logout dan login kembali untuk membuka `/admin/kelola`.

![Respon 403 untuk Role User]![alt text](image-5.png)
![Halaman Kelola Admin]![alt text](image-6.png)

## Kendala dan Solusi
- **Path redirect mengarah ke folder lama (`/Lab10Web/`):** Menyesuaikan `RewriteBase` pada `.htaccess` menjadi `/Lab11Web/` serta menyamakan seluruh path redirect pada `Auth.php`, modul autentikasi, dan template navigasi.
- **Peringatan headers already sent:** Memastikan `session_start()` berada di baris paling awal pada `index.php` sebelum output HTML atau pemanggilan `header()`.
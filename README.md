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
- Akun Admin: `admin@example.com` (ubah kolom `role` menjadi `admin` melalui phpMyAdmin setelah registrasi)
- Akun User Biasa: `user@example.com` (role default `user` saat registrasi)



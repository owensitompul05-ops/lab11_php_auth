# Lab10Web — PHP OOP, Framework Modular, & Autentikasi Sesi

**Nama:** Margent Ouwen Sitompul  
**NIM:** 312510463  
**Mata Kuliah:** Pemrograman Web (Praktikum 10 & Praktikum 11)

## Deskripsi Proyek
Proyek ini mengimplementasikan konsep **Object-Oriented Programming (OOP)** dan **Framework Modular** (Praktikum 10) yang diintegrasikan dengan aplikasi CRUD `data_barang` dari praktikum sebelumnya, lalu diperluas dengan **Autentikasi, Registrasi, Login, Logout, Session Management, dan Hak Akses Role** (Praktikum 11) pada satu folder proyek yang sama (`lab10_php_oop/`).

## Kebutuhan Perangkat
- PHP 8.x (ekstensi `mysqli`, `mbstring`)
- MySQL / MariaDB (Laragon / XAMPP)
- Apache dengan `mod_rewrite` aktif (atau PHP Built-in Web Server untuk pengujian lokal)
- Browser & Visual Studio Code

## Instalasi & Konfigurasi Database
1. Pastikan MySQL berjalan dan impor berkas `database.sql` ke server MySQL:
   - Database: `latihan1`
   - Tabel `data_barang` (`id_barang`, `kategori`, `nama`, `gambar`, `harga_beli`, `harga_jual`, `stok`)
   - Tabel `users` (`id`, `nama`, `email` UNIQUE, `password_hash`, `role`, `created_at`)
2. Sesuaikan konfigurasi koneksi pada `config.php`:
   ```php
   $config = [
       "host" => "localhost",
       "username" => "root",
       "password" => "",
       "db_name" => "latihan1"
   ];
   ```
3. Untuk Apache, pastikan `AllowOverride All` dan `mod_rewrite` aktif dengan `RewriteBase /lab10_php_oop/` di `.htaccess`.
4. Untuk pengujian dengan PHP Built-in Web Server:
   ```bash
   php -S localhost:8090 index.php
   ```
   (Atau akses langsung file latihan OOP seperti `mobil.php`, `mahasiswa.php`, `produk.php`, `form_input.php` dengan `php -S localhost:8090`).

## Struktur Direktori
```text
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── mobil.php
├── mahasiswa.php
├── produk.php
├── form_input.php
├── test_koneksi.php
├── README.md
├── assets/
│   ├── css/style.css
│   └── images/
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/kelola.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── barang/
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── dashboard/index.php
│   └── profil/index.php
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php
```

## Daftar Route (Whitelist Router)
| Route | File Target | Akses | Keterangan |
|---|---|---|---|
| `barang/index` | `module/barang/index.php` | Publik | Daftar data barang (Read) |
| `barang/tambah` | `module/barang/tambah.php` | Login | Tambah data barang dengan `Form` (Create) |
| `barang/ubah` | `module/barang/ubah.php` | Login | Ubah data barang dengan `Form` (Update) |
| `barang/hapus` | `module/barang/hapus.php` | Login (POST) | Hapus data barang (Delete) |
| `auth/register` | `module/auth/register.php` | Publik | Registrasi pengguna baru (`role = user`) |
| `auth/login` | `module/auth/login.php` | Publik | Login & inisialisasi session |
| `auth/logout` | `module/auth/logout.php` | Publik/Login | Hapus session & cookie |
| `dashboard/index` | `module/dashboard/index.php` | Login | Dashboard terproteksi & statistik |
| `profil/index` | `module/profil/index.php` | Login | Profil pengguna dari session |
| `admin/kelola` | `module/admin/kelola.php` | Role `admin` | Panel administrasi (403 untuk non-admin) |

## Akun Uji
- Buat akun melalui halaman `auth/register` (otomatis mendapat role `user`, password disimpan sebagai hash `PASSWORD_DEFAULT`).
- Untuk menguji role `admin`, ubah kolom `role` menjadi `'admin'` melalui SQL / phpMyAdmin:
  ```sql
  UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
  ```
- Catatan: Password asli tidak disimpan di database maupun dicantumkan pada dokumentasi.

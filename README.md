# Warung Lokal - Katalog & Pemesanan UMKM

Aplikasi web katalog produk UMKM dengan pemesanan online dan halaman admin.
Tugas proyek mata kuliah **Pemrograman Web Dasar**.

**Nama:** Muhammad Satriani Raid  
**NIM:** 2511102441255

**Teknologi:** HTML5, CSS3 native (tanpa framework), PHP native, MySQL (`mysqli`).

## Fitur

- Katalog publik: pencarian (`LIKE`) dan filter kategori
- Urutkan berdasarkan harga/terbaru dan pagination (8 produk per halaman)
- Dashboard admin menampilkan stok menipis (10 atau kurang)
- Detail produk dan form pemesanan (stok otomatis berkurang, memakai transaksi database)
- Register, login, logout (`$_SESSION`, `password_hash()` / `password_verify()`)
- Admin: CRUD kategori, CRUD produk (relasi `kategori` - `produk`), upload foto produk, kelola status pesanan
- Pelanggan yang login dapat melihat riwayat pesanannya
- Keamanan: prepared statements, `htmlspecialchars()` pada semua output, token CSRF, validasi upload (ekstensi, MIME, ukuran maks. 2 MB)
- Responsif dengan CSS Grid, Flexbox, dan Media Queries

## Cara instalasi di localhost (XAMPP / Laragon)

1. Salin folder `project-web` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan **Apache** dan **MySQL**.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), pilih tab **Import**, lalu impor file `database.sql`.
   Database `db_umkm_2511102441255` akan dibuat otomatis.
4. Jika user/password MySQL Anda berbeda, ubah `config/koneksi.php`.
5. Pastikan folder `assets/uploads/` dapat ditulis (di Linux/macOS: `chmod 775 assets/uploads`).
6. Buka `http://localhost/project-web/`.

## Akun demo

| Peran | Username | Password |
|-------|----------|----------|
| Admin | `admin`  | `admin123` |

Akun pelanggan bisa dibuat lewat halaman **Daftar**. Pemesanan juga bisa dilakukan tanpa login.
Ganti password admin sebelum aplikasi dipakai di luar keperluan tugas.

## Struktur folder

```text
project-web/
├── assets/ (css/style.css, uploads/)
├── config/koneksi.php
├── auth/ (login.php, register.php, logout.php)
├── admin/ (dashboard, kategori, produk, produk_tambah, produk_edit, produk_hapus, pesanan)
├── pages/ (detail.php, pesan.php, pesanan_saya.php)
├── includes/ (header, footer, fungsi, form_produk)
├── database.sql
└── index.php
```

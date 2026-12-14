
# Aplikasi Peminjaman Buku Perpustakaan

Aplikasi Peminjaman Buku Perpustakaan merupakan aplikasi berbasis web yang dibuat untuk membantu pengelolaan data buku, data anggota, serta proses peminjaman dan pengembalian buku secara digital.

Aplikasi ini dikembangkan menggunakan PHP Native dan MySQL sebagai bagian dari tugas praktikum pemrograman web.

## Fitur Aplikasi

- Login Admin
- Dashboard Perpustakaan
- Pengelolaan Data Buku (Tambah, Tampil, Edit, Hapus)
- Pengelolaan Data Anggota (Tambah, Tampil, Edit, Hapus)
- Transaksi Peminjaman Buku
- Transaksi Pengembalian Buku
- Pembaruan Stok Buku Otomatis
- Informasi Status Peminjaman

## Teknologi yang Digunakan

- HTML5
- CSS3
- PHP Native
- MySQL
- XAMPP
- Visual Studio Code

## Struktur Folder

```text
peminjaman-buku/
│
├── koneksi.php
├── auth.php
├── login.php
├── proses_login.php
├── dashboard.php
├── buku.php
├── anggota.php
├── peminjaman.php
├── pengembalian.php
├── logout.php
├── style.css
└── README.md
```

## Instalasi dan Penggunaan

1. Download atau clone repository ini.
2. Pindahkan folder aplikasi ke direktori `htdocs` pada XAMPP.
3. Jalankan Apache dan MySQL melalui XAMPP.
4. Buka phpMyAdmin.
5. Buat database dengan nama `db_perpustakaan`.
6. Buat tabel `buku`, `anggota`, dan `peminjaman` sesuai struktur database aplikasi.
7. Sesuaikan konfigurasi database pada file `koneksi.php`.
8. Buka aplikasi melalui browser:

```text
http://localhost/peminjaman-buku/login.php
```

## Akun Login Demo

| Keterangan | Informasi |
|---|---|
| Username | admin |
| Password | admin123 |

## Database

Database aplikasi menggunakan nama `db_perpustakaan` dengan tiga tabel utama:

- **buku:** Menyimpan informasi buku, penulis, penerbit, tahun terbit, dan stok.
- **anggota:** Menyimpan informasi anggota perpustakaan.
- **peminjaman:** Menyimpan transaksi peminjaman dan status pengembalian buku.

## Tujuan Pengembangan

Aplikasi ini dibuat sebagai sarana pembelajaran dalam menerapkan HTML, CSS, PHP Native, dan MySQL untuk membangun aplikasi berbasis web yang memiliki fungsi pengelolaan data dan transaksi.

## Pengembang

**Nama:** Grignton Arsi Samurai Nambut

**NIM:** 20901022600045

**Program Studi:** Informatika

**Fakultas:** Teknik

**Universitas:** Universitas 17 Agustus 1945 Surabaya

**Tahun:** 2026

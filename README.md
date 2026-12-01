# STUDIO INV — Sistem Inventaris Peralatan Studio Multimedia

Aplikasi web **Sistem Inventaris Peralatan Studio Multimedia dan Dokumentasi Kegiatan (STUDIO INV)** berbasis **PHP Native** dan **MySQL (MySQLi)** dengan struktur kode modular berbasis fungsi.

- **Penyusun**: Palevi Fajar Arfinda (`250411100202` — Kelas IF-3B)
- **Program Studi**: Teknik Informatika, Universitas Trunojoyo Madura (2026)

---

## Teknologi yang Digunakan

- **Backend**: PHP Native (modular berbasis function)
- **Database**: MySQL / MariaDB dengan ekstensi **MySQLi** & **Prepared Statement**
- **Keamanan**: `password_hash()` / `password_verify()`, proteksi sesi berbasis `$_SESSION['role']`, sanitasi output HTML (`aman()` / `htmlspecialchars`), dan validasi input sisi server (PHP)
- **Frontend**: HTML5, CSS3 ([assets/css/style.css](assets/css/style.css)), Bootstrap 5.3.3, Google Fonts (`Lora` & `Inter`)

---

## Fitur Utama

### 1. Autentikasi Satu Pintu
- Halaman login terpusat ([login.php](login.php)) untuk dua peran (`admin` dan `user`) serta logout ([logout.php](logout.php)).

### 2. Panel Admin (`admin/`)
- **Beranda (`admin/index.php`)**: ringkasan jumlah alat, stok tersedia, peminjaman aktif, peringatan stok menipis (`stok_tersedia <= stok_minimum`), serta antrean persetujuan peminjaman (**Setujui** / **Tolak** dengan pengecekan stok otomatis).
- **Manajemen Kategori (`admin/kategori.php`, `admin/form_kategori.php`)**: CRUD kategori dengan proteksi `ON DELETE RESTRICT` agar kategori yang masih dipakai data alat tidak terhapus.
- **Manajemen Data Alat (`admin/barang.php`, `admin/form_barang.php`)**: CRUD peralatan studio (`kode_alat` unik, stok tersedia, stok minimum, kondisi fisik), lengkap dengan pencarian kode/nama dan filter kategori.
- **Barang Masuk & Transaksi (`admin/form_masuk.php`, `admin/transaksi.php`)**: pencatatan restock barang masuk, persetujuan/penolakan pinjaman, penandaan pengembalian alat (menambah stok kembali), filter jenis & status transaksi, serta penghapusan transaksi dengan *rollback* stok otomatis.
- **Laporan Rekapitulasi (`admin/laporan.php`)**: rekap arus barang masuk dan keluar berdasarkan rentang tanggal serta opsi cetak laporan (`window.print()`).

### 3. Panel Peminjam (`user/`)
- **Beranda (`user/index.php`)**: ringkasan pengajuan dan daftar peminjaman aktif/menunggu persetujuan.
- **Katalog Alat & Pengajuan Pinjam (`user/katalog.php`, `user/pinjam.php`)**: melihat ketersediaan stok, mencari/memfilter alat, dan mengajukan peminjaman dengan validasi jumlah tidak melebihi stok.
- **Riwayat Saya (`user/riwayat.php`)**: memantau status seluruh pengajuan peminjaman (`Menunggu`, `Disetujui`, `Ditolak`, `Dikembalikan`).

---

## Struktur Direktori

```text
PROGRES/
├── admin/                  # Halaman panel administrator
│   ├── barang.php
│   ├── form_barang.php
│   ├── form_kategori.php
│   ├── form_masuk.php
│   ├── index.php
│   ├── kategori.php
│   ├── laporan.php
│   └── transaksi.php
├── assets/
│   └── css/
│       └── style.css       # Stylesheet utama aplikasi
├── database/
│   └── db_inventaris.sql   # Skema tabel & data awal MySQL
├── function/               # Modul fungsi PHP & query MySQLi
│   ├── auth_func.php
│   ├── barang_func.php
│   ├── kategori_func.php
│   └── transaksi_func.php
├── includes/               # Komponen layout bersama
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── user/                   # Halaman panel peminjam
│   ├── index.php
│   ├── katalog.php
│   ├── pinjam.php
│   └── riwayat.php
├── index.php               # Pengarah halaman awal sesuai sesi
├── koneksi.php             # Koneksi MySQLi ke database db_inventaris
├── login.php               # Halaman login satu pintu
└── logout.php              # Penghancuran sesi & redirect ke login
```

---

## Akun Uji Coba

| Role | Username | Password |
| :--- | :--- | :--- |
| `admin` (Koordinator Studio) | `admin` | `admin123` |
| `user` (Kru / Mahasiswa) | `user` | `user123` |

---

## Cara Menjalankan di Lokal (Laragon)

1. Simpan folder proyek di `C:\laragon\www\PROGRES`.
2. Jalankan **Apache** dan **MySQL** melalui Laragon.
3. Buat database bernama `db_inventaris` di phpMyAdmin / MySQL, lalu impor file `database/db_inventaris.sql`.
4. Pastikan konfigurasi di `koneksi.php` sesuai dengan server Anda:
   ```php
   $host     = "localhost";
   $username = "root";
   $password = "";
   $dbname   = "db_inventaris";
   ```
5. Buka browser dan akses `http://localhost/PROGRES/`.

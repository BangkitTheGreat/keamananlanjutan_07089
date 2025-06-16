Berikut adalah versi `README.md` yang lebih profesional dan bersih dari markup aneh serta tidak ada link mencurigakan. Saya tambahkan badge visual, penulisan rapi, dan struktur yang ideal untuk portofolio GitHub:

---

```markdown
<h1 align="center">🔐 Sistem Login & Registrasi Aman dengan PHP</h1>

<p align="center">
  <em>Sistem autentikasi berbasis PHP yang aman dengan fitur hashing password, rate limiting, dan proteksi terhadap SQL injection.</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-blue" alt="PHP Version" />
  <img src="https://img.shields.io/badge/Security-Password%20Hashing%2C%20Rate%20Limiting-brightgreen" alt="Security Features" />
  <img src="https://img.shields.io/badge/Database-MySQL-orange" alt="Database" />
  <img src="https://img.shields.io/badge/License-MIT-lightgrey" alt="License" />
</p>

---

## 🧭 Daftar Isi

- [📌 Tentang Proyek](#-tentang-proyek)
- [🛡️ Fitur Keamanan](#-fitur-keamanan)
- [🧪 Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [📁 Struktur Folder](#-struktur-folder)
- [🚀 Memulai Proyek](#-memulai-proyek)
- [📄 Cara Menggunakan](#-cara-menggunakan)
- [📜 Lisensi](#-lisensi)

---

## 📌 Tentang Proyek

Proyek ini merupakan implementasi dari tugas praktik **Keamanan Lanjutan dalam Pemrograman Web**. Sistem dibangun dari nol dengan pendekatan keamanan modern seperti enkripsi password, rate limiting, dan penggunaan prepared statements untuk melindungi pengguna dari serangan umum seperti SQL injection dan brute-force.

---

## 🛡️ Fitur Keamanan

- ✅ **Password Hashing (Bcrypt)**  
  Menggunakan `password_hash()` untuk menyimpan password dalam bentuk hash acak yang aman.

- ✅ **Verifikasi Password Aman**  
  Autentikasi menggunakan `password_verify()` agar validasi tetap aman tanpa mengungkapkan password asli.

- ✅ **Rate Limiting**  
  Membatasi jumlah percobaan login gagal dalam rentang waktu tertentu. Akun diblokir sementara jika batas tercapai.

- ✅ **Koneksi Database Aman (PDO)**  
  Menggunakan PDO + prepared statements untuk mencegah SQL Injection.

---

## 🧪 Teknologi yang Digunakan

| Teknologi      | Keterangan                |
|----------------|---------------------------|
| PHP            | Versi 7.4 atau lebih baru |
| MySQL/MariaDB  | Penyimpanan akun          |
| PDO            | Untuk koneksi database    |
| HTML5 & CSS3   | Tampilan dasar            |
| Session PHP    | Manajemen login state     |

---

## 📁 Struktur Folder

---

/
├── assets/
│   └── style.css
├── .gitignore
├── config.php
├── config.php.example
├── db.php
├── dashboard.php
├── index.php
├── login.php
├── logout.php
├── register.php
└── README.md

---

---

## 🚀 Memulai Proyek

### ✅ Prasyarat

- PHP 7.4+  
- XAMPP atau web server lokal lainnya  
- MySQL/MariaDB

### 🔧 Instalasi

1. **Clone Repositori**
   ```bash
   git clone https://github.com/NAMA_USERNAME/NAMA_REPOSITORY.git
   cd NAMA_REPOSITORY
----

2. **Setup Database**

   * Buat database baru, misalnya `db_keamanan`
   * Jalankan SQL berikut di phpMyAdmin:

     ```sql
     CREATE TABLE `users` (
       `id` INT AUTO_INCREMENT PRIMARY KEY,
       `username` VARCHAR(50) NOT NULL UNIQUE,
       `password` VARCHAR(255) NOT NULL
     );
     ```

3. **Konfigurasi Koneksi**

   * Salin `config.php.example` ➜ `config.php`
   * Edit `config.php` dan masukkan informasi koneksi database kamu

4. **Jalankan Aplikasi**

   * Letakkan folder di `htdocs` (XAMPP)
   * Akses via: `http://localhost/nama-folder/`

---

## 📄 Cara Menggunakan

1. Kunjungi aplikasi → muncul halaman Login
2. Klik **"Daftar sekarang"** untuk registrasi akun
3. Setelah registrasi sukses, login menggunakan akun tersebut
4. Jika berhasil login, akan diarahkan ke halaman **Dashboard**
5. Klik **"Logout"** untuk keluar

---

## 📜 Lisensi

Proyek ini dilisensikan di bawah **MIT License**. Bebas digunakan, diubah, dan dikembangkan untuk keperluan edukatif maupun pribadi.

---

🛠️ *Silakan fork atau beri bintang repo ini jika kamu merasa proyek ini bermanfaat!*

```

---

Ganti:
- `NAMA_USERNAME` dan `NAMA_REPOSITORY` dengan nama GitHub kamu
- Gambar shield badge bisa diubah atau dihapus sesuai keinginan

```

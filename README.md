# 🎓 Siseleb - Sistem CBT & PPDB

<div align="center">

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1.13-orange?style=for-the-badge&logo=codeigniter)
![PHP](https://img.shields.io/badge/PHP-5.6+-blue?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-00758F?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-3.4-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**Sistem Informasi Seleksi berbasis Web untuk Ujian Berbasis Komputer (CBT) dan Penerimaan Peserta Didik Baru (PPDB)**

[Demo](#demo) • [Fitur](#-fitur) • [Instalasi](#-instalasi) • [Penggunaan](#-penggunaan) • [Kontribusi](#-kontribusi)

</div>

---

## 📖 Tentang Proyek

**Siseleb** adalah sistem informasi terintegrasi yang menggabungkan dua modul utama:

1. **CBT (Computer-Based Testing)** - Sistem ujian berbasis komputer yang memungkinkan sekolah menyelenggarakan ujian secara digital dengan fitur keamanan dan monitoring real-time.

2. **PPDB (Penerimaan Peserta Didik Baru)** - Sistem pendaftaran siswa baru secara online yang memudahkan proses seleksi dan administrasi penerimaan siswa.

---

## ✨ Fitur

### 🖥️ Admin Panel (`/admin-cbt/`)
- ✅ Dashboard statistik lengkap
- ✅ Manajemen guru dan mata pelajaran
- ✅ Manajemen siswa dan kelas
- ✅ Bank soal (Pilihan Ganda & Essay)
- ✅ Upload soal massal via file Word
- ✅ Penjadwalan ujian
- ✅ Live score monitoring
- ✅ Analisis butir soal
- ✅ Pengaturan sekolah

### 📝 Student CBT (`/cbt/`)
- ✅ Login siswa dengan NIS
- ✅ Daftar ujian yang tersedia
- ✅ Interface ujian yang user-friendly
- ✅ Timer countdown otomatis
- ✅ Pengacakan soal dan opsi jawaban
- ✅ Auto-submit saat waktu habis
- ✅ Hasil ujian langsung

### 📋 PPDB Online (`/ppdb/`)
- ✅ Halaman informasi pendaftaran
- ✅ Registrasi calon siswa baru
- ✅ Upload dokumen persyaratan
- ✅ Tracking status pendaftaran
- ✅ Pengumuman penerimaan
- ✅ Cetak bukti pendaftaran

---

## 🛠️ Tech Stack

| Kategori | Teknologi |
|----------|-----------|
| **Framework** | CodeIgniter 3.1.13 |
| **Bahasa** | PHP 5.6+ |
| **Database** | MySQL 5.7+ |
| **Frontend** | Bootstrap 3.4, jQuery 3.x |
| **Template** | AdminLTE 2.4 |
| **Text Editor** | CKEditor 4 |
| **File Manager** | Responsive File Manager |

---

## 📋 Persyaratan Sistem

- PHP >= 5.6 (Direkomendasikan PHP 7.x)
- MySQL >= 5.7 atau MariaDB >= 10.x
- Web Server (Apache/Nginx) dengan mod_rewrite
- XAMPP/WAMP/LAMP/MAMP (untuk development)

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/SalmanAlfarizi-99/Sistem-CBT-PPDB.git
```

### 2. Konfigurasi Web Server

Pindahkan folder proyek ke direktori web server Anda:
- **XAMPP**: `C:/xampp/htdocs/`
- **WAMP**: `C:/wamp/www/`
- **Linux**: `/var/www/html/`

### 3. Buat Database

```sql
CREATE DATABASE siseleb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Import Database

Import file `siseleb_database.sql` ke database yang sudah dibuat:

**Via Command Line:**
```bash
mysql -u root -p siseleb < siseleb_database.sql
```

**Via phpMyAdmin:**
1. Buka phpMyAdmin (`http://localhost/phpmyadmin`)
2. Pilih database `siseleb`
3. Klik tab **Import**
4. Pilih file `siseleb_database.sql`
5. Klik **Go**

### 5. Konfigurasi Database

Salin file template dan sesuaikan kredensial:

```bash
cp settings.example.php settings.php
```

Edit `settings.php` dengan kredensial database Anda:

```php
<?php
$username = 'root';           // Username MySQL
$password = '';               // Password MySQL (kosong untuk XAMPP default)
$database = 'siseleb';        // Nama database

$baseurl1 = 'http://'.$_SERVER['HTTP_HOST'];
$baseurl2 = '/Sistem-CBT-PPDB';  // Sesuaikan dengan nama folder
```

### 6. Akses Aplikasi

Buka browser dan akses:

| Modul | URL | Kredensial Default |
|-------|-----|-------------------|
| **Admin** | `http://localhost/Sistem-CBT-PPDB/admin-cbt/` | Username: `admin`, Password: `admin` |
| **CBT** | `http://localhost/Sistem-CBT-PPDB/cbt/` | NIS: `2024001`, Password: `2024001` |
| **PPDB** | `http://localhost/Sistem-CBT-PPDB/ppdb/` | - |

---

## 📁 Struktur Direktori

```
Sistem-CBT-PPDB/
├── admin-cbt/              # Modul Admin Panel
│   ├── application/
│   │   ├── config/
│   │   ├── controllers/
│   │   ├── models/
│   │   └── views/
│   └── index.php
├── cbt/                    # Modul Student CBT
│   ├── application/
│   └── index.php
├── ppdb/                   # Modul PPDB
│   ├── application/
│   └── index.php
├── system/                 # CodeIgniter Core (shared)
├── assets/                 # Asset Statis
│   └── adminlte/
├── media/                  # Upload Files
├── filemanager/            # File Manager
├── settings.php            # Konfigurasi Database (JANGAN COMMIT!)
├── settings.example.php    # Template Konfigurasi
├── siseleb_database.sql    # Database Schema & Data
└── README.md
```

---

## 🔧 Konfigurasi Tambahan

### Base URL

Jika menggunakan nama folder berbeda, edit `$baseurl2` di `settings.php`:

```php
$baseurl2 = '/nama-folder-anda';
```

### Timezone

Edit timezone di masing-masing `application/config/config.php`:

```php
date_default_timezone_set('Asia/Jakarta');
```

---

## 👤 Role Pengguna

| Role | Akses | Deskripsi |
|------|-------|-----------|
| **Admin** | Admin Panel | Full akses ke semua fitur |
| **Guru** | Admin Panel (terbatas) | Kelola soal dan nilai |
| **Siswa** | CBT | Mengerjakan ujian |
| **Calon Siswa** | PPDB | Pendaftaran online |

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📝 Lisensi

Didistribusikan di bawah Lisensi MIT. Lihat `LICENSE` untuk informasi lebih lanjut.

---

## 👨‍💻 Developer

**SafariDev**

- Facebook: [@SafariDev](https://www.facebook.com/tarim.hadramaut.39?locale=id_ID)

---

## 🙏 Acknowledgements

- [CodeIgniter](https://codeigniter.com/)
- [AdminLTE](https://adminlte.io/)
- [Bootstrap](https://getbootstrap.com/)
- [jQuery](https://jquery.com/)
- [CKEditor](https://ckeditor.com/)

---

<div align="center">

**⭐ Jika proyek ini membantu, berikan bintang di repository ini! ⭐**

Made with ❤️ by SafariDev

</div>

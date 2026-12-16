# MSI Service Management

**Sistem Informasi Keamanan Basis Data**  
Studi Kasus: **PT Mastersystem Infotama Tbk**

<p align="center">
  <strong>Academic Project · Web-Based Information System</strong>
</p>

## Tentang Proyek

MSI Service Management merupakan prototipe aplikasi berbasis web yang dikembangkan untuk memenuhi kebutuhan akademik pada studi kasus PT Mastersystem Infotama Tbk.

Aplikasi ini mensimulasikan pengelolaan layanan keamanan dan infrastruktur teknologi informasi untuk klien perbankan. Sistem dirancang untuk membantu pengelolaan permintaan layanan, pembagian hak akses pengguna, pemantauan aktivitas, serta penyusunan laporan.

**Catatan:** Seluruh data klien, layanan, dan aktivitas dalam aplikasi merupakan data simulasi. Proyek ini bukan sistem resmi dan tidak terhubung dengan sistem internal PT Mastersystem Infotama Tbk.

## Latar Belakang

Pengelolaan permintaan layanan keamanan basis data membutuhkan proses yang terstruktur agar setiap permintaan dapat dipantau dan ditindaklanjuti.

Prototipe ini dibuat sebagai simulasi solusi terhadap beberapa permasalahan:
- Permintaan layanan yang belum terkelola secara terpusat.
- Pembatasan akses berdasarkan peran pengguna.
- Kebutuhan pencatatan aktivitas pengguna.
- Kebutuhan pemantauan dan pelaporan layanan.

## Fitur Aplikasi

| Fitur | Deskripsi |
|---|---|
| Dashboard | Menampilkan ringkasan informasi dan aktivitas sistem. |
| Klien Bank | Mengelola data klien perbankan. |
| Layanan Keamanan | Mengelola katalog layanan keamanan dan infrastruktur TI. |
| Permintaan Keamanan | Mengelola pengajuan dan status permintaan layanan. |
| Laporan | Menampilkan dan mengekspor laporan. |
| Audit Log | Mencatat aktivitas pengguna dalam sistem. |
| Akun Saya | Mengelola informasi akun pengguna. |

### Katalog Layanan Simulasi

1. **Data Center & Cloud Infrastructure**
2. **Adaptive Security Architecture**

### Hak Akses Pengguna

- **Admin:** Mengelola data klien, layanan, permintaan, akun klien, laporan, dan audit log.
- **Staff IT:** Melihat data layanan dan permintaan, memperbarui proses pengerjaan, serta mengakses laporan.
- **Klien Bank:** Mengajukan permintaan layanan dan melihat permintaan miliknya sendiri.

## Alur Sistem

1. Klien bank masuk ke aplikasi.
2. Klien mengajukan permintaan layanan.
3. Admin memeriksa permintaan dan menyetujui atau menolaknya.
4. Staff IT mengerjakan permintaan yang telah diproses.
5. Staff IT memperbarui status menjadi selesai.
6. Admin memantau aktivitas melalui audit log dan laporan.

## Teknologi yang Digunakan

- **PHP** — Bahasa pemrograman sisi server.
- **MySQL** — Sistem manajemen basis data.
- **PDO** — Penghubung aplikasi dengan basis data.
- **Bootstrap 5.3.3** — Framework antarmuka pengguna.
- **JavaScript** — Interaksi pada halaman aplikasi.
- **HTML5 & CSS3** — Struktur dan tampilan aplikasi.
- **XAMPP** — Lingkungan pengembangan lokal.

## Struktur Repository

```text
SIKBD-Project/
├── assets/
│   ├── app.js
│   ├── neon.css
│   └── style.css
├── config/
│   ├── crypto.php
│   ├── database.php
│   └── demo.php
├── database/
│   ├── msi_service_management.sql
│   └── upgrade_two_services.sql
├── includes/
│   ├── footer.php
│   ├── header.php
│   ├── report.php
│   └── security.php
├── pages/
│   ├── account.php
│   ├── audit.php
│   ├── banks.php
│   ├── dashboard.php
│   ├── reports.php
│   ├── requests.php
│   └── services.php
├── export.php
├── index.php
├── login.php
├── logout.php
└── KONSEP.md
```

## Instalasi dan Cara Menjalankan

### Persyaratan
- XAMPP
- PHP 8 atau lebih baru
- MySQL
- Browser web

### Langkah Instalasi

1. Clone atau unduh repository ini.
2. Salin folder proyek ke direktori `C:\xampp\htdocs`.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dengan nama `db_sikbd_msi`.
6. Pilih database tersebut, kemudian impor file `database/msi_service_management.sql`.
7. Periksa konfigurasi koneksi pada `config/database.php` sesuai pengaturan MySQL lokal.
8. Buka aplikasi melalui alamat:

```text
http://localhost/msi-service-management/login.php
```

## Laporan dan Ekspor

Aplikasi menyediakan fitur ekspor laporan dalam format:
- PDF melalui fitur cetak browser (Save as PDF).
- Excel dengan format `.xls`.
- CSV dengan format `.csv`.

## Metode Pengembangan

Proyek ini menggunakan pendekatan **System Development Life Cycle (SDLC) – Waterfall**, dengan tahapan:

1. Analisis kebutuhan.
2. Perancangan sistem dan basis data.
3. Implementasi aplikasi.
4. Pengujian fitur dan hak akses.
5. Deployment pada lingkungan simulasi.
6. Pemeliharaan dan evaluasi.

## Tujuan Akademik

Proyek ini bertujuan menerapkan konsep:
- Sistem informasi berbasis web.
- Pengelolaan basis data.
- Hak akses berdasarkan peran pengguna.
- Keamanan aplikasi dan pengelolaan sesi.
- Audit log aktivitas.
- Pengelolaan permintaan layanan dan pelaporan.

## Pengembang

**M. Fais Maulana**  
Mahasiswa S1 Teknik Informatika  
Universitas Muhammadiyah Prof. Dr. HAMKA (UHAMKA)

---

<p align="center">
  <strong>MSI Service Management</strong><br>
  Academic Project · 2026
</p>

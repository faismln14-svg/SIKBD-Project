# 🛡️ MSI SERVICE MANAGEMENT

![MSI Service Management Banner](./msi-service-management-banner.png)

**Web-Based IT Service Management & Database Security Management**

Simulasi pengelolaan layanan keamanan dan infrastruktur teknologi informasi untuk studi kasus PT Mastersystem Infotama Tbk.

![Academic Prototype](https://img.shields.io/badge/Project-Academic%20Prototype-087A50?style=for-the-badge)
![Web Application](https://img.shields.io/badge/Platform-Web%20Application-087A50?style=for-the-badge)
![Development](https://img.shields.io/badge/Status-Development-16A34A?style=for-the-badge)

---

## 📌 Tentang Proyek

**MSI Service Management** merupakan aplikasi web prototype yang dikembangkan sebagai implementasi proyek akademik Sistem Informasi Keamanan Basis Data.

Aplikasi ini menggunakan studi kasus yang terinspirasi dari layanan teknologi informasi dan infrastruktur PT Mastersystem Infotama Tbk.

Sistem dirancang untuk menyimulasikan proses pengelolaan layanan keamanan TI, permintaan layanan dari klien, proses persetujuan, pemantauan pekerjaan, serta pencatatan aktivitas sistem.

> **Catatan:** Aplikasi ini merupakan prototype akademik untuk pembelajaran dan demonstrasi. Aplikasi bukan produk resmi PT Mastersystem Infotama Tbk dan tidak terhubung dengan sistem internal perusahaan.

---

## 🎯 Tujuan Pengembangan

- Menerapkan konsep Sistem Informasi Keamanan Basis Data.
- Membuat simulasi pengelolaan layanan TI berbasis web.
- Mengelola permintaan layanan dari klien.
- Menyediakan alur persetujuan dan pemrosesan permintaan.
- Menerapkan pembagian hak akses berdasarkan peran pengguna.
- Menyediakan pencatatan aktivitas melalui audit log.
- Menyajikan laporan dan informasi pengelolaan layanan.

---

## 🖥️ Application Preview

### 01. Login Page

Halaman autentikasi untuk mengakses aplikasi sesuai akun dan hak akses pengguna.

![MSI Login Page](./msi-login.webp.png)

### 02. Admin Dashboard

Dashboard administrator sebagai pusat kendali untuk memantau aktivitas layanan, permintaan, dan informasi klien.

![MSI Admin Dashboard](./msi-dashboard.webp.png)

---

## ⚙️ Fitur Utama

| No. | Modul | Deskripsi |
|---|---|---|
| 01 | Dashboard | Menampilkan ringkasan aktivitas dan status permintaan layanan. |
| 02 | Klien Bank | Mengelola informasi klien bank. |
| 03 | Layanan Keamanan | Mengelola informasi layanan keamanan TI. |
| 04 | Permintaan Layanan | Mengelola pengajuan permintaan layanan dari klien. |
| 05 | Laporan | Menampilkan laporan aktivitas dan penyelesaian layanan. |
| 06 | Audit Log | Mencatat aktivitas pengguna dalam sistem. |
| 07 | Akun Saya | Mengelola informasi akun pengguna. |

---

## 👥 Role & Hak Akses Pengguna

| Role | Tanggung Jawab |
|---|---|
| Admin | Mengelola data sistem, klien, layanan, pengguna, laporan, dan audit log. |
| Staff IT | Menangani dan memproses permintaan layanan dari klien. |
| Client / Bank | Mengajukan permintaan layanan dan memantau status permintaan. |

---

## 🔄 Alur Sistem

Berikut gambaran umum alur pengelolaan permintaan layanan dalam aplikasi.

```mermaid
flowchart TD
    A([Mulai]) --> B[Login Pengguna]
    B --> C{Identifikasi Role}

    C -->|Admin| D[Dashboard Admin]
    C -->|Staff IT| E[Dashboard Staff IT]
    C -->|Client Bank| F[Dashboard Client]

    F --> G[Mengajukan Permintaan Layanan]
    G --> H[Permintaan Masuk ke Sistem]
    H --> D

    D --> I[Verifikasi Permintaan]
    I --> J{Persetujuan}

    J -->|Disetujui| E
    J -->|Ditolak| K[Status Ditolak]

    E --> L[Proses Permintaan]
    L --> M[Pembaruan Status]
    M --> N[Penyelesaian Layanan]

    N --> O[Audit Log dan Laporan]
    K --> O
    O --> P([Selesai])
```

---

## 🔐 Konsep Keamanan Sistem

Konsep keamanan basis data dan pengelolaan akses diterapkan melalui beberapa pendekatan:

- **Authentication:** Proses autentikasi pengguna sebelum mengakses sistem.
- **Role-Based Access Control:** Pembatasan akses berdasarkan peran pengguna.
- **Data Management:** Pengelolaan data klien dan permintaan layanan.
- **Audit Log:** Pencatatan aktivitas pengguna untuk membantu proses pemantauan.
- **Reporting:** Penyajian informasi aktivitas dan status layanan.

Implementasi tersebut digunakan sebagai simulasi penerapan konsep keamanan sistem informasi dalam proyek akademik.

---

## 📊 Laporan dan Ekspor Data

Aplikasi menyediakan fitur pelaporan untuk membantu penyajian informasi layanan.

Format ekspor yang tersedia:

- CSV
- Excel
- PDF

Fitur ini digunakan untuk membantu dokumentasi dan penyajian data hasil pengelolaan layanan.

---

## 🧰 Teknologi yang Digunakan

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

| Teknologi | Penggunaan |
|---|---|
| PHP | Logika aplikasi dan pemrosesan data sisi server. |
| MySQL | Pengelolaan basis data. |
| HTML | Struktur halaman aplikasi. |
| CSS | Desain dan tata letak antarmuka. |
| JavaScript | Interaksi dan fungsi pada halaman web. |
| Bootstrap | Komponen dan tata letak antarmuka. |

---

## 🚀 Cara Menjalankan Aplikasi

### Persyaratan

- PHP
- MySQL
- XAMPP
- Web Browser
- Visual Studio Code (opsional)

### Langkah Instalasi

**1. Clone Repository**

```bash
git clone https://github.com/faismln14-svg/SIKBD-Project.git
```

**2. Pindahkan Folder Proyek**

Letakkan folder proyek ke direktori:

```text
C:\xampp\htdocs\
```

**3. Jalankan XAMPP**

Aktifkan layanan:

- Apache
- MySQL

**4. Import Database**

1. Buka phpMyAdmin.
2. Buat database sesuai konfigurasi aplikasi.
3. Import file database yang tersedia di repository.
4. Sesuaikan konfigurasi koneksi database pada folder `config`.

**5. Jalankan Aplikasi**

Buka browser dan akses:

```text
http://localhost/SIKBD-Project/
```

> Pastikan nama folder dan konfigurasi database sesuai dengan lingkungan lokal yang digunakan.

---

## 🗂️ Struktur Repository

```text
SIKBD-Project/
│
├── assets/
├── config/
├── database/
├── includes/
├── pages/
│
├── export.php
├── index.php
├── login.php
├── logout.php
│
├── msi-service-management-banner.png
├── msi-login.webp.png
├── msi-dashboard.webp.png
│
├── KONSEP.md
└── README.md
```

*Struktur di atas merupakan gambaran direktori utama. File dan folder lain yang sudah tersedia tetap dipertahankan.*

---

## 🧪 Pengujian Sistem

Pengujian dilakukan dalam lingkungan lokal menggunakan XAMPP dan data simulasi.

Aspek yang diuji meliputi:

- Login dan autentikasi pengguna.
- Hak akses berdasarkan role.
- Pengelolaan data klien.
- Pengajuan permintaan layanan.
- Proses persetujuan dan pemrosesan layanan.
- Pencatatan audit log.
- Pembuatan laporan.
- Ekspor data ke CSV, Excel, dan PDF.

Pengujian ini ditujukan untuk memeriksa fungsi prototype dalam skenario akademik.

---

## 🎓 Konteks Akademik

Proyek MSI Service Management dikembangkan sebagai implementasi pembelajaran di bidang Sistem Informasi dan Keamanan Basis Data.

Melalui proyek ini, konsep pengelolaan basis data, hak akses pengguna, alur layanan, audit aktivitas, serta pengembangan aplikasi berbasis web diterapkan dalam sebuah studi kasus.

**Institusi:** Universitas Muhammadiyah Prof. Dr. Hamka (UHAMKA)  
**Program Studi:** S1 Teknik Informatika  
**Tahun:** 2026

---

## 👨‍💻 Project Developer

**M. Fais Maulana**

Informatics Engineering Student — Universitas Muhammadiyah Prof. Dr. Hamka (UHAMKA)

- GitHub: [@faismln14-svg](https://github.com/faismln14-svg)
- LinkedIn: [Muhammad Fais Maulana](https://www.linkedin.com/in/muhammad-fais-maulana)
- Email: faismln14@gmail.com

---

## 📚 References

- [PT Mastersystem Infotama Tbk](https://www.mastersystem.co.id/ind/)
- [Universitas Muhammadiyah Prof. Dr. Hamka](https://uhamka.ac.id/)

---

**MSI SERVICE MANAGEMENT**

*Securing Data. Managing Services. Supporting Technology.*

Developed for Academic Project by

**FAIS.**

## Dokumentasi Pengujian Sistem

Pengujian dilakukan secara lokal menggunakan XAMPP, PHP, dan MySQL.

### Hasil Pengujian

| No. | Skenario Pengujian | Hasil |
|---|---|---|
| 1 | Menjalankan Apache dan MySQL melalui XAMPP | Berhasil |
| 2 | Mengakses phpMyAdmin | Berhasil |
| 3 | Menghubungkan aplikasi dengan database MySQL | Berhasil |
| 4 | Login sebagai Admin | Berhasil |
| 5 | Mengakses Dashboard dan menu aplikasi | Berhasil |
| 6 | Login sebagai Klien Bank | Berhasil |
| 7 | Membuat permintaan layanan keamanan | Berhasil |

### Alur Simulasi yang Diuji

1. Admin masuk ke sistem dan mengakses dashboard.
2. Klien Bank masuk menggunakan akun demo.
3. Klien Bank membuat permintaan layanan keamanan.
4. Permintaan tersimpan dalam sistem.

### Lingkungan Pengujian

- Sistem operasi: Windows
- Web server: Apache (XAMPP)
- Database: MySQL
- Bahasa pemrograman: PHP
- Browser: Google Chrome
- Mode pengujian: Localhost

## Dokumentasi Pengujian Sistem

Pengujian aplikasi dilakukan secara lokal menggunakan XAMPP, PHP, dan MySQL.

### Hasil Pengujian

| No. | Skenario Pengujian | Hasil |
|---|---|---|
| 1 | Menjalankan Apache dan MySQL | Berhasil |
| 2 | Mengakses phpMyAdmin | Berhasil |
| 3 | Koneksi aplikasi dengan database MySQL | Berhasil |
| 4 | Login Admin | Berhasil |
| 5 | Login Staff IT | Berhasil |
| 6 | Login Klien Bank | Berhasil |
| 7 | Mengakses Dashboard | Berhasil |
| 8 | Mengelola data Klien Bank | Berhasil diuji |
| 9 | Mengakses Layanan Keamanan | Berhasil |
| 10 | Membuat permintaan layanan keamanan | Berhasil |
| 11 | Persetujuan permintaan oleh Admin | Berhasil |
| 12 | Pemrosesan permintaan oleh Staff IT | Berhasil |
| 13 | Memeriksa Audit Log | Berhasil |
| 14 | Melihat Laporan | Berhasil |
| 15 | Ekspor laporan PDF | Berhasil |
| 16 | Ekspor laporan Excel | Berhasil |
| 17 | Ekspor laporan CSV | Berhasil |

### Alur Pengujian

1. Klien Bank login dan mengajukan permintaan layanan keamanan.
2. Admin memeriksa dan menyetujui permintaan.
3. Staff IT memproses permintaan hingga selesai.
4. Admin memeriksa aktivitas melalui Audit Log.
5. Admin melihat laporan dan mencoba fitur ekspor.

### Lingkungan Pengujian

- Sistem Operasi: Windows
- Web Server: Apache (XAMPP)
- Database: MySQL
- Bahasa Pemrograman: PHP
- Browser: Google Chrome
- Mode Pengujian: Localhost

### Kesimpulan Pengujian

Berdasarkan pengujian yang telah dilakukan, fitur-fitur utama MSI Service Management dapat dijalankan dengan baik pada lingkungan lokal. Proses pengajuan, persetujuan, pemrosesan layanan, pencatatan aktivitas, serta pembuatan laporan berhasil diuji menggunakan data simulasi.

**Catatan:** Pengujian ini merupakan pengujian fungsional pada lingkungan lokal, bukan audit keamanan independen atau pengujian sistem produksi.

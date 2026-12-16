# Konsep Studi Kasus

**Judul:** Sistem Informasi Keamanan Basis Data (SIKBD) pada PT Mastersystem Infotama Tbk
**Bidang usaha perusahaan:** integrator sistem dan infrastruktur TI.
**Catatan:** skenario akademik. Layanan, klien, dan data adalah simulasi, bukan kontrak atau sistem resmi.

## Skenario
Tim keamanan perusahaan mengelola pengamanan basis data milik klien bank.

## Masalah
permintaan layanan tercecer, semua orang bisa melihat data, dan tidak ada jejak aktivitas.

## Solusi
Alur permintaan, hak akses per peran, enkripsi, audit log, dan laporan.

## Alur
1. Klien mengajukan layanan (Menunggu).
2. Admin menyetujui (Diproses) atau menolak (Ditolak).
3. Staff IT mengerjakan lalu menandai Selesai.
4. Admin memantau audit log dan mengunduh laporan.

## Pengguna dan hak akses
| Fitur | Admin (Administrator Keamanan) | Staff IT (Database Administrator) | Klien Bank |
|---|---|---|---|
| Klien bank | CRUD | Lihat | Tidak bisa |
| Layanan keamanan | CRUD | Lihat | Lihat |
| Permintaan | Lihat semua, ubah status | Lihat semua, Diproses -> Selesai | Buat dan lihat milik sendiri |
| Laporan dan ekspor | Ya | Ya | Tidak |
| Akun login klien | Buat dan reset | Tidak bisa | Ubah milik sendiri |
| Menu Akun Saya | Ya | Ya | Ya |
| Halaman keamanan dan audit log | Ya | Tidak | Tidak |

## SDLC (Waterfall)
1. Analisis: masalah dan kebutuhan tiga pengguna di atas.
2. Desain: tabel users, banks, services, service_requests, audit_logs.
3. Implementasi: PHP (PDO), MySQL, Bootstrap.
4. Pengujian: login tiap peran, coba akses halaman terlarang, CRUD, ekspor.
5. Deployment: XAMPP lalu InfinityFree.
6. Pemeliharaan: tinjau audit log, backup, ganti password.

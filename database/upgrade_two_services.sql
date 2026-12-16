-- MIGRASI KATALOG LAYANAN MSI
-- PERHATIAN: menghapus permanen seluruh pengajuan yang memakai layanan selain dua layanan target.
-- Backup database terlebih dahulu sebelum menjalankan script ini.
USE db_sikbd_msi;
START TRANSACTION;

-- Hapus riwayat pengajuan untuk SEMUA layanan selain dua layanan target.
-- Ini mencakup layanan lama Enkripsi Data Sensitif, Audit Hak Akses,
-- Backup dan Recovery, Monitoring Aktivitas Basis Data, serta layanan lain di luar target.
DELETE r
FROM service_requests AS r
INNER JOIN services AS s ON s.id_service = r.id_service
WHERE s.nama_layanan NOT IN (
  'Data Center & Cloud Infrastructure',
  'Adaptive Security Architecture'
);

-- Hapus semua layanan selain dua layanan target setelah riwayatnya dihapus.
DELETE FROM services
WHERE nama_layanan NOT IN (
  'Data Center & Cloud Infrastructure',
  'Adaptive Security Architecture'
);

-- Tambahkan dua layanan yang dipertahankan jika belum ada.
INSERT INTO services (nama_layanan, kategori, deskripsi, status)
SELECT 'Data Center & Cloud Infrastructure', 'Infrastructure & Cloud',
       'Menyediakan solusi pengelolaan infrastruktur pusat data dan komputasi awan yang mencakup server, storage, virtualization, cloud computing, serta backup dan disaster recovery untuk mendukung ketersediaan, skalabilitas, dan keandalan sistem informasi perusahaan.', 'Aktif'
WHERE NOT EXISTS (SELECT 1 FROM services WHERE nama_layanan = 'Data Center & Cloud Infrastructure');

INSERT INTO services (nama_layanan, kategori, deskripsi, status)
SELECT 'Adaptive Security Architecture', 'Cybersecurity',
       'Menyediakan solusi arsitektur keamanan informasi yang adaptif untuk melindungi infrastruktur IT, jaringan, aplikasi, dan basis data perusahaan melalui penerapan access control, threat detection, security monitoring, vulnerability assessment, serta perlindungan terhadap ancaman siber.', 'Aktif'
WHERE NOT EXISTS (SELECT 1 FROM services WHERE nama_layanan = 'Adaptive Security Architecture');

-- Pastikan kedua layanan yang dipertahankan berstatus Aktif.
UPDATE services SET status='Aktif'
WHERE nama_layanan IN ('Data Center & Cloud Infrastructure', 'Adaptive Security Architecture');

COMMIT;

-- Verifikasi: hasil yang diharapkan tepat dua baris layanan.
SELECT id_service, nama_layanan, kategori, status
FROM services
ORDER BY nama_layanan;

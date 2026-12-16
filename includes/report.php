<?php
function report_sections(){
 $s=['ringkasan'=>'Ringkasan status','pengajuan'=>'Permintaan keamanan','klien'=>'Klien bank','layanan'=>'Layanan keamanan'];
 if(role()==='admin') $s['audit']='Audit log (200 terakhir)';
 return $s;
}
function report_data($pdo,$key){
 $q=fn($sql)=>$pdo->query($sql)->fetchAll(PDO::FETCH_NUM);
 switch($key){
  case 'ringkasan': return [['Status','Jumlah'],$q('SELECT status,COUNT(*) FROM service_requests GROUP BY status')];
  case 'pengajuan': return [['Kode','Bank','Layanan','Tanggal','Status'],$q('SELECT r.kode_request,b.nama_bank,s.nama_layanan,r.tanggal_pengajuan,r.status FROM service_requests r JOIN banks b ON b.id_bank=r.id_bank JOIN services s ON s.id_service=r.id_service ORDER BY r.id_request DESC')];
  case 'klien': return [['Kode','Nama Bank','Jenis'],$q('SELECT kode_bank,nama_bank,jenis_bank FROM banks ORDER BY kode_bank')];
  case 'layanan': return [['Layanan','Kategori','Status'],$q('SELECT nama_layanan,kategori,status FROM services')];
  default: need('admin'); return [['Waktu','User','Aksi','Detail','IP'],$q('SELECT waktu,username,aksi,detail,ip FROM audit_logs ORDER BY id DESC LIMIT 200')];
 }
}

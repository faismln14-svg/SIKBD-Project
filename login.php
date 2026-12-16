<?php
session_start(); require __DIR__ . '/config/database.php'; require __DIR__ . '/includes/security.php';
if(isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$error='';
require __DIR__.'/config/demo.php';
$demoOn = DEMO_ONLINE || in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true);
// akun dikenali dari peran/bank, jadi tetap sinkron walau username atau password diubah
$demo=[];
if($demoOn){
 foreach(['admin'=>['Admin',"u.role='admin'"],'staff'=>['Staff IT',"u.role='staff_it'"],'klien'=>['Klien BCA',"u.role='bank' AND b.kode_bank='BANK-002'"]] as $key=>[$label,$where]){
  $row=$pdo->query("SELECT u.* FROM users u LEFT JOIN banks b ON b.id_bank=u.id_bank WHERE $where ORDER BY u.id LIMIT 1")->fetch();
  if($row) $demo[$key]=[$label,$row];
 }
}
function masuk($pdo,$u,$aksi){
 $bankName=null; if(!empty($u['id_bank'])){$bs=$pdo->prepare('SELECT nama_bank FROM banks WHERE id_bank=?');$bs->execute([$u['id_bank']]);$bankName=$bs->fetchColumn();}
 session_regenerate_id(true); $_SESSION['user']=['username'=>$u['username'],'id'=>$u['id'],'name'=>$u['nama_lengkap'],'role'=>$u['role'],'bank_id'=>$u['id_bank']??null,'bank_name'=>$bankName];
 audit($pdo,$aksi); header('Location: index.php'); exit;
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['demo'])){
 csrf_check(); if(isset($demo[$_POST['demo']])) masuk($pdo,$demo[$_POST['demo']][1],'LOGIN_DEMO'); deny('Akses demo tidak tersedia.');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check(); $name=substr(trim($_POST['username']??''),0,50);
 $f=$pdo->prepare("SELECT COUNT(*) FROM audit_logs WHERE username=? AND aksi='LOGIN_GAGAL' AND waktu > NOW() - INTERVAL 5 MINUTE"); $f->execute([$name]);
 if($f->fetchColumn()>=5){ $error='Terlalu banyak percobaan gagal. Coba lagi 5 menit lagi.'; } else {
 $stmt=$pdo->prepare('SELECT * FROM users WHERE username=? LIMIT 1'); $stmt->execute([trim($_POST['username']??'')]); $u=$stmt->fetch();
 if($u && password_verify($_POST['password']??'', $u['password'])) masuk($pdo,$u,'LOGIN');
 audit($pdo,'LOGIN_GAGAL','',$name); $error='Username atau password tidak sesuai.'; }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | PT Mastersystem Infotama Tbk</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link href="assets/neon.css" rel="stylesheet"></head><body class="login-page"><canvas class="net"></canvas><div class="login-card"><div class="brand-mark">Mastersystem<span>.</span></div><p class="eyebrow">PT MASTERSYSTEM INFOTAMA Tbk</p><h1>Sistem Informasi Keamanan Basis Data</h1><p class="text-muted mb-4">Masuk untuk mengelola keamanan basis data klien perbankan.</p><?php if($error):?><div class="alert alert-danger py-2"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post"><?=csrf_field()?><label class="form-label">Username</label><input class="form-control mb-3" name="username" required autofocus><label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" required><button class="btn btn-primary w-100 py-2">Masuk ke Dashboard</button></form><?php if($demo):?><hr><div class="fw-semibold small mb-2">Akses cepat demo</div><form method="post" class="d-grid gap-2"><?=csrf_field()?><?php foreach($demo as $key=>[$label,$row]):?><button class="btn btn-outline-primary btn-sm" name="demo" value="<?=$key?>">Masuk sebagai <?=e($label)?> (<?=e($row['username'])?>)</button><?php endforeach;?></form><?php endif;?><div class="small text-muted mt-4">Prototype Akademik · Simulasi sistem perusahaan</div></div><script src="assets/app.js"></script></body></html>

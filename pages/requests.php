<?php
$role = $_SESSION['user']['role'] ?? 'bank';
$isCustomer = $role === 'bank';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_request'])) {
    if (!$isCustomer || empty($_SESSION['user']['bank_id'])) { http_response_code(403); exit('Akun ini tidak diizinkan membuat pengajuan.'); }
    $code = 'SR-' . date('ymd') . '-' . random_int(100,999);
    $serviceId = (int)($_POST['id_service'] ?? 0);
    $check = $pdo->prepare('SELECT COUNT(*) FROM services WHERE id_service=? AND status=\'Aktif\'');
    $check->execute([$serviceId]);
    if (!$check->fetchColumn()) { http_response_code(400); exit('Layanan tidak valid.'); }
    $s = $pdo->prepare('INSERT INTO service_requests(kode_request,id_bank,id_service,tanggal_pengajuan,deskripsi) VALUES(?,?,?,?,?)');
    $s->execute([$code, (int)$_SESSION['user']['bank_id'], $serviceId, date('Y-m-d'), encrypt_data(trim($_POST['deskripsi'] ?? ''))]);
    audit($pdo,'BUAT_PENGAJUAN',$code);
    header('Location: index.php?page=requests&saved=1'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    need('admin','staff_it');
    $cur=$pdo->prepare('SELECT status FROM service_requests WHERE id_request=?'); $cur->execute([(int)$_POST['id_request']]);
    if($role==='staff_it' && !($cur->fetchColumn()==='Diproses' && ($_POST['status']??'')==='Selesai')) deny('Staff IT hanya dapat menyelesaikan permintaan yang sudah disetujui Admin.');
    audit($pdo,'UBAH_STATUS','ID '.(int)$_POST['id_request'].' -> '.substr($_POST['status']??'',0,20));
    $valid = ['Menunggu','Diproses','Selesai','Ditolak'];
    $status = $_POST['status'] ?? '';
    if (!in_array($status,$valid,true)) { http_response_code(400); exit('Status tidak valid.'); }
    $s=$pdo->prepare('UPDATE service_requests SET status=? WHERE id_request=?');
    $s->execute([$status,(int)$_POST['id_request']]);
    header('Location: index.php?page=requests&updated=1'); exit;
}
$services=$pdo->query("SELECT * FROM services WHERE status='Aktif' ORDER BY nama_layanan")->fetchAll();
$sql='SELECT r.*,b.nama_bank,s.nama_layanan FROM service_requests r JOIN banks b ON r.id_bank=b.id_bank JOIN services s ON r.id_service=s.id_service';
if ($isCustomer) { $sql .= ' WHERE r.id_bank='.(int)$_SESSION['user']['bank_id']; }
$sql .= ' ORDER BY r.id_request DESC';
$rows=$pdo->query($sql)->fetchAll();
foreach($rows as &$row){ if(!empty($row['deskripsi']) && !str_starts_with($row['deskripsi'],'enc:v1:')) { $cipher=encrypt_data($row['deskripsi']); $u=$pdo->prepare('UPDATE service_requests SET deskripsi=? WHERE id_request=?'); $u->execute([$cipher,$row['id_request']]); $row['deskripsi']=$cipher; } } unset($row);
?>
<div class="page-heading"><div><p class="eyebrow"><?= $isCustomer?'LAYANAN PELANGGAN':'OPERASIONAL' ?></p><h1><?= $isCustomer?'Ajukan Layanan':'Pengajuan Layanan' ?></h1><p class="text-muted"><?= $isCustomer?'Kirim permintaan layanan kepada tim Mastersystem. Admin akan menerima dan memproses pengajuan Anda.':'Daftar pengajuan yang dikirim oleh akun pelanggan bank.' ?></p></div>
<?php if($isCustomer): ?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#requestModal"><i class="bi bi-plus-lg me-2"></i>Buat Pengajuan</button><?php endif; ?></div>
<?php if(isset($_GET['saved'])):?><div class="alert alert-success">Pengajuan berhasil dikirim kepada Admin.</div><?php endif;?>
<?php if(isset($_GET['updated'])):?><div class="alert alert-success">Status pengajuan berhasil diperbarui.</div><?php endif;?>
<div class="content-card"><div class="table-tools"><div><h5><?= $isCustomer?'Riwayat Pengajuan Saya':'Pengajuan dari Pelanggan' ?></h5><p><?=count($rows)?> pengajuan tercatat</p></div></div><div class="table-responsive"><table class="table data-table align-middle"><thead><tr><th>Kode</th><?php if(!$isCustomer):?><th>Bank</th><?php endif;?><th>Layanan</th><th>Tanggal</th><th>Deskripsi</th><th>Status</th><?php if($role!=='bank'):?><th>Proses</th><?php endif;?></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><span class="code-chip"><?=e($r['kode_request'])?></span></td><?php if(!$isCustomer):?><td><?=e($r['nama_bank'])?></td><?php endif;?><td><?=e($r['nama_layanan'])?></td><td><?=date('d/m/Y',strtotime($r['tanggal_pengajuan']))?></td><td><?=e(decrypt_data($r['deskripsi'])?:'—')?></td><td><span class="status-pill"><?=e($r['status'])?></span></td><?php if($role!=='bank'):?><td><form method="post" class="d-flex gap-1"><?=csrf_field()?><input type="hidden" name="id_request" value="<?=$r['id_request']?>"><select name="status" class="form-select form-select-sm"><option <?=($r['status']==='Menunggu'?'selected':'')?>>Menunggu</option><option <?=($r['status']==='Diproses'?'selected':'')?>>Diproses</option><option <?=($r['status']==='Selesai'?'selected':'')?>>Selesai</option><option <?=($r['status']==='Ditolak'?'selected':'')?>>Ditolak</option></select><button name="update_status" class="btn btn-sm btn-light"><i class="bi bi-check2"></i></button></form></td><?php endif;?></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan layanan.</td></tr><?php endif;?></tbody></table></div></div>
<?php if($isCustomer):?><div class="modal fade" id="requestModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post"><?=csrf_field()?><div class="modal-header"><h5 class="modal-title">Buat Pengajuan Layanan</h5><button class="btn-close" data-bs-dismiss="modal" type="button"></button></div><div class="modal-body"><label class="form-label">Bank</label><input class="form-control mb-3" value="<?=e($_SESSION['user']['bank_name']??'Bank terhubung') ?>" disabled><label class="form-label">Layanan</label><select class="form-select mb-3" name="id_service" required><?php foreach($services as $s):?><option value="<?=$s['id_service']?>"><?=e($s['nama_layanan'])?></option><?php endforeach;?></select><label class="form-label">Deskripsi kebutuhan</label><textarea class="form-control" name="deskripsi" rows="4" required></textarea><div class="form-text">Pengajuan akan diterima oleh Admin untuk ditinjau.</div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" name="add_request">Kirim Pengajuan</button></div></form></div></div></div><?php endif;?>

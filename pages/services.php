<?php
if($_SERVER['REQUEST_METHOD']==='POST'){ need('admin'); $id=(int)($_POST['id']??0);
 if(isset($_POST['hapus'])){ try{$pdo->prepare('DELETE FROM services WHERE id_service=?')->execute([$id]); audit($pdo,'HAPUS_LAYANAN',"ID $id"); go('services');}catch(PDOException $x){echo '<div class="alert alert-warning">Layanan sudah dipakai pengajuan. Ubah statusnya menjadi Tidak Aktif.</div>';} }
 else { $d=[trim($_POST['nama']),trim($_POST['kategori']),trim($_POST['deskripsi']),$_POST['status']==='Aktif'?'Aktif':'Tidak Aktif'];
  if($id){$d[]=$id;$pdo->prepare('UPDATE services SET nama_layanan=?,kategori=?,deskripsi=?,status=? WHERE id_service=?')->execute($d);}
  else $pdo->prepare('INSERT INTO services(nama_layanan,kategori,deskripsi,status) VALUES(?,?,?,?)')->execute($d);
  audit($pdo,'SIMPAN_LAYANAN',$d[0]); go('services'); } }
$rows=$pdo->query('SELECT * FROM services ORDER BY id_service')->fetchAll();
if(role()==='admin') $rows[]=['id_service'=>0,'nama_layanan'=>'','kategori'=>'','deskripsi'=>'','status'=>'Aktif'];
?><div class="page-heading"><div><p class="eyebrow">MASTER DATA</p><h1>Layanan Keamanan Basis Data</h1></div></div><div class="row g-3">
<?php foreach($rows as $r):?><div class="col-lg-6"><div class="content-card">
<?php if(role()==='admin'):?><h5><?=$r['id_service']?'Edit layanan':'Tambah layanan baru'?></h5><form method="post"><?=csrf_field()?><input type="hidden" name="id" value="<?=$r['id_service']?>">
<input class="form-control mb-2" name="nama" placeholder="Nama layanan" required value="<?=e($r['nama_layanan'])?>"><input class="form-control mb-2" name="kategori" placeholder="Kategori" required value="<?=e($r['kategori'])?>"><textarea class="form-control mb-2" name="deskripsi" placeholder="Deskripsi"><?=e($r['deskripsi'])?></textarea><select class="form-select mb-2" name="status"><option>Aktif</option><option <?=$r['status']!=='Aktif'?'selected':''?>>Tidak Aktif</option></select><button class="btn btn-primary btn-sm">Simpan</button> <?php if($r['id_service']):?><button class="btn btn-light btn-sm text-danger" name="hapus" data-confirm="Hapus layanan?">Hapus</button><?php endif;?></form>
<?php else:?><h5><?=e($r['nama_layanan'])?></h5><small class="text-muted"><?=e($r['kategori'])?> · <?=e($r['status'])?></small><p class="mb-0"><?=e($r['deskripsi'])?></p><?php endif;?></div></div><?php endforeach;?></div>

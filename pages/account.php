<?php need('admin','staff_it','bank'); $msg=''; $uid=(int)$_SESSION['user']['id'];
$q=$pdo->prepare('SELECT * FROM users WHERE id=?'); $q->execute([$uid]); $u=$q->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $usr=trim($_POST['username']??''); $pw=$_POST['password']??'';
 if(!password_verify($_POST['lama']??'',$u['password'])) $msg='Password saat ini salah.';
 elseif($pw!==($_POST['ulang']??'')) $msg='Konfirmasi password baru tidak sama.';
 else $msg=account_error($pdo,$usr,$pw,$uid);
 if(!$msg){ $pdo->prepare('UPDATE users SET username=?,password=? WHERE id=?')->execute([$usr,$pw===''?$u['password']:password_hash($pw,PASSWORD_DEFAULT),$uid]);
  $_SESSION['user']['username']=$usr; session_regenerate_id(true); audit($pdo,'UBAH_AKUN'); go('account'); }
}
?><div class="page-heading"><div><p class="eyebrow">AKUN</p><h1>Akun Saya</h1><p class="text-muted">Ubah username dan password Anda.</p></div></div>
<?php if($msg):?><div class="alert alert-warning"><?=e($msg)?></div><?php endif; if(isset($_GET['ok'])):?><div class="alert alert-success">Akun berhasil diperbarui.</div><?php endif;?>
<div class="content-card" style="max-width:480px"><form method="post"><?=csrf_field()?>
<label class="form-label">Username</label><input class="form-control mb-3" name="username" required value="<?=e($u['username'])?>">
<label class="form-label">Password saat ini</label><input class="form-control mb-3" type="password" name="lama" required>
<label class="form-label">Password baru</label><input class="form-control mb-3" type="password" name="password" minlength="8" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
<label class="form-label">Ulangi password baru</label><input class="form-control mb-3" type="password" name="ulang" autocomplete="new-password">
<button class="btn btn-primary">Simpan</button></form></div>

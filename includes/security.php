<?php
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function role(){ return $_SESSION['user']['role'] ?? ''; }
function csrf_token(){ return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.csrf_token().'">'; }
function csrf_check(){ if(!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) deny('Token formulir tidak valid. Muat ulang halaman.'); }
function audit($pdo,$aksi,$detail='',$username=null){
    $pdo->prepare('INSERT INTO audit_logs(username,aksi,detail,ip) VALUES(?,?,?,?)')
        ->execute([$username ?? ($_SESSION['user']['username'] ?? '-'),$aksi,$detail,$_SERVER['REMOTE_ADDR'] ?? '-']);
}
function account_error($pdo,$username,$password,$uid){
    if(!preg_match('/^[A-Za-z0-9_.]{3,50}$/',$username)) return 'Username 3-50 karakter: huruf, angka, titik, atau garis bawah.';
    if($password!=='' && strlen($password)<8) return 'Password minimal 8 karakter.';
    $q=$pdo->prepare('SELECT COUNT(*) FROM users WHERE username=? AND id<>?'); $q->execute([$username,$uid]);
    return $q->fetchColumn() ? 'Username sudah dipakai.' : '';
}
function deny($msg='Anda tidak memiliki hak akses untuk tindakan ini.'){
    global $pdo; if($pdo) audit($pdo,'AKSES_DITOLAK',$msg); http_response_code(403); exit(e($msg));
}
function need(...$roles){ if(!in_array(role(),$roles,true)) deny(); }
function go($page){ echo '<script>location.href="index.php?page='.$page.'&ok=1"</script>'; exit; }

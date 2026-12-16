<?php
$w=role()==='bank'?' WHERE r.id_bank='.(int)$_SESSION['user']['bank_id']:'';
$kv=fn($sql)=>$pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
$st=$kv("SELECT status,COUNT(*) FROM service_requests r$w GROUP BY status");
$total=array_sum($st); $done=$total?round(($st['Selesai']??0)/$total*100):0;
$warna=['Menunggu'=>'#ffb020','Diproses'=>'#00b8ff','Selesai'=>'#00d68f','Ditolak'=>'#ff3d81'];
$a=0; $seg=[]; foreach($warna as $n=>$c){ $b=$a+($total?($st[$n]??0)/$total*100:0); $seg[]="$c {$a}% {$b}%"; $a=$b; }
$hari=$kv("SELECT tanggal_pengajuan,COUNT(*) FROM service_requests r$w GROUP BY tanggal_pengajuan");
$tren=[]; for($i=6;$i>=0;$i--){ $t=strtotime("-$i day"); $tren[date('d/m',$t)]=(int)($hari[date('Y-m-d',$t)]??0); }
$layanan=$kv("SELECT s.nama_layanan,COUNT(r.id_request) c FROM services s LEFT JOIN service_requests r ON r.id_service=s.id_service".($w?' AND r.id_bank='.(int)$_SESSION['user']['bank_id']:'')." GROUP BY s.id_service,s.nama_layanan ORDER BY c DESC");
$bar=function($data){ $m=max([1,...array_values($data)]); foreach($data as $n=>$v) echo '<div class="bar-row wide"><span>'.e($n).'</span><div class="bar"><i style="width:'.($v/$m*100).'%"></i></div><b>'.(int)$v.'</b></div>'; if(!$data) echo '<p class="text-muted mb-0">Belum ada data.</p>'; };
$mx=max([1,...array_values($tren)]); $pts=[]; $i=0; foreach($tren as $v) $pts[]=(20+$i++*60).','.(110-$v/$mx*90);
$kartu=[['Permintaan',$total,'clipboard-check','requests'],['Sedang diproses',$st['Diproses']??0,'arrow-repeat','requests'],['Selesai',$st['Selesai']??0,'patch-check','requests'],['Layanan',$counts['services'],'shield-lock','services']];
if(role()!=='bank') $kartu[3]=['Klien bank',$counts['banks'],'bank','banks'];
?>
<div class="welcome-panel"><canvas class="net"></canvas><div><h2 class="ketik">Selamat datang, <?=e($_SESSION['user']['name'])?></h2><p>Pusat kendali keamanan basis data.</p></div><i class="bi bi-shield-lock-fill welcome-icon"></i></div>
<div class="row g-3"><?php foreach($kartu as [$n,$v,$ic,$to]):?><div class="col-6 col-xl-3"><a class="stat-card kpi" href="index.php?page=<?=$to?>"><i class="bi bi-<?=$ic?>"></i><div class="stat-number"><?=$v?></div><div class="stat-label"><?=$n?></div></a></div><?php endforeach;?>
<div class="col-lg-4"><div class="content-card h-100"><h5>Status permintaan</h5><div class="donat" style="background:conic-gradient(<?=$total?implode(',',$seg):'#e6e9f5 0 100%'?>)"><b><?=$total?><small>total</small></b></div><div class="legenda"><?php foreach($warna as $n=>$c):?><span><i style="background:<?=$c?>"></i><?=$n?> <?=$st[$n]??0?></span><?php endforeach;?></div></div></div>
<div class="col-lg-8"><div class="content-card h-100"><h5>Tren permintaan 7 hari</h5><svg class="tren" viewBox="0 0 400 135"><defs><linearGradient id="g" x2="0" y2="1"><stop stop-color="#7c4dff" stop-opacity=".4"/><stop offset="1" stop-color="#7c4dff" stop-opacity="0"/></linearGradient></defs><polygon points="20,110 <?=implode(' ',$pts)?> 380,110" fill="url(#g)"/><polyline pathLength="1" points="<?=implode(' ',$pts)?>"/><?php $i=0; foreach($tren as $d=>$v): [$x,$y]=explode(',',$pts[$i++]);?><circle cx="<?=$x?>" cy="<?=$y?>" r="4"><title><?="$d: $v permintaan"?></title></circle><text x="<?=$x?>" y="128"><?=$d?></text><?php endforeach;?></svg></div></div>
<div class="col-lg-6"><div class="content-card h-100"><h5>Permintaan per layanan</h5><?php $bar($layanan);?></div></div>
<div class="col-lg-6"><div class="content-card h-100"><h5>Tingkat penyelesaian <b class="float-end"><?=$done?>%</b></h5><div class="bar mb-3"><i style="width:<?=$done?>%"></i></div>
<?php if(role()!=='bank'):?><h5>Klien teraktif</h5><?php $bar($kv('SELECT b.nama_bank,COUNT(*) c FROM service_requests r JOIN banks b ON b.id_bank=r.id_bank GROUP BY b.id_bank,b.nama_bank ORDER BY c DESC LIMIT 4')); else:?><p class="text-muted mb-0">Persentase permintaan Anda yang sudah selesai.</p><?php endif;?></div></div>
<?php if(role()==='admin'):?><div class="col-12"><div class="content-card"><h5>Aktivitas terbaru <span class="live">TERKINI</span></h5><ul class="linimasa"><?php foreach($pdo->query('SELECT waktu,username,aksi FROM audit_logs ORDER BY id DESC LIMIT 6') as $l):?><li><b><?=e($l['username'])?></b> <?=e(ucwords(strtolower(str_replace('_',' ',$l['aksi']))))?><small><?=date('d/m H:i',strtotime($l['waktu']))?></small></li><?php endforeach;?></ul></div></div><?php endif;?></div>

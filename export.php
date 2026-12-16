<?php
session_start(); require __DIR__.'/config/database.php'; require __DIR__.'/config/crypto.php';
require __DIR__.'/includes/security.php'; require __DIR__.'/includes/report.php';
need('admin','staff_it');
$all=report_sections(); $pick=array_intersect_key($all,array_flip((array)($_GET['bagian']??[])));
if(!$pick) exit('Pilih minimal satu bagian laporan, lalu coba lagi.');
$format=in_array($_GET['format']??'',['csv','excel'],true)?$_GET['format']:'pdf';
audit($pdo,'EKSPOR_LAPORAN',$format.': '.implode(', ',array_keys($pick)));
date_default_timezone_set('Asia/Jakarta');
$title='Laporan Sistem Informasi Keamanan Basis Data'; $by=$_SESSION['user']['name'].', '.date('d/m/Y H:i').' WIB';
$safe=fn($v)=>preg_match('/^[=+\-@\t\r]/',(string)$v)?"'".$v:(string)$v;
$file='laporan-sikbd-'.date('Ymd-His');
if($format==='csv'){
 header('Content-Type: text/csv; charset=utf-8'); header("Content-Disposition: attachment; filename=$file.csv");
 $o=fopen('php://output','w'); fwrite($o,"\xEF\xBB\xBF"); $put=fn($r)=>fputcsv($o,array_map($safe,$r),';','"','');
 $put(['PT MASTERSYSTEM INFOTAMA TBK (SIMULASI AKADEMIK)']); $put([$title]); $put(['Dibuat oleh',$by]);
 foreach($pick as $k=>$label){ [$h,$rows]=report_data($pdo,$k); $put([]); $put([strtoupper($label)]); $put(['No',...$h]); foreach($rows as $i=>$r) $put([$i+1,...$r]); $put(['Total baris',count($rows)]); }
 exit;
}
$excel=$format==='excel';
if($excel){ header('Content-Type: application/vnd.ms-excel; charset=utf-8'); header("Content-Disposition: attachment; filename=$file.xls"); }
?><!doctype html><html lang="id"><head><meta charset="utf-8"><title><?=$file?></title><style>
@page{size:A4 landscape;margin:12mm}
body{font:12px Calibri,Arial,sans-serif;color:#17233b;margin:24px;-webkit-print-color-adjust:exact;print-color-adjust:exact}
table{border-collapse:collapse;width:100%;margin-bottom:18px}
th{background:#101f3c;color:#fff;text-align:left}th,td{border:1px solid #c8d0de;padding:6px 8px}
tbody tr:nth-child(even) td{background:#f2f5fa}
.kop{border-bottom:4px solid #a92a3c;padding-bottom:8px;margin-bottom:14px}.kop b{font-size:20px;color:#101f3c}
h3{color:#a92a3c;margin:14px 0 6px;font-size:14px}thead{display:table-header-group}tr{break-inside:avoid}
</style></head><body>
<div class="kop"><b>PT Mastersystem Infotama Tbk</b><br><?=$title?><br><small>Dibuat oleh <?=e($by)?>. Simulasi akademik, bukan dokumen resmi perusahaan.</small></div>
<?php foreach($pick as $k=>$label): [$h,$rows]=report_data($pdo,$k);?><h3><?=e($label)?> (<?=count($rows)?> data)</h3>
<table border="1"><thead><tr><th>No</th><?php foreach($h as $c):?><th><?=e($c)?></th><?php endforeach;?></tr></thead><tbody>
<?php foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><?php foreach($r as $v):?><td><?=e($excel?$safe($v):$v)?></td><?php endforeach;?></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="<?=count($h)+1?>">Belum ada data.</td></tr><?php endif;?></tbody></table><?php endforeach;?>
<?php if(!$excel):?><script>window.onload=()=>window.print()</script><?php endif;?></body></html>

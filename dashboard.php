<?php require '../config.php';auth('penyewa');$u=$_SESSION['u']['id_user'];
$J="FROM tagihan t JOIN pesanan p USING(id_pesanan) WHERE p.id_user=?";
$k=q("SELECT COUNT(*) n FROM pesanan WHERE id_user=? AND status='disetujui'",[$u])[0]['n'];
$bl=q("SELECT COALESCE(SUM(t.jumlah),0) n $J AND t.status<>'lunas' AND DATE_FORMAT(t.jatuh_tempo,'%Y-%m')=DATE_FORMAT(CURDATE(),'%Y-%m')",[$u])[0]['n'];
$jt=q("SELECT COUNT(*) n $J AND t.status='belum' AND t.jatuh_tempo<CURDATE()",[$u])[0]['n'];
$tot=q("SELECT COALESCE(SUM(t.jumlah),0) n $J AND t.status='lunas'",[$u])[0]['n'];
$all=q("SELECT COUNT(*) n $J",[$u])[0]['n'];$pd=q("SELECT COUNT(*) n $J AND t.status='lunas'",[$u])[0]['n'];
$rows=q("SELECT t.* $J AND t.status<>'lunas' ORDER BY t.jatuh_tempo LIMIT 5",[$u]);
top('Dashboard','penyewa');?>
<div class=grid><div class="card stat"><b><?=$k?></b><span>Kamar saya</span></div><div class="card stat"><b><?=rp($bl)?></b><span>Tagihan bulan ini</span></div><div class="card stat"><b><?=$jt?></b><span>Jatuh tempo</span></div><div class="card stat"><b><?=rp($tot)?></b><span>Total dibayar</span></div></div>
<p>Progres pembayaran: <?=$pd?> dari <?=$all?> bulan sudah dibayar</p><div class=bar><i style="width:<?=$all?round($pd/$all*100):0?>%"></i></div>
<h2>Tagihan terdekat</h2><table><tr><th>Periode<th>Jatuh tempo<th>Jumlah<th>Status<th>Aksi</tr>
<?php foreach($rows as $r)echo "<tr><td>".e($r['periode'])."<td>$r[jatuh_tempo]<td>".rp($r['jumlah'])."<td>".b($r['status'])."<td>".($r['status']=='belum'?"<a class='btn s' href='pembayaran.php?bayar=$r[id_tagihan]'>Bayar</a>":'-')?></table>
<?php bottom();

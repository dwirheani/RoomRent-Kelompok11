<?php require '../config.php';auth('penyewa');$s=$_GET['s']??'';$k=$_GET['q']??'';
$w="WHERE nama_kamar LIKE ?";$p=["%$k%"];if($s){$w.=" AND status=?";$p[]=$s;}
$rows=q("SELECT * FROM kamar $w",$p);top('Daftar Kamar','penyewa');?>
<form><input name=q placeholder="Cari kamar..." value="<?=e($k)?>" style="max-width:320px"></form>
<div class=tabs><?php foreach([''=>'Semua','tersedia'=>'Tersedia','terisi'=>'Terisi'] as $a=>$l)echo "<a ".($s==$a?'class=on':'')." href='?s=$a'>$l</a>"?></div>
<div class=grid><?php foreach($rows as $r){echo "<div class=card>".img($r['foto'])."<b>".e($r['nama_kamar'])."</b><br>".rp($r['harga'])." / bulan<br>".b($r['status'])."<br><br><a class='btn s' href='kamar_detail.php?id=$r[id_kamar]'>Lihat detail</a></div>";}?></div>
<?php bottom();

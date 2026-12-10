<?php require '../config.php';auth('penyewa');$r=q("SELECT * FROM kamar WHERE id_kamar=?",[$_GET['id']])[0];
$f=q("SELECT nama_fasilitas FROM kamar_fasilitas kf JOIN fasilitas USING(id_fasilitas) WHERE id_kamar=?",[$r['id_kamar']]);top('Detail Kamar','penyewa');?>
<div class=two><div><?=img($r['foto'],'ph')?></div><div class=card><h2><?=e($r['nama_kamar'])?></h2><p><?=rp($r['harga'])?> / bulan <?=b($r['status'])?></p>
<b>Fasilitas</b><ul><?php foreach($f as $x)echo "<li>✓ ".e($x['nama_fasilitas'])?></ul><p><?=nl2br(e($r['deskripsi']))?></p>
<?php if($r['status']=='tersedia')echo "<a class='btn p' href='pesan.php?id=$r[id_kamar]'>Pesan Sekarang</a>"?></div></div><?php bottom();

<?php require '../config.php';auth('penyewa');$r=q("SELECT * FROM kamar WHERE id_kamar=? AND status='tersedia'",[$_GET['id']]);if(!$r)die('Kamar tidak tersedia');$r=$r[0];
if($_POST){q("INSERT INTO pesanan(id_user,id_kamar,tgl_mulai,durasi,catatan) VALUES(?,?,?,?,?)",[$_SESSION['u']['id_user'],$r['id_kamar'],$_POST['tgl'],$_POST['durasi'],$_POST['catatan']]);header('Location: pesanan.php');exit;}
top('Pesan Kamar','penyewa');?>
<a href="kamar_detail.php?id=<?=$r['id_kamar']?>">← Kembali</a><div class=two><div class=card><?=img($r['foto'])?><b><?=e($r['nama_kamar'])?></b><br><?=rp($r['harga'])?> / bulan</div>
<form class=card method=post><label>Tanggal mulai sewa</label><input type=date name=tgl required><label>Durasi sewa</label><select name=durasi id=d onchange="t()"><?php foreach([1,3,6,12] as $n)echo "<option value=$n>$n bulan"?></select>
<label>Catatan (opsional)</label><input name=catatan><p>Total perkiraan: <b id=tt></b></p><a class=btn href="kamar.php">Batal</a> <button class=p>Konfirmasi Pesanan</button></form></div>
<script>function t(){tt.textContent='Rp '+(<?=$r['harga']?>*d.value).toLocaleString('id-ID')}t()</script><?php bottom();

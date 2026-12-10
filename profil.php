<?php require '../config.php';auth('penyewa');$id=$_SESSION['u']['id_user'];
if($_POST){$f=up('foto');q("UPDATE users SET nama=?,no_hp=?,alamat=?".($f?",foto='$f'":"")." WHERE id_user=?",[$_POST['nama'],$_POST['no_hp'],$_POST['alamat'],$id]);
if($_POST['pw'])q("UPDATE users SET password=? WHERE id_user=?",[password_hash($_POST['pw'],PASSWORD_DEFAULT),$id]);$_SESSION['u']=q("SELECT * FROM users WHERE id_user=?",[$id])[0];header('Location: profil.php');exit;}
$u=$_SESSION['u'];top('Profil Saya','penyewa');?>
<form class="card two" method=post enctype=multipart/form-data style="max-width:760px"><div><?=img($u['foto'])?><label>Ubah foto</label><input type=file name=foto accept="image/*"></div>
<div><label>Nama</label><input name=nama value="<?=e($u['nama'])?>"><label>No. HP</label><input name=no_hp value="<?=e($u['no_hp'])?>"><label>Alamat</label><input name=alamat value="<?=e($u['alamat'])?>"><label>Ubah password (kosongkan jika tidak)</label><input type=password name=pw><button class=p>Simpan Perubahan</button></div></form><?php bottom();

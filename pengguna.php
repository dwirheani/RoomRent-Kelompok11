<?php require '../config.php';auth('admin');$err='';
if(isset($_GET['hapus'])&&$_GET['hapus']!=$_SESSION['u']['id_user']){q("DELETE FROM users WHERE id_user=?",[$_GET['hapus']]);header('Location: pengguna.php');exit;}
if($_POST){$id=$_POST['id']??'';
if($id){q("UPDATE users SET username=?,nama=?,no_hp=?,role=? WHERE id_user=?",[$_POST['username'],$_POST['nama'],$_POST['no_hp'],$_POST['role'],$id]);if($_POST['pw'])q("UPDATE users SET password=? WHERE id_user=?",[password_hash($_POST['pw'],PASSWORD_DEFAULT),$id]);header('Location: pengguna.php');exit;}
elseif(q("SELECT 1 FROM users WHERE username=?",[$_POST['username']]))$err='Username sudah dipakai.';
elseif(!$_POST['pw'])$err='Password wajib diisi.';
else{q("INSERT INTO users(username,nama,no_hp,password,role) VALUES(?,?,?,?,?)",[$_POST['username'],$_POST['nama'],$_POST['no_hp'],password_hash($_POST['pw'],PASSWORD_DEFAULT),$_POST['role']]);header('Location: pengguna.php');exit;}}
$ed=isset($_GET['edit'])?(q("SELECT * FROM users WHERE id_user=?",[$_GET['edit']])[0]??null):null;
$rows=q("SELECT * FROM users");top('Kelola Pengguna','admin');?>
<table><tr><th>No<th>Username<th>Nama<th>No. HP<th>Role<th>Aksi</tr><?php foreach($rows as $i=>$r)echo "<tr><td>".($i+1)."<td>".e($r['username'])."<td>".e($r['nama'])."<td>".e($r['no_hp'])."<td>$r[role]<td><a class='btn s' href='?edit=$r[id_user]'>Ubah</a> <a class='btn s' onclick=\"return confirm('Hapus?')\" href='?hapus=$r[id_user]'>Hapus</a>"?></table>
<h2><?=$ed?'Ubah':'Tambah'?> Pengguna</h2><?php if($err)echo "<div class=err>$err</div>"?><form class=card method=post style="max-width:480px"><input type=hidden name=id value="<?=$ed['id_user']??''?>">
<label>Username</label><input name=username required value="<?=e($ed['username']??'')?>"><label>Nama</label><input name=nama value="<?=e($ed['nama']??'')?>"><label>No. HP</label><input name=no_hp value="<?=e($ed['no_hp']??'')?>">
<label>Role</label><select name=role><?php foreach(['penyewa','admin'] as $s)echo "<option ".(($ed['role']??'')==$s?'selected':'').">$s"?></select><label>Password <?=$ed?'(kosongkan jika tidak diubah)':''?></label><input type=password name=pw><a class=btn href="pengguna.php">Batal</a> <button class=p>Simpan</button></form><?php bottom();

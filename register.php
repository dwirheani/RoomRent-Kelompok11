<?php require 'config.php';$err='';
if($_POST){if($_POST['password']!=$_POST['k'])$err='Konfirmasi password tidak cocok.';elseif(q("SELECT 1 FROM users WHERE username=?",[$_POST['username']]))$err='Username sudah dipakai.';
else{q("INSERT INTO users(username,nama,no_hp,password) VALUES(?,?,?,?)",[$_POST['username'],$_POST['username'],$_POST['no_hp'],password_hash($_POST['password'],PASSWORD_DEFAULT)]);header('Location: login.php');exit;}}?>
<!doctype html><html><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Daftar</title><link rel=stylesheet href="style.css"></head><body><div class=center><form class=card method=post>
<div class=logo style="font-size:28px">RoomRent.</div><p>Daftar akun penyewa</p><?php if($err)echo "<div class=err>$err</div>"?>
<label>Username</label><input name=username required><label>No. HP</label><input name=no_hp required><label>Password</label><input type=password name=password required><label>Konfirmasi Password</label><input type=password name=k required>
<button class=p style="width:100%">Daftar</button><p><a href="login.php">← Sudah punya akun</a></p></form></div></body></html>

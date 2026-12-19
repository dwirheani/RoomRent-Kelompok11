<?php require 'config.php';$err='';
if($_POST){$r=q("SELECT * FROM users WHERE username=? AND role=?",[$_POST['username'],$_POST['role']]);
if($r&&password_verify($_POST['password'],$r[0]['password'])){$_SESSION['u']=$r[0];header('Location: '.BASE.$r[0]['role'].'/dashboard.php');exit;}$err='Username atau password salah.';}
$role=$_POST['role']??'penyewa';?>
<!doctype html><html><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Login</title><link rel=stylesheet href="style.css"></head><body><div class=split><div class=side><a class=logo href="index.php" style="text-decoration:none">RoomRent.</a><blockquote>Hunian yang nyaman dimulai dari pengelolaan yang rapi.<small>Cari kamar, pesan, dan pantau pembayaran dalam satu tempat.</small></blockquote></div><div class=formwrap><form class=card method=post>
<div class=logo style="font-size:28px">RoomRent.</div><p>Login ke akun Anda</p><?php if($err)echo "<div class=err>$err</div>"?>
<select name=role><option value=penyewa <?=$role=='penyewa'?'selected':''?>>Penyewa</option><option value=admin <?=$role=='admin'?'selected':''?>>Admin</option></select>
<input name=username placeholder=Username required><input type=password name=password placeholder=Password required>
<button class=p style="width:100%">Login</button><p>Belum punya akun? <a href="register.php">Daftar di sini</a></p></form></div></div></body></html>

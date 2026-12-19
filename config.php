<?php
session_start();
define('BASE','/roomrent/');
$db=new mysqli('localhost','root','','roomrent');
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);if($p)$s->bind_param(str_repeat('s',count($p)),...$p);$s->execute();$r=$s->get_result();return $r===false?$db->insert_id:$r->fetch_all(MYSQLI_ASSOC);}
function e($s){return htmlspecialchars($s??'');}
function rp($n){return 'Rp '.number_format($n,0,',','.');}
function b($s){return "<span class='b $s'>$s</span>";}
function auth($r){if(($_SESSION['u']['role']??'')!=$r){header('Location: '.BASE.'login.php');exit;}}
function up($f){if(empty($_FILES[$f]['name']))return null;$n=time().'_'.preg_replace('/[^\w.]/','',$_FILES[$f]['name']);move_uploaded_file($_FILES[$f]['tmp_name'],__DIR__.'/uploads/'.$n);return $n;}
function img($f,$c='ph'){return $f?"<img class='$c' src='".BASE."uploads/".e($f)."'>":"<div class='$c'>tanpa foto</div>";}
function top($t,$role){
$m=['dashboard'=>'Dashboard','kamar'=>'Kamar','pesanan'=>'Pesanan','pembayaran'=>'Pembayaran',$role=='admin'?'pengguna':'profil'=>$role=='admin'?'Pengguna':'Profil'];
$ic=['dashboard'=>'grid-1x2','kamar'=>'door-open','pesanan'=>'journal-text','pembayaran'=>'credit-card','profil'=>'person','pengguna'=>'people'];
$c=basename($_SERVER['SCRIPT_NAME'],'.php');if(in_array($c,['kamar_detail','pesan']))$c='kamar';
echo "<!doctype html><html><head><meta charset=utf-8><meta name=viewport content='width=device-width,initial-scale=1'><title>$t · RoomRent</title><link rel=stylesheet href='".BASE."style.css'></head><body class=app><aside><div class=logo>RoomRent.</div><nav>";
foreach($m as $k=>$v)echo "<a href='".BASE."$role/$k.php' ".($c==$k?'class=on':'')."><i class='bi bi-{$ic[$k]}'></i>$v</a>";
echo "</nav><a class=out href='".BASE."logout.php'><i class='bi bi-box-arrow-left'></i>Logout</a></aside><main><header><i class='bi bi-person-circle'></i>".e($_SESSION['u']['nama']?:$_SESSION['u']['username'])."</header><section><h1>$t</h1>";}
function bottom(){echo "</section></main></body></html>";}

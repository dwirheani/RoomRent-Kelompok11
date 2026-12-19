<?php
require 'config.php';
// Sudah login? arahkan ke dashboard sesuai role. Belum login? tampilkan landing page.
if(!empty($_SESSION['u']['role'])){header('Location: '.BASE.$_SESSION['u']['role'].'/dashboard.php');exit;}

// ====== Ubah data kontak di sini ======
$kontak=['alamat'=>'Jl. Belibis No. 12, Padang','wa'=>'6285156071195','wa_tampil'=>'+62 851-5607-1195','email'=>'alinlintang071@gmail.com','jam'=>'Setiap hari, 08.00 – 20.00'];

// ====== Slider: foto kamar dari database, sisanya foto default ======
$un=fn($id)=>"https://unsplash.com/photos/$id/download?force=true&w=1400";
$def=[['assets/bg-kos.jpg','DoTKoAC5hqg'],['assets/kamar-2.jpg','nb04de6m0rM'],['assets/kamar-3.jpg','DoTKoAC5hqg']];
$slides=[];
foreach(q("SELECT nama_kamar,harga,foto FROM kamar WHERE foto IS NOT NULL AND foto<>'' ORDER BY id_kamar DESC LIMIT 3") as $r)
  $slides[]=['bg'=>"url('uploads/".$r['foto']."')",'cap'=>$r['nama_kamar'].' · '.rp($r['harga']).' / bulan'];
foreach($def as $d){if(count($slides)>=3)break;$slides[]=['bg'=>"url('$d[0]'),url('".$un($d[1])."')",'cap'=>''];}
$tersedia=q("SELECT COUNT(*) n FROM kamar WHERE status='tersedia'")[0]['n'];
?><!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>RoomRent — Sistem Informasi Pengelolaan Kos</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--pri:#B45309;--pri-d:#9A3E07;--ink:#1C1917;--mut:#57534E;--line:#E7E5E4;--sand:#FEF3C7}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font:16px/1.65 'Manrope',system-ui,sans-serif;color:var(--ink);background:#FFFBF5}
h1,h2,h3,.brand{font-family:'Bricolage Grotesque','Manrope',sans-serif;letter-spacing:-.02em;margin:0}
a{text-decoration:none;color:inherit}section{scroll-margin-top:76px}
.wrap{max-width:1140px;margin:0 auto;padding:0 24px}
/* navbar */
nav.top{position:sticky;top:0;z-index:10;background:rgba(255,251,245,.9);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
nav.top .wrap{display:flex;align-items:center;justify-content:space-between;height:68px;gap:16px}
.brand{font-size:1.5rem;font-weight:800;color:var(--pri)}
.menu{display:flex;align-items:center;gap:26px;font-weight:500}.menu a:not(.btn){color:var(--mut);transition:all .2s ease}.menu a:not(.btn):hover{color:var(--pri)}
.btn{display:inline-flex;align-items:center;gap:8px;background:var(--pri);color:#fff;border:1px solid var(--pri);border-radius:8px;padding:10px 20px;font:600 15px 'Manrope',sans-serif;transition:all .2s ease}
.btn:hover{background:var(--pri-d);border-color:var(--pri-d);transform:translateY(-1px);box-shadow:0 8px 18px rgba(180,83,9,.25)}
.btn.lg{padding:14px 28px;font-size:16px;border-radius:10px}
/* hero */
.hero{background:radial-gradient(circle at 88% 8%,#FDE7C8 0,transparent 42%),radial-gradient(circle at 5% 95%,#FEF3C7 0,transparent 38%)}
.hero .wrap{display:grid;grid-template-columns:1fr 1.05fr;gap:56px;align-items:center;min-height:calc(100vh - 68px);padding-top:40px;padding-bottom:40px}
.hero h1{font-size:clamp(3rem,7vw,5.2rem);font-weight:800;line-height:1.02}.hero h1 span{color:var(--pri)}
.hero p.sub{font-size:1.2rem;color:var(--mut);max-width:480px;margin:18px 0 30px}
.pill{display:inline-flex;align-items:center;gap:8px;margin-top:24px;padding:6px 14px;border-radius:999px;background:#fff;border:1px solid var(--line);font-size:14px;color:var(--mut)}.pill i{color:#15803D}
/* slider */
.slider{position:relative;aspect-ratio:4/3;border-radius:20px;overflow:hidden;background:#D6D3D1;box-shadow:0 24px 50px rgba(28,25,23,.2)}
.slide{position:absolute;inset:0;background-size:cover;background-position:center;opacity:0;transition:opacity .8s ease}.slide.on{opacity:1}
.slide::after{content:"";position:absolute;inset:auto 0 0 0;height:45%;background:linear-gradient(transparent,rgba(28,25,23,.6))}
.cap{position:absolute;left:20px;bottom:46px;z-index:2;color:#fff;font-weight:600;text-shadow:0 1px 6px rgba(0,0,0,.4)}
.dots{position:absolute;left:0;right:0;bottom:16px;display:flex;justify-content:center;gap:9px;z-index:3}
.dot{width:10px;height:10px;padding:0;border-radius:50%;border:1.5px solid #fff;background:transparent;cursor:pointer;transition:all .2s ease}.dot.on{background:#fff;transform:scale(1.15)}
/* sections */
.sec{padding:90px 0}.sec h2{font-size:clamp(1.8rem,4vw,2.5rem);font-weight:800;margin-bottom:10px}.sec .lead{color:var(--mut);max-width:560px;margin:0 0 40px}
.grid3{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:22px}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:26px;box-shadow:0 10px 30px rgba(28,25,23,.06);transition:all .2s ease}
.card:hover{transform:translateY(-2px);box-shadow:0 16px 36px rgba(28,25,23,.1)}
.ico{display:grid;place-items:center;width:46px;height:46px;border-radius:12px;background:var(--sand);color:var(--pri);font-size:1.3rem;margin-bottom:16px}
.card h3{font-size:1.15rem;margin-bottom:6px}.card p{margin:0;color:var(--mut);font-size:.95rem}
.kontak{display:grid;grid-template-columns:1fr 1fr;gap:22px}.row{display:flex;gap:14px;margin-bottom:18px}.row:last-child{margin-bottom:0}.row i{color:var(--pri);font-size:1.2rem}.row small{display:block;color:var(--mut)}
footer{border-top:1px solid var(--line);padding:26px 0;color:var(--mut);font-size:14px;text-align:center}
@media(max-width:820px){.hero .wrap,.kontak{grid-template-columns:1fr}.hero .wrap{min-height:auto;gap:36px}.menu{gap:14px;font-size:14px}.sec{padding:64px 0}}
@media(max-width:520px){.menu a.hide-s{display:none}}
</style></head><body>

<nav class="top"><div class="wrap">
 <a class="brand" href="#beranda">RoomRent.</a>
 <div class="menu"><a href="#beranda">Beranda</a><a href="#tentang">Tentang</a><a href="#kontak">Kontak</a><a class="btn" href="login.php">Masuk</a></div>
</div></nav>

<header id="beranda" class="hero"><div class="wrap">
 <div>
  <h1>RoomRent<span>.</span></h1>
  <p class="sub">Sistem Informasi Pengelolaan Kos, Penyewaan Kamar, dan Monitoring Pembayaran.</p>
  <a class="btn lg" href="register.php">Mulai Sekarang <i class="bi bi-arrow-right"></i></a>
  <div><span class="pill"><i class="bi bi-door-open"></i><?=$tersedia?> kamar tersedia saat ini</span></div>
 </div>
 <div class="slider" id="sl">
  <?php foreach($slides as $i=>$s):?><div class="slide<?=$i?'':' on'?>" style="background-image:<?=e($s['bg'])?>"><?php if($s['cap'])echo '<span class="cap">'.e($s['cap']).'</span>'?></div>
  <?php endforeach?>
  <div class="dots"><?php foreach($slides as $i=>$s)echo "<button class='dot".($i?'':' on')."' aria-label='Slide ".($i+1)."'></button>"?></div>
 </div>
</div></header>

<section id="tentang" class="sec"><div class="wrap">
 <h2>Tentang RoomRent</h2><p class="lead">Satu sistem untuk pemilik dan penghuni kos — dari memilih kamar sampai memastikan pembayaran tercatat rapi.</p>
 <div class="grid3">
  <div class="card"><div class="ico"><i class="bi bi-door-open"></i></div><h3>Pesan Kamar Online</h3><p>Lihat kamar, fasilitas, dan harga, lalu pesan langsung tanpa perlu datang atau menelepon dulu.</p></div>
  <div class="card"><div class="ico"><i class="bi bi-receipt"></i></div><h3>Tagihan Otomatis</h3><p>Tagihan bulanan dibuat otomatis sesuai durasi sewa, lengkap dengan jatuh tempo dan jumlahnya.</p></div>
  <div class="card"><div class="ico"><i class="bi bi-patch-check"></i></div><h3>Pembayaran Terverifikasi</h3><p>Unggah bukti transfer, admin memverifikasi, dan status lunas langsung terlihat di dashboard.</p></div>
 </div>
</div></section>

<section id="kontak" class="sec" style="padding-top:20px"><div class="wrap">
 <h2>Kontak</h2><p class="lead">Ada pertanyaan soal kamar atau pembayaran? Hubungi pengelola kos.</p>
 <div class="kontak">
  <div class="card">
   <div class="row"><i class="bi bi-geo-alt"></i><div><b>Alamat</b><small><?=e($kontak['alamat'])?></small></div></div>
   <div class="row"><i class="bi bi-whatsapp"></i><div><b>WhatsApp</b><small><a href="https://wa.me/<?=e($kontak['wa'])?>" target="_blank" rel="noopener"><?=e($kontak['wa_tampil'])?></a></small></div></div>
   <div class="row"><i class="bi bi-envelope"></i><div><b>Email</b><small><a href="mailto:<?=e($kontak['email'])?>"><?=e($kontak['email'])?></a></small></div></div>
   <div class="row"><i class="bi bi-clock"></i><div><b>Jam Layanan</b><small><?=e($kontak['jam'])?></small></div></div>
  </div>
  <div class="card" style="display:flex;flex-direction:column;justify-content:center">
   <h3>Siap jadi penghuni?</h3><p style="margin:6px 0 20px">Buat akun penyewa gratis dan mulai pesan kamar hari ini.</p>
   <div style="display:flex;gap:12px;flex-wrap:wrap"><a class="btn" href="register.php">Daftar Sekarang</a><a class="btn" style="background:#fff;color:var(--ink);border-color:var(--line)" href="login.php">Masuk</a></div>
  </div>
 </div>
</div></section>

<footer>© <?=date('Y')?> RoomRent — Kelompok 11</footer>

<script>
(()=>{const sl=[...document.querySelectorAll('.slide')],d=[...document.querySelectorAll('.dot')],box=document.getElementById('sl');let i=0,t;
const go=n=>{i=(n+sl.length)%sl.length;sl.forEach((e,k)=>e.classList.toggle('on',k==i));d.forEach((e,k)=>e.classList.toggle('on',k==i))};
const play=()=>{clearInterval(t);t=setInterval(()=>go(i+1),4500)};
d.forEach((e,k)=>e.addEventListener('click',()=>{go(k);play()}));
box.addEventListener('mouseenter',()=>clearInterval(t));box.addEventListener('mouseleave',play);play();})();
</script></body></html>

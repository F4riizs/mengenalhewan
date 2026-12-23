<?php
/* =====================================================================
   TEMPLATE HALAMAN
   buka()  = bagian atas tiap halaman (<head>, menu navigasi)
   tutup() = bagian bawah (footer + memuat app.js)
   kartu() = kartu hewan di Beranda ("Hewan Populer")
   ===================================================================== */

function buka($judul, $aktif){
  $nav = ['home'=>'Beranda','kategori'=>'Kategori Hewan','kuis'=>'Kuis Evaluasi','tentang'=>'Tentang'];
  echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>
<title>".h($judul)." — Dunia Hewan</title>
<link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap' rel='stylesheet'>
<script>/* mode tenang: pilihan pengguna di situs (dh-calm) didahulukan; jika belum memilih, ikuti setelan sistem (reduce motion) */try{var c=localStorage.getItem('dh-calm');if(c==='1'||(c===null&&matchMedia('(prefers-reduced-motion: reduce)').matches))document.documentElement.classList.add('calm')}catch(e){}</script>
<style>@view-transition{navigation:auto}@media(prefers-reduced-motion:reduce){@view-transition{navigation:none}}</style>
<link rel='stylesheet' href='".aset_v('assets/css/style.css')."'></head><body>".defs_global()."
<header><a class='logo' href='".url('home')."'>🐾 <span>Dunia Hewan<small>Belajar sambil bermain</small></span></a><nav>";
  foreach ($nav as $k=>$v) echo "<a class='".($k===$aktif?'on':'')."' href='".url($k)."'>$v</a>";
  echo "</nav></header><main>";
}

function tutup(){
  global $p;
  echo "</main><footer>© 2026 Website Edukasi Mengenal Dunia Hewan • Teknologi Multimedia, UAD</footer>
<script>window.PAGE='".h($p)."';</script><script src='".aset_v('assets/js/app.js')."'></script></body></html>";
}

function kartu($id, $i){
  global $A; $a = $A[$id];
  return "<a class='card' data-id='".h($id)."' style='--i:$i' href='".url('detail',['id'=>$id])."'><div class='im' style='view-transition-name:vt-".h($id)."'>".foto($id)."</div>
  <div class='row'><b>".h($a[0])."</b>".lencana($a[1])."</div><p>".h($a[7])."</p><span class='btn sm'>Lihat Detail</span></a>";
}

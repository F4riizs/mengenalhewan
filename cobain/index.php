<?php
/* Dunia Hewan – PHP tanpa database. Jalankan: php -S localhost:8000 (di folder ini)
   Foto opsional : assets/img/<slug>.jpg|png|webp
   Suara opsional: assets/audio/<slug>.mp3 (jika ada, dipakai menggantikan suara sintesis) */
if (extension_loaded('zlib') && !ini_get('zlib.output_compression')) ob_start('ob_gzhandler');   // HTML berisi banyak SVG: kompres agar cepat dimuat
session_start();

/* Tampilan & perilaku: assets/style.css, assets/app.js. Karakter & latar: inc/*.php */
require __DIR__.'/inc/karakter.php';
require __DIR__.'/inc/latar.php';


$A = [
 'anjing'=>['Anjing','Darat',['Mamalia','Omnivora'],'🐶','Rumah, halaman, dan lingkungan sekitar manusia.','Daging, tulang, dan makanan khusus anjing','Menggonggong, menggoyangkan ekor, dan penciumannya sangat tajam','Sahabat setia manusia yang pandai menjaga rumah.'],
 'kucing'=>['Kucing','Darat',['Mamalia','Karnivora'],'🐱','Rumah dan lingkungan sekitar manusia.','Daging dan ikan','Kumis panjang, mengeong, dan tubuh yang lentur','Hewan peliharaan yang lincah dan suka bermain.'],
 'ayam'=>['Ayam','Darat',['Unggas','Omnivora'],'🐔','Kandang, halaman, dan peternakan.','Biji-bijian, cacing, dan serangga kecil','Memiliki jengger di kepala dan berkokok di pagi hari','Unggas yang bertelur dan sering mematuk makanan di tanah.'],
 'kuda'=>['Kuda','Darat',['Mamalia','Herbivora'],'🐴','Padang rumput dan peternakan.','Rumput dan jerami','Surai panjang di leher dan berlari sangat kencang','Hewan kuat yang bisa berlari cepat dan sering ditunggangi.'],
 'sapi'=>['Sapi','Darat',['Mamalia','Herbivora'],'🐮','Peternakan dan padang rumput.','Rumput dan jerami','Menghasilkan susu dan bersuara melenguh','Hewan ternak yang menghasilkan susu untuk kita minum.'],
 'elang'=>['Elang','Udara',['Unggas','Karnivora'],'🦅','Hutan, pegunungan, dan dekat perairan.','Tikus, ikan, dan burung kecil','Paruh tajam, mata tajam, dan sayap lebar','Pemburu di udara dengan penglihatan sangat tajam.'],
 'burung-hantu'=>['Burung Hantu','Udara',['Unggas','Karnivora'],'🦉','Hutan dan pepohonan, aktif di malam hari.','Tikus dan serangga','Mata besar dan kepala yang bisa berputar jauh','Pemburu malam dengan penglihatan dan pendengaran tajam.'],
 'merpati'=>['Merpati','Udara',['Unggas','Herbivora'],'🕊️','Kota, taman, dan kandang burung.','Biji-bijian dan jagung','Bulu putih atau abu-abu, lambang perdamaian, dan pandai pulang ke kandang','Burung jinak yang terkenal sebagai lambang perdamaian.'],
 'paus'=>['Paus','Air',['Mamalia','Karnivora'],'🐋','Samudra luas di seluruh dunia.','Krill, ikan kecil, dan cumi-cumi','Tubuh raksasa dan menyemprotkan air dari lubang di kepala','Hewan laut raksasa, ada yang terbesar yang pernah hidup di Bumi.'],
 'lumba-lumba'=>['Lumba-lumba','Air',['Mamalia','Karnivora'],'🐬','Laut dan perairan hangat.','Ikan dan cumi-cumi','Moncong runcing, bersiul, dan pandai melompat di atas air','Hewan cerdas yang berkomunikasi dengan suara siulan.'],
];
/* indeks: 0 nama, 1 habitat, 2 jenis, 3 emoji, 4 habitat-teks, 5 makanan, 6 ciri, 7 deskripsi */
$HAB = ['Darat'=>'🌿','Air'=>'🌊','Udara'=>'☁️'];

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p, $q=[]){ return '?'.http_build_query(['p'=>$p]+$q); }
function asset($dir, $id, $exts){
  foreach ($exts as $e) if (is_file(__DIR__."/assets/$dir/$id.$e")) return "assets/$dir/$id.$e";
  return '';
}
/* gambar hewan: foto (assets/img/<slug>.*) bila ada, jika tidak karakter SVG. $lod 0 = versi ringan untuk gambar mini */
function foto($id, $lod = 1){
  global $A; $f = asset('img', $id, ['jpg','jpeg','png','webp']);
  return $f ? "<img src='$f' alt='".h($A[$id][0])."' loading='lazy'>" : "<div class='ph hb-".strtolower($A[$id][1])."' role='img' aria-label='".h($A[$id][0])."'>".(svg($id, $lod) ?: "<span class='em'>{$A[$id][3]}</span>")."</div>";
}
function aset_v($f){ return $f.'?v='.@filemtime(__DIR__.'/'.$f); }   // versi berkas: cache browser aman saat diperbarui
function lencana($hb){ return "<span class='b b-".strtolower($hb)."'>".h($hb)."</span>"; }

/* ---------- LOGIKA KUIS (sesi + redirect setelah POST) ---------- */
$p = $_GET['p'] ?? 'home';
if ($p === 'kuis') {
  $aksi = $_GET['aksi'] ?? '';
  $valid = isset($_SESSION['q']);
  if ($valid) foreach ($_SESSION['q']['s'] as $x)
    if (!isset($A[$x['id']]) || array_diff($x['o'], array_keys($A))) { $valid = false; break; }

  if ($aksi === 'mulai' || !$valid) {
    $ids = array_keys($A); shuffle($ids); $soal = [];
    foreach (array_slice($ids, 0, 5) as $id) {
      $o = array_diff(array_keys($A), [$id]); shuffle($o);
      $o = array_slice($o, 0, 3); $o[] = $id; shuffle($o);
      $soal[] = ['id'=>$id, 'o'=>$o];
    }
    $_SESSION['q'] = ['s'=>$soal, 'i'=>0, 'skor'=>0, 'a'=>null];
    if ($aksi === 'mulai') { header('Location: '.url('kuis')); exit; }
  }
  $Q = &$_SESSION['q'];
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && $Q['a'] === null && isset($Q['s'][$Q['i']])) {
    $pil = (int)($_POST['pilih'] ?? -1); $s = $Q['s'][$Q['i']];
    if (isset($s['o'][$pil])) { $Q['a'] = $pil; if ($s['o'][$pil] === $s['id']) $Q['skor']++; }
    header('Location: '.url('kuis')); exit;
  }
  if ($aksi === 'lanjut' && $Q['a'] !== null) { $Q['i']++; $Q['a'] = null; header('Location: '.url('kuis')); exit; }
  unset($Q);
}

/* ---------- TEMPLATE ---------- */
function buka($judul, $aktif){
  $nav = ['home'=>'Beranda','kategori'=>'Kategori Hewan','kuis'=>'Kuis Evaluasi','tentang'=>'Tentang'];
  echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>
<title>".h($judul)." — Dunia Hewan</title>
<link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap' rel='stylesheet'>
<script>/* mode tenang: pilihan pengguna di situs (dh-calm) didahulukan; jika belum memilih, ikuti setelan sistem (reduce motion) */try{var c=localStorage.getItem('dh-calm');if(c==='1'||(c===null&&matchMedia('(prefers-reduced-motion: reduce)').matches))document.documentElement.classList.add('calm')}catch(e){}</script>
<style>@view-transition{navigation:auto}@media(prefers-reduced-motion:reduce){@view-transition{navigation:none}}</style>
<link rel='stylesheet' href='".aset_v('assets/style.css')."'></head><body>".defs_global()."
<header><a class='logo' href='".url('home')."'>🐾 <span>Dunia Hewan<small>Belajar sambil bermain</small></span></a><nav>";
  foreach ($nav as $k=>$v) echo "<a class='".($k===$aktif?'on':'')."' href='".url($k)."'>$v</a>";
  echo "</nav></header><main>";
}
function tutup(){
  global $p;
  echo "</main><footer>© 2026 Website Edukasi Mengenal Dunia Hewan • Teknologi Multimedia, UAD<div><a href='".url('tentang')."'>Credits</a></div></footer>
<script>window.PAGE='".h($p)."';</script><script src='".aset_v('assets/app.js')."'></script></body></html>";
}
function kartu($id, $i){
  global $A; $a = $A[$id];
  return "<a class='card' data-id='".h($id)."' style='--i:$i' href='".url('detail',['id'=>$id])."'><div class='im' style='view-transition-name:vt-".h($id)."'>".foto($id)."</div>
  <div class='row'><b>".h($a[0])."</b>".lencana($a[1])."</div><p>".h($a[7])."</p><span class='btn sm'>Lihat Detail</span></a>";
}

/* ---------- HALAMAN ---------- */
if ($p === 'kategori') {
  $hb = $_GET['habitat'] ?? ''; $tg = $_GET['tag'] ?? ''; $q = trim($_GET['q'] ?? '');
  $list = array_filter($A, fn($a)=>($hb===''||$a[1]===$hb) && ($tg===''||in_array($tg,$a[2])) && ($q===''||stripos($a[0],$q)!==false));
  buka('Kategori Hewan','kategori');
  echo "<h1>Kategori Hewan</h1><p class='mut'>Pilih habitat atau jenis hewan untuk mulai belajar.</p>
  <form class='search sm' method='get'><input type='hidden' name='p' value='kategori'><input name='q' value='".h($q)."' placeholder='Cari nama hewan…'><button class='btn sm'>Cari</button></form>
  <div class='panel'><div class='chips'><a class='chip ".($hb===''?'on':'')."' href='".url('kategori',['tag'=>$tg])."'>Semua Hewan</a>";
  foreach ($HAB as $k=>$e) echo "<a class='chip ".($hb===$k?'on':'')."' href='".url('kategori',['habitat'=>$k,'tag'=>$tg])."'>$e Hewan $k</a>";
  echo "</div><div class='chips'><small>Jenis:</small>";
  foreach (['Mamalia','Unggas','Karnivora','Herbivora','Omnivora'] as $t)
    echo "<a class='chip ".($tg===$t?'on':'')."' href='".url('kategori',['habitat'=>$hb,'tag'=>$tg===$t?'':$t])."'>$t</a>";
  echo "</div></div><p class='mut'>Menampilkan ".count($list)." hewan".($hb?" • Habitat $hb":'').($tg?" • $tg":'')."</p>";
  if (!$list) echo "<div class='panel'>Hewan tidak ditemukan 😢 Coba kata kunci lain atau <a href='".url('kategori')."'>lihat semua hewan</a>.</div>";
  echo "<div class='list'>"; $j = 0;
  foreach ($list as $id=>$a)
    echo "<div class='item' data-id='".h($id)."' style='--i:".($j++)."'><div class='th' style='view-transition-name:vt-".h($id)."'>".foto($id)."</div><div class='tx'><b>".h($a[0])."</b> ".lencana($a[1])."<p>".h($a[7])."</p></div><a class='btn sm' href='".url('detail',['id'=>$id])."'>Detail</a></div>";
  echo "</div>"; tutup();
}
elseif ($p === 'detail') {
  $id = $_GET['id'] ?? '';
  if (!isset($A[$id])) { header('Location: '.url('kategori')); exit; }
  $a = $A[$id]; $k = array_keys($A); $i = array_search($id, $k);
  $prev = $k[($i+count($k)-1)%count($k)]; $next = $k[($i+1)%count($k)];
  $file = asset('audio', $id, ['mp3','ogg','wav']);
  $noimg = asset('img', $id, ['jpg','jpeg','png','webp']) ? '' : ' noimg';
  buka($a[0],'kategori');
  echo "<a class='mut' href='".url('kategori')."'>‹ Kembali</a><h1 class='ctr'>Detail Hewan</h1><div class='tabs'>";
  foreach ($A as $tid=>$t) echo "<a class='chip ".($tid===$id?'on':'')."' href='".url('detail',['id'=>$tid])."'>".h($t[0])."</a>";
  echo "</div><div class='detail'><div>
  <div class='stage ".strtolower($a[1])." a-".h($id)."' id='stage'><div class='scene' aria-hidden='true'>".latar($id, $a[1])."</div>
    <div class='fig$noimg' id='fig' style='view-transition-name:vt-".h($id)."' tabindex='0' role='button' aria-label='Klik ".h($a[0])." untuk melihat aksinya'>
      <div class='roam'><div class='shadow'></div><div class='idle'><div class='hov'>".foto($id)."</div></div></div></div>
    <div class='scene front' aria-hidden='true'>".latar_depan($id, $a[1])."</div></div>
  <p class='hint'>👆 Pencet hewannya, lihat dia bergerak dan bersuara!</p>
  <button class='btn wide' id='snd' data-id='".h($id)."' data-file='".h($file)."'>🔊 Dengarkan Suara ".h($a[0])."</button></div>
  <div class='panel'><h2>".h($a[0])."</h2><div>".implode(' ', array_map(fn($t)=>"<span class='b'>".h($t)."</span>", $a[2]))."</div><p>".h($a[7])."</p>
  <div class='info'><b>📍 Habitat</b><br>".h($a[4])."</div><div class='info'><b>🍽️ Makanan</b><br>".h($a[5])."</div><div class='info'><b>👀 Ciri-ciri</b><br>".h($a[6])."</div>
  <div class='nav2'><a class='btn out' href='".url('detail',['id'=>$prev])."'>‹ Sebelumnya</a><a class='btn' href='".url('detail',['id'=>$next])."'>Selanjutnya ›</a></div>
  <a class='btn out wide' href='".url('kuis',['aksi'=>'mulai'])."'>🎯 Lihat Kuis Evaluasi</a></div></div>";
  tutup();
}
elseif ($p === 'kuis') {
  buka('Kuis Evaluasi','kuis'); $Q = $_SESSION['q']; $n = count($Q['s']);
  echo "<div class='quiz'>";
  if ($Q['i'] >= $n) {
    $sk = $Q['skor'];
    echo "<h1>Hasil Kuis</h1><div class='panel ctr'><div class='score'>$sk / $n</div><div style='font-size:2rem'>".($sk?str_repeat('⭐',$sk):'🌱')."</div>
    <p>".($sk>=4?'Luar biasa!':($sk>=2?'Bagus, terus belajar!':'Ayo coba lagi, kamu pasti bisa!'))."</p>
    <a class='btn' href='".url('kuis',['aksi'=>'mulai'])."'>🔁 Ulangi Kuis</a> <a class='btn out' href='".url('home')."'>Beranda</a> <a class='btn out' href='".url('kategori')."'>Jelajahi Hewan</a></div>";
  } else {
    $s = $Q['s'][$Q['i']]; $a = $A[$s['id']]; $jw = $Q['a'];
    echo "<h1>Kuis Tebak Hewan</h1><p class='mut'>Pilih jawaban yang paling tepat.</p><div class='panel'>
    <div class='row'><span class='b'>Pertanyaan ".($Q['i']+1)." dari $n</span><span class='b b-udara'>Skor $Q[skor]</span></div>
    <div class='qrow'><div class='th lg'>".foto($s['id'])."</div><h3>Hewan manakah yang memiliki ciri: ".h($a[6])."?</h3></div><form method='post' class='opts'>";
    foreach ($s['o'] as $i=>$oid) {
      $c = ''; if ($jw !== null) { if ($oid === $s['id']) $c = 'ok'; elseif ($i === $jw) $c = 'bad'; }
      echo "<button name='pilih' value='$i' class='opt $c' ".($jw!==null?'disabled':'').">".h($A[$oid][0])."</button>";
    }
    echo "</form>";
    if ($jw !== null) {
      $ok = $s['o'][$jw] === $s['id'];
      echo "<div class='fb ".($ok?'ok':'bad')."'>".($ok?'⭐ Benar! Hebat sekali!':'🤔 Kurang tepat. Jawaban benar: <b>'.h($a[0]).'</b>')."</div>
      <a class='btn' href='".url('kuis',['aksi'=>'lanjut'])."'>".($Q['i']+1<$n?'Lanjut ›':'Lihat Hasil')."</a>";
    }
    echo "</div>";
  }
  echo "<script>window.QUIZ_OK=".(isset($ok)&&$ok?'1':'0').";</script></div>"; tutup();
}
elseif ($p === 'tentang') {
  buka('Tentang','tentang');
  echo "<h1>Tentang</h1><div class='panel'><p>Website edukasi interaktif untuk anak usia 4–8 tahun dalam mengenal hewan: habitat, makanan, ciri fisik, dan suara. Dibuat untuk mata kuliah Teknologi Multimedia.</p>
  <h3>Credits</h3><p class='mut'>Isi tabel ini untuk setiap aset eksternal: nama berkas, pembuat, tautan sumber, lisensi, tanggal unduh, perubahan.</p></div>";
  tutup();
}
else {
  buka('Beranda','home');
  echo "<form class='search' method='get'><input type='hidden' name='p' value='kategori'><input name='q' placeholder='Cari hewan favoritmu… (mis. Anjing, Kuda, Lumba-lumba)'><button class='btn'>Cari</button></form>
  <section class='hero'><div><span class='b'>✨ Belajar sambil bermain</span><h1>Kenali Dunia Hewan Secara Interaktif!</h1>
  <p>Anak-anak dapat mengenal habitat, makanan, ciri-ciri, dan suara hewan lewat tampilan yang menyenangkan.</p>
  <a class='btn' href='".url('kategori')."'>Mulai Belajar</a> <a class='btn out' href='".url('kuis',['aksi'=>'mulai'])."'>Coba Kuis</a></div>
  <div class='duo'><div class='th lg'>".foto('anjing')."</div><div class='th lg'>".foto('kucing')."</div></div></section>
  <h2>Pilih Habitat</h2><div class='grid3'>";
  foreach ($HAB as $k=>$e) {
    $ids = array_keys(array_filter($A, fn($a)=>$a[1]===$k)); $c = count($ids);
    echo "<a class='hab hab-".strtolower($k)."' href='".url('kategori',['habitat'=>$k])."'><span>$e</span><b>$k</b><small>$c hewan</small>"
      ."<i class='bar' style='--v:".round($c / count($A) * 100)."%' title='$c dari ".count($A)." hewan' aria-hidden='true'></i>"
      ."<div class='mini' aria-hidden='true'>".implode('', array_map(fn($id)=>"<div class='th'>".foto($id, 0)."</div>", $ids))."</div></a>";
  }
  echo "</div><h2>Hewan Populer</h2><div class='grid4'>"; $i = 0;
  foreach ($A as $id=>$a) echo kartu($id, $i++);
  echo "</div>"; tutup();
}

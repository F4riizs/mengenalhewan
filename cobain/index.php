<?php
/* =====================================================================
   DUNIA HEWAN – website edukasi mengenal hewan (PHP tanpa database)
   Jalankan: php -S localhost:8000   (di folder ini), lalu buka http://localhost:8000
   Penjelasan struktur folder: lihat README.md

   File ini = "pengatur halaman". Pilih halaman lewat ?p=...
     home (Beranda) | kategori | detail&id=<slug> | kuis | tentang
   ===================================================================== */
if (extension_loaded('zlib') && !ini_get('zlib.output_compression')) ob_start('ob_gzhandler');   // HTML berisi banyak SVG: kompres agar cepat dimuat
session_start();

const ROOT = __DIR__;                          // folder utama website

require ROOT.'/data/hewan.php';                // daftar 10 hewan ($A) & habitat ($HAB)
require ROOT.'/includes/fungsi.php';           // fungsi bantu: h(), url(), asset(), foto(), ...
require ROOT.'/includes/karakter/karakter.php';// gambar SVG tiap hewan
require ROOT.'/includes/latar.php';            // latar panggung (darat/air/udara)
require ROOT.'/includes/template.php';         // header, footer, kartu hewan

$p = $_GET['p'] ?? 'home';                     // halaman yang diminta
require ROOT.'/includes/kuis-logika.php';      // proses jawaban kuis (sebelum HTML dikirim)

/* ---------- HALAMAN ---------- */
/* === HALAMAN KATEGORI: daftar hewan + filter habitat/jenis + pencarian === */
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
/* === HALAMAN DETAIL: panggung animasi + suara + info satu hewan === */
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
/* === HALAMAN KUIS: tampilan soal & hasil (logikanya di includes/kuis-logika.php) === */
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
/* === HALAMAN TENTANG === */
elseif ($p === 'tentang') {
  buka('Tentang','tentang');
  echo "<h1>Tentang</h1><div class='panel'><p>Website edukasi interaktif untuk anak usia 4–8 tahun dalam mengenal hewan: habitat, makanan, ciri fisik, dan suara. Dibuat untuk mata kuliah Teknologi Multimedia.</p></div>";
  tutup();
}
/* === HALAMAN BERANDA (default) === */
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

<?php
/* =====================================================================
   FUNGSI BANTU (dipakai di semua halaman)
   ROOT = folder utama website (didefinisikan di index.php)
   ===================================================================== */

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }   // amankan teks sebelum ditampilkan
function url($p, $q=[]){ return '?'.http_build_query(['p'=>$p]+$q); }          // buat link antarhalaman, mis. url('detail',['id'=>'kucing'])

/* cari file aset: assets/<dir>/<id>.<ext>. Kosong jika tidak ada */
function asset($dir, $id, $exts){
  foreach ($exts as $e) if (is_file(ROOT."/assets/$dir/$id.$e")) return "assets/$dir/$id.$e";
  return '';
}

/* gambar hewan: foto (assets/img/<slug>.*) bila ada, jika tidak karakter SVG. $lod 0 = versi ringan untuk gambar mini */
function foto($id, $lod = 1){
  global $A; $f = asset('img', $id, ['jpg','jpeg','png','webp']);
  return $f ? "<img src='$f' alt='".h($A[$id][0])."' loading='lazy'>" : "<div class='ph hb-".strtolower($A[$id][1])."' role='img' aria-label='".h($A[$id][0])."'>".(svg($id, $lod) ?: "<span class='em'>{$A[$id][3]}</span>")."</div>";
}

function aset_v($f){ return $f.'?v='.@filemtime(ROOT.'/'.$f); }   // versi berkas: cache browser aman saat diperbarui
function lencana($hb){ return "<span class='b b-".strtolower($hb)."'>".h($hb)."</span>"; }   // label habitat berwarna

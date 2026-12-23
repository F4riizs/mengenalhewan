<?php
/* =====================================================================
   KARAKTER HEWAN (SVG realistis, bagian tubuh terpisah untuk animasi)
   ---------------------------------------------------------------------
   - Semua hewan menghadap KIRI, viewBox 0 0 400 300, tanah di y≈284.
   - Bagian yang dianimasikan: <g data-p="nama" style="transform-origin:Xpx Ypx">.
     Mesin animasi (assets/js/app.js) menggerakkannya lewat style.transform.
   - $lod = 0 (gambar mini: tanpa helai bulu) | 1 (normal).
   - Id unik per gambar memakai penanda § (diganti saat render).
   ===================================================================== */

function r($v){ return round($v, 1); }

/* bagian tubuh yang bisa dianimasikan */
function part($name, $ox, $oy, $inner, $cls = ''){
  return "<g data-p='$name'".($cls ? " class='$cls'" : '')." style='transform-origin:{$ox}px {$oy}px'>$inner</g>";
}

/* bentuk bervolume: warna dasar + bayangan bawah + kilau atas (gradasi global #shd/#hil) */
function vol($d, $fill, $sh = .55, $hl = .5, $extra = ''){
  return "<path d='$d' fill='$fill' $extra/><path d='$d' fill='url(#shd)' opacity='$sh'/><path d='$d' fill='url(#hil)' opacity='$hl'/>";
}

/* helai bulu: banyak goresan pendek melengkung, dikelompokkan per warna (1 path per warna = ringan)
   $area: [cx,cy,rx,ry] elips sebaran; $ang: arah (derajat, 0 = ke belakang/kanan) atau fn($x,$y) */
function bulu($seed, $area, $n, $len, $ang, $cols, $w = 1.1, $curl = .25, $clip = ''){
  global $LOD; if (!$LOD) return '';
  mt_srand($seed); [$cx, $cy, $rx, $ry] = $area; $d = array_fill(0, count($cols), '');
  $rn = fn() => mt_rand() / mt_getrandmax();
  for ($i = 0; $i < $n; $i++) {
    $t = $rn() * 6.2832; $q = sqrt($rn());
    $x = $cx + cos($t) * $q * $rx; $y = $cy + sin($t) * $q * $ry;
    $a = deg2rad((is_callable($ang) ? $ang($x, $y) : $ang) + ($rn() * 30 - 15));
    $l = $len * (.55 + $rn() * .9);
    $x2 = $x + cos($a) * $l; $y2 = $y + sin($a) * $l;
    $mx = ($x + $x2) / 2 - sin($a) * $l * $curl; $my = ($y + $y2) / 2 + cos($a) * $l * $curl;
    $d[$i % count($cols)] .= 'M'.r($x).' '.r($y).'Q'.r($mx).' '.r($my).' '.r($x2).' '.r($y2);
  }
  $o = '';
  foreach ($cols as $k => $c) { [$col, $op] = is_array($c) ? $c : [$c, .5]; $o .= "<path d='{$d[$k]}' stroke='$col' stroke-opacity='$op'/>"; }
  return "<g fill='none' stroke-width='$w' stroke-linecap='round'".($clip ? " clip-path='url(#$clip)'" : '').">$o</g>";
}

/* rumbai bulu (feathering) di sepanjang garis (x0,y0)->(x1,y1), menjuntai ke arah $dir (derajat) */
function rumbai($x0, $y0, $x1, $y1, $n, $len, $dir, $fill, $seed = 1, $w = 1){
  global $LOD;
  mt_srand($seed); $rn = fn() => mt_rand() / mt_getrandmax();
  $a = deg2rad($dir); $ca = cos($a); $sa = sin($a); $px = -$sa; $py = $ca;   // arah juntai & tegak lurusnya
  $nx = $x1 - $x0; $ny = $y1 - $y0; $d = ''; $hs = '';
  $cnt = $LOD ? $n : max(2, (int)($n / 2));
  for ($i = 0; $i < $cnt; $i++) {
    $t0 = max(0, ($i - .4) / $cnt); $t1 = min(1, ($i + 1.4) / $cnt); $tm = ($t0 + $t1) / 2 + ($rn() - .5) * .3 / $cnt;
    $l = $len * (.55 + $rn() * .75); $cu = ($rn() - .3) * $l * .45;         // panjang & lengkung tiap jumput
    $ax = $x0 + $nx * $t0; $ay = $y0 + $ny * $t0; $bx = $x0 + $nx * $t1; $by = $y0 + $ny * $t1;
    $tx = $x0 + $nx * $tm + $ca * $l + $px * $cu; $ty = $y0 + $ny * $tm + $sa * $l + $py * $cu;
    $d .= 'M'.r($ax).' '.r($ay).'C'.r($ax + $ca * $l * .45).' '.r($ay + $sa * $l * .45).' '.r($tx - $ca * $l * .35 + $px * $cu * .3).' '.r($ty - $sa * $l * .35 + $py * $cu * .3).' '.r($tx).' '.r($ty)
        .'C'.r($tx - $ca * $l * .2).' '.r($ty - $sa * $l * .2).' '.r($bx + $ca * $l * .3).' '.r($by + $sa * $l * .3).' '.r($bx).' '.r($by).'Z';
    if ($LOD) $hs .= 'M'.r(($ax + $bx) / 2).' '.r(($ay + $by) / 2).'Q'.r(($ax + $bx) / 2 + $ca * $l * .5).' '.r(($ay + $by) / 2 + $sa * $l * .5).' '.r($tx - $ca * 2).' '.r($ty - $sa * 2);
  }
  return "<g".($w != 1 ? " opacity='$w'" : '')."><path d='$d' fill='$fill'/>"
    .($hs ? "<path d='$hs' fill='none' stroke='#000' stroke-opacity='.12' stroke-width='.9'/>" : '')."</g>";
}

/* mata realistis: kelopak, iris bergradasi, pupil, pantulan cahaya. $shape: path kelopak (almond) */
function mataR($cx, $cy, $shape, $iris, $ri, $pupil = 'round', $rim = '#1d120b'){
  $pp = $pupil === 'slit' ? "<ellipse cx='$cx' cy='$cy' rx='".r($ri * .28)."' ry='".r($ri * .95)."' fill='#080503'/>"
      : ($pupil === 'bar' ? "<ellipse cx='$cx' cy='$cy' rx='".r($ri * .95)."' ry='".r($ri * .38)."' fill='#080503'/>"
      : "<circle cx='$cx' cy='$cy' r='".r($ri * .5)."' fill='#080503'/>");
  return "<g class='eye' style='transform-origin:{$cx}px {$cy}px'>"
    ."<path d='$shape' fill='$rim'/>"
    ."<g class='pupil'><circle cx='$cx' cy='$cy' r='$ri' fill='url(#$iris)'/>$pp</g>"
    ."<ellipse cx='".r($cx - $ri * .35)."' cy='".r($cy - $ri * .4)."' rx='".r($ri * .32)."' ry='".r($ri * .24)."' fill='#fff' opacity='.9'/>"
    ."<circle cx='".r($cx + $ri * .45)."' cy='".r($cy + $ri * .35)."' r='".r($ri * .13)."' fill='#fff' opacity='.55'/>"
    ."<path d='$shape' fill='none' stroke='$rim' stroke-width='1.2'/></g>";
}

function grad($id, $stops, $x1 = 0, $y1 = 0, $x2 = 0, $y2 = 1, $user = false){
  $s = ''; foreach ($stops as [$o, $c]) { [$col, $op] = is_array($c) ? $c : [$c, 1]; $s .= "<stop offset='$o' stop-color='$col'".($op < 1 ? " stop-opacity='$op'" : '')."/>"; }
  return "<linearGradient id='{$id}§' x1='$x1' y1='$y1' x2='$x2' y2='$y2'".($user ? " gradientUnits='userSpaceOnUse'" : '').">$s</linearGradient>";
}
function rgrad($id, $stops, $cx = .5, $cy = .5, $rr = .5){
  $s = ''; foreach ($stops as [$o, $c]) { [$col, $op] = is_array($c) ? $c : [$c, 1]; $s .= "<stop offset='$o' stop-color='$col'".($op < 1 ? " stop-opacity='$op'" : '')."/>"; }
  return "<radialGradient id='{$id}§' cx='$cx' cy='$cy' r='$rr'>$s</radialGradient>";
}
function bayang($cx, $rx, $cy = 285){ return "<g data-p='gs' style='transform-origin:{$cx}px {$cy}px'><ellipse cx='$cx' cy='$cy' rx='$rx' ry='".r($rx * .075 + 3)."' fill='url(#gsh)'/></g>"; }

/* definisi global (sekali per halaman) */
function defs_global(){
  return "<svg class='gdefs' width='0' height='0' aria-hidden='true' focusable='false' style='position:absolute'><defs>"
    ."<linearGradient id='shd' x1='0' y1='0' x2='0' y2='1'><stop offset='.42' stop-color='#1f1005' stop-opacity='0'/><stop offset='1' stop-color='#1f1005' stop-opacity='.6'/></linearGradient>"
    ."<linearGradient id='shdx' x1='0' y1='0' x2='1' y2='0'><stop offset='.5' stop-color='#1f1005' stop-opacity='0'/><stop offset='1' stop-color='#1f1005' stop-opacity='.5'/></linearGradient>"
    ."<radialGradient id='hil' cx='.36' cy='.22' r='.62'><stop offset='0' stop-color='#fff' stop-opacity='.5'/><stop offset='1' stop-color='#fff' stop-opacity='0'/></radialGradient>"
    ."<radialGradient id='gsh'><stop offset='0' stop-color='#1a2a10' stop-opacity='.42'/><stop offset='.6' stop-color='#1a2a10' stop-opacity='.18'/><stop offset='1' stop-color='#1a2a10' stop-opacity='0'/></radialGradient>"
    ."<radialGradient id='irisB'><stop offset='0' stop-color='#1a0d05'/><stop offset='.55' stop-color='#5a3215'/><stop offset='.9' stop-color='#3a1f0b'/><stop offset='1' stop-color='#140a04'/></radialGradient>"
    ."<radialGradient id='irisG'><stop offset='0' stop-color='#3b4a0e'/><stop offset='.5' stop-color='#9fb43a'/><stop offset='.85' stop-color='#d9c94a'/><stop offset='1' stop-color='#6b5a12'/></radialGradient>"
    ."<radialGradient id='irisY'><stop offset='0' stop-color='#7a4a00'/><stop offset='.55' stop-color='#f2b705'/><stop offset='.9' stop-color='#ffd84a'/><stop offset='1' stop-color='#8a5a00'/></radialGradient>"
    ."<radialGradient id='irisO'><stop offset='0' stop-color='#6a1a00'/><stop offset='.55' stop-color='#e8641a'/><stop offset='.9' stop-color='#ffa24a'/><stop offset='1' stop-color='#7a2a00'/></radialGradient>"
    ."<radialGradient id='irisD'><stop offset='0' stop-color='#000'/><stop offset='.7' stop-color='#1d1410'/><stop offset='1' stop-color='#3a2a20'/></radialGradient>"
    ."<filter id='fur' x='-4%' y='-4%' width='108%' height='108%'><feTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' seed='4'/><feDisplacementMap in='SourceGraphic' scale='3.2' xChannelSelector='R' yChannelSelector='G'/></filter>"
    ."<filter id='soft' x='-20%' y='-50%' width='140%' height='200%'><feGaussianBlur stdDeviation='3'/></filter>"
    ."</defs></svg>";
}

/* ===================================================================== */
function svg($id, $lod = 1){
  global $LOD; $LOD = $lod;
  static $n = 0; $n++;
  $fn = 'hewan_'.str_replace('-', '_', $id);
  if (!function_exists($fn)) return '';
  $r = $fn(); [$defs, $body] = $r; $vb = $r[2] ?? '0 0 400 300';
  $out = "<svg class='ani ani-$id' viewBox='$vb' xmlns='http://www.w3.org/2000/svg' aria-hidden='true' focusable='false'><defs>$defs</defs>$body</svg>";
  return str_replace('§', "_$n", $out);
}

require __DIR__.'/hewan-darat.php';
require __DIR__.'/hewan-kucing.php';
require __DIR__.'/hewan-ternak.php';
require __DIR__.'/hewan-udara.php';
require __DIR__.'/hewan-air.php';

<?php
/* =====================================================================
   LATAR PANGGUNG per habitat (SVG berlapis + parallax pl1 jauh … pl3 dekat)
   Setiap lapisan: viewBox 0 0 800 420, preserveAspectRatio xMidYMax slice
   (memenuhi panggung di desktop maupun mobile tanpa gepeng/pecah).
   ===================================================================== */

function lyr($cls, $inner, $defs = ''){
  return "<svg class='lyr $cls' viewBox='0 0 800 420' preserveAspectRatio='xMidYMax slice' aria-hidden='true' focusable='false'>"
    .($defs ? "<defs>$defs</defs>" : '')."$inner</svg>";
}
function rnd01(){ return mt_rand() / mt_getrandmax(); }

/* awan lembut: kumpulan lingkaran bergradasi radial (tanpa filter → ringan saat bergerak) */
function awan($x, $y, $s, $op = 1, $cls = 'cl', $seed = 1, $tint = '#ffffff'){
  mt_srand($seed); $sh = ''; $hi = '';
  $n = 7 + mt_rand(0, 3);
  for ($i = 0; $i < $n; $i++) {
    $t = $i / ($n - 1); $cx = $x + ($t - .5) * 150 * $s + (rnd01() - .5) * 14 * $s;
    $rr = (16 + sin($t * M_PI) * 22 + rnd01() * 8) * $s; $cy = $y - sin($t * M_PI) * 16 * $s;
    $sh .= "<circle cx='".r($cx)."' cy='".r($cy + 5 * $s)."' r='".r($rr)."'/>";
    $hi .= "<circle cx='".r($cx - 3 * $s)."' cy='".r($cy - 1 * $s)."' r='".r($rr * .9)."'/>";
  }
  $base = "<rect x='".r($x - 80 * $s)."' y='".r($y + 2 * $s)."' width='".r(160 * $s)."' height='".r(16 * $s)."' rx='".r(8 * $s)."'/>";
  return "<g class='$cls' opacity='$op' filter='url(#cblur)'><g fill='url(#cldS)'>$sh$base</g><g fill='$tint'>$hi</g></g>";
}
function defs_awan($tint = '#ffffff', $shade = '#c9dcef'){
  return "<linearGradient id='cldS' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='$tint'/><stop offset='1' stop-color='$shade'/></linearGradient>"
    ."<filter id='cblur' x='-10%' y='-30%' width='120%' height='160%'><feGaussianBlur stdDeviation='1.6'/></filter>";
}

/* pohon berdaun lebat: batang + gumpalan daun bergradasi (terang di kiri atas) */
function pohon($x, $y, $s, $seed = 1, $c = ['#2f6b2a', '#4f9a3a', '#7cc251'], $sway = true){
  mt_srand($seed); $w = 9 * $s; $h = 70 * $s;
  $t = "<path d='M".r($x - $w)." $y C".r($x - $w * .6).' '.r($y - $h * .5).' '.r($x - $w * .4).' '.r($y - $h * .8).' '.r($x - $w * .2).' '.r($y - $h)
     .' L'.r($x + $w * .3).' '.r($y - $h).' C'.r($x + $w * .5).' '.r($y - $h * .7).' '.r($x + $w * .7).' '.r($y - $h * .4).' '.r($x + $w * 1.1)." {$y}Z' fill='#5b3d22'/>"
     ."<path d='M".r($x - $w * .1).' '.r($y - $h * .6).' L'.r($x - $w * 2.4).' '.r($y - $h * 1.05).' M'.r($x + $w * .1).' '.r($y - $h * .7).' L'.r($x + $w * 2.2).' '.r($y - $h * 1.1)."' stroke='#5b3d22' stroke-width='".r(3 * $s)."' stroke-linecap='round'/>"
     ."<path d='M".r($x + $w * .3)." $y C".r($x + $w * .4).' '.r($y - $h * .4).' '.r($x + $w * .2).' '.r($y - $h * .8).' '.r($x + $w * .1).' '.r($y - $h)."' stroke='#2e1d0e' stroke-opacity='.5' stroke-width='".r(2.4 * $s)."' fill='none'/>";
  $f = ['', '', ''];
  for ($i = 0; $i < 16; $i++) {
    $a = rnd01() * 6.283; $d = sqrt(rnd01());
    $cx = $x + cos($a) * $d * 44 * $s; $cy = $y - $h - 26 * $s + sin($a) * $d * 32 * $s;
    $rr = (14 + rnd01() * 12) * $s; $k = $cy < $y - $h - 30 * $s ? ($cx < $x ? 2 : 1) : ($cx < $x ? 1 : 0);
    $f[0] .= "<circle cx='".r($cx + 3 * $s)."' cy='".r($cy + 4 * $s)."' r='".r($rr)."'/>";
    $f[$k] .= "<circle cx='".r($cx)."' cy='".r($cy)."' r='".r($rr * .85)."'/>";
  }
  $leaf = '';
  for ($i = 0; $i < 26; $i++) { $cx = $x + (rnd01() - .5) * 90 * $s; $cy = $y - $h - 26 * $s + (rnd01() - .5) * 64 * $s; $leaf .= 'M'.r($cx).' '.r($cy).'q2 -3 4 0 q-2 3 -4 0'; }
  return "<g class='tree'>$t<g class='".($sway ? 'cn' : '')."' style='transform-origin:{$x}px ".r($y - $h)."px'>"
    ."<g fill='{$c[0]}'>{$f[0]}</g><g fill='{$c[1]}'>{$f[1]}</g><g fill='{$c[2]}'>{$f[2]}</g>"
    ."<path d='$leaf' fill='".$c[2]."' opacity='.8'/></g></g>";
}

/* pohon cemara (untuk pegunungan & malam) */
function cemara($x, $y, $s, $c = '#1f4a2e', $hi = '#2f6a40'){
  $o = "<path d='M".r($x - 2 * $s)." $y h".r(4 * $s)." v".r(-14 * $s)." h".r(-4 * $s)."Z' fill='#3a2a1a'/>";
  for ($i = 0; $i < 4; $i++) {
    $w = (26 - $i * 5) * $s; $yy = $y - 10 * $s - $i * 16 * $s;
    $o .= "<path d='M".r($x - $w).' '.r($yy).' L'.r($x).' '.r($yy - 26 * $s).' L'.r($x + $w).' '.r($yy).' Q'.r($x).' '.r($yy - 5 * $s).' '.r($x - $w).' '.r($yy)."Z' fill='$c'/>"
        ."<path d='M".r($x).' '.r($yy - 26 * $s).' L'.r($x + $w).' '.r($yy).' Q'.r($x + $w * .5).' '.r($yy - 3 * $s).' '.r($x).' '.r($yy - 4 * $s)."Z' fill='$hi' opacity='.6'/>";
  }
  return $o;
}

/* rumput: kelompok helai (1 path per kelompok) yang bergoyang bergantian */
function rumput($seed, $y0, $y1, $n, $hmin, $hmax, $cols, $groups = 5, $cls = 'gr'){
  mt_srand($seed); $g = array_fill(0, $groups, '');
  for ($i = 0; $i < $n; $i++) {
    $x = rnd01() * 820 - 10; $y = $y0 + rnd01() * ($y1 - $y0); $h = $hmin + rnd01() * ($hmax - $hmin) * (.6 + ($y - $y0) / max(1, $y1 - $y0) * .6);
    $b = (rnd01() - .5) * $h * .5; $w = 1.6 + rnd01() * 2.2;
    $g[$i % $groups] .= 'M'.r($x - $w).' '.r($y).'Q'.r($x + $b * .3).' '.r($y - $h * .6).' '.r($x + $b).' '.r($y - $h).'Q'.r($x + $b * .3 + $w * .4).' '.r($y - $h * .5).' '.r($x + $w).' '.r($y).'Z';
  }
  $o = '';
  foreach ($g as $k => $d) $o .= "<path class='$cls g$k' d='$d' fill='".$cols[$k % count($cols)]."'/>";
  return $o;
}

/* bunga liar kecil */
function bunga($seed, $y0, $y1, $n, $cols){
  mt_srand($seed); $o = '';
  for ($i = 0; $i < $n; $i++) {
    $x = rnd01() * 800; $y = $y0 + rnd01() * ($y1 - $y0); $s = .6 + ($y - $y0) / max(1, $y1 - $y0) * .9; $c = $cols[$i % count($cols)];
    $o .= "<g class='fl f".($i % 3)."' style='transform-origin:".r($x)."px ".r($y)."px'><path d='M".r($x)." ".r($y)." q1 ".r(-8 * $s)." 0 ".r(-14 * $s)."' stroke='#3f7a2a' stroke-width='".r(1.3 * $s)."' fill='none'/>"
      ."<g fill='$c'><circle cx='".r($x - 2.4 * $s)."' cy='".r($y - 14 * $s)."' r='".r(2.4 * $s)."'/><circle cx='".r($x + 2.4 * $s)."' cy='".r($y - 14 * $s)."' r='".r(2.4 * $s)."'/><circle cx='".r($x)."' cy='".r($y - 16.4 * $s)."' r='".r(2.4 * $s)."'/><circle cx='".r($x)."' cy='".r($y - 11.6 * $s)."' r='".r(2.4 * $s)."'/></g>"
      ."<circle cx='".r($x)."' cy='".r($y - 14 * $s)."' r='".r(1.5 * $s)."' fill='#ffd23a'/></g>";
  }
  return $o;
}

/* pagar kayu */
function pagar($y, $h = 34, $gap = 46, $c = '#a87a4a', $d = '#6e4a28'){
  $o = "<path d='M0 ".($y - $h * .75)." H800 v6 H0Z M0 ".($y - $h * .35)." H800 v6 H0Z' fill='$c'/><path d='M0 ".($y - $h * .75 + 5)." H800 M0 ".($y - $h * .35 + 5)." H800' stroke='$d' stroke-width='1.4'/>";
  for ($x = 8; $x < 800; $x += $gap) $o .= "<path d='M$x $y v-$h l4 -5 l4 5 v$h Z' fill='$c'/><path d='M".($x + 6)." $y v-".($h - 2)."' stroke='$d' stroke-width='2'/>";
  return "<g>$o</g>";
}

/* lumbung merah */
function lumbung($x, $y, $s){
  $w = 90 * $s; $h = 60 * $s;
  return "<g><path d='M".r($x)." $y v".r(-$h)." l".r($w / 2).' '.r(-$h * .55).' l'.r($w / 2).' '.r($h * .55).' v'.r($h)."Z' fill='#a8322a'/>"
    ."<path d='M".r($x - 4 * $s).' '.r($y - $h).' l'.r($w / 2 + 4 * $s).' '.r(-$h * .6).' l'.r($w / 2 + 4 * $s).' '.r($h * .6)."' stroke='#5a1a14' stroke-width='".r(5 * $s)."' fill='none'/>"
    ."<path d='M".r($x + $w * .3)." $y v".r(-$h * .55).' h'.r($w * .4).' v'.r($h * .55)."' fill='#7a201a' stroke='#f2e8dc' stroke-width='".r(2.4 * $s)."'/>"
    ."<path d='M".r($x + $w * .3)." $y l".r($w * .4).' '.r(-$h * .55).' M'.r($x + $w * .7)." $y l".r(-$w * .4).' '.r(-$h * .55)."' stroke='#f2e8dc' stroke-width='".r(2 * $s)."'/>"
    ."<rect x='".r($x + $w * .42)."' y='".r($y - $h * 1.25)."' width='".r($w * .16)."' height='".r($h * .2)."' fill='#2a1210' stroke='#f2e8dc' stroke-width='".r(1.6 * $s)."'/>"
    ."<path d='M".r($x + $w)." $y v".r(-$h)." l".r(14 * $s).' '.r(6 * $s).' v'.r($h - 6 * $s)."Z' fill='#7a201a'/></g>";
}

/* ===================================================================== */
function latar($id, $hb){
  $air = "<radialGradient id='glow'><stop offset='0' stop-color='#fff8d6' stop-opacity='.95'/><stop offset='.25' stop-color='#fff0b0' stop-opacity='.5'/><stop offset='1' stop-color='#fff0b0' stop-opacity='0'/></radialGradient>";
  $haze = fn($id2, $a, $b) => "<linearGradient id='$id2' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='$a'/><stop offset='1' stop-color='$b'/></linearGradient>";

  /* ---------- AIR ---------- */
  if ($hb === 'Air') {
    $permukaan = $id === 'lumba-lumba';
    $top = $permukaan ? 150 : 0;
    // sinar matahari menembus air
    $rays = '';
    foreach ([[90, 60], [200, 40], [330, 70], [470, 50], [600, 64], [720, 44]] as $k => [$x, $w])
      $rays .= "<path class='ray r".($k % 3)."' d='M$x $top L".($x + $w)." $top L".($x + $w * 3.2 - 40)." 420 L".($x + $w * 1.2 - 60)." 420Z' fill='url(#rayG)'/>";
    // partikel (marine snow)
    mt_srand(7); $snow = '';
    for ($i = 0; $i < 60; $i++) $snow .= "<circle cx='".r(rnd01() * 800)."' cy='".r($top + rnd01() * (420 - $top))."' r='".r(.6 + rnd01() * 1.4)."'/>";
    // ikan kecil berkelompok
    $ikan = fn($x, $y, $s, $c) => "<g class='fish' style='transform-origin:{$x}px {$y}px'><path d='M".r($x)." $y c".r(6 * $s).' '.r(-5 * $s).' '.r(16 * $s).' '.r(-5 * $s).' '.r(22 * $s).' 0 c'.r(-6 * $s).' '.r(5 * $s).' '.r(-16 * $s).' '.r(5 * $s).' '.r(-22 * $s)." 0Z' fill='$c'/>"
      ."<path class='ft' style='transform-origin:".r($x + 21 * $s)."px {$y}px' d='M".r($x + 21 * $s)." $y l".r(7 * $s).' '.r(-5 * $s).' l0 '.r(10 * $s)."Z' fill='$c'/><circle cx='".r($x + 5 * $s)."' cy='".r($y - 1 * $s)."' r='".r(1.2 * $s)."' fill='#101820'/></g>";
    $school = ''; mt_srand(9);
    for ($i = 0; $i < 9; $i++) $school .= $ikan(40 + rnd01() * 120, 250 + rnd01() * 50, .8 + rnd01() * .3, '#9fb8c8');
    $school2 = ''; for ($i = 0; $i < 6; $i++) $school2 .= $ikan(30 + rnd01() * 90, 120 + rnd01() * 40 + $top * .6, .6, '#7d9cb2');
    // dasar laut: pasir, karang, lamun
    $lamun = ''; mt_srand(11);
    for ($i = 0; $i < 14; $i++) {
      $x = rnd01() * 800; $h = 50 + rnd01() * 70; $c = ['#2f7a4a', '#3c9a5a', '#25603c'][$i % 3];
      $lamun .= "<path class='kelp k".($i % 3)."' style='transform-origin:".r($x)."px 410px' d='M".r($x)." 412 C".r($x - 10).' '.r(412 - $h * .3).' '.r($x + 12).' '.r(412 - $h * .6).' '.r($x + 2).' '.r(412 - $h).' C'.r($x + 16).' '.r(412 - $h * .6).' '.r($x - 2).' '.r(412 - $h * .3).' '.r($x + 8)." 412Z' fill='$c'/>";
    }
    $karang = "<g><path d='M600 410 C596 380 606 360 618 352 C614 372 620 384 628 390 C630 370 640 356 652 354 C644 372 646 392 640 410Z' fill='#e0705a'/>"
      ."<path d='M90 412 C84 392 92 376 104 372 C100 388 108 396 116 398 C118 384 128 376 138 376 C132 390 134 404 128 412Z' fill='#d88a3a'/>"
      ."<g fill='#c95a8a'><circle cx='700' cy='402' r='10'/><circle cx='714' cy='398' r='8'/><circle cx='690' cy='406' r='7'/></g>"
      ."<g fill='#f2d26a' opacity='.9'><circle cx='170' cy='408' r='5'/><circle cx='178' cy='404' r='4'/></g>"
      ."<path d='M380 412 C384 396 398 388 412 392 C406 400 404 406 406 412Z' fill='#8a6a9a'/></g>";
    $gel = ''; foreach ([[12, 12, 0], [28, 8, -2], [46, 6, -4.6], [62, 16, -3.5], [80, 9, -1], [90, 10, -5.5]] as $k => [$l, $sz, $dl])
      $gel .= "<i class='bub' style='left:$l%;width:{$sz}px;height:{$sz}px;animation-delay:{$dl}s;animation-duration:".(4.5 + $k * .6)."s'></i>";
    $defs = "<linearGradient id='rayG' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='#e6fbff' stop-opacity='.45'/><stop offset='1' stop-color='#e6fbff' stop-opacity='0'/></linearGradient>"
      ."<linearGradient id='sandG' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='#d8c08a'/><stop offset='1' stop-color='#a8905a'/></linearGradient>"
      ."<pattern id='caus' width='120' height='60' patternUnits='userSpaceOnUse'><path d='M0 30 C20 10 40 50 60 30 C80 10 100 50 120 30 M0 0 C20 -10 40 20 60 0 C80 -10 100 20 120 0 M30 60 C50 40 70 70 90 50' stroke='#fff' stroke-opacity='.25' stroke-width='2' fill='none'/></pattern>"
      .$air.defs_awan();
    $atas = '';
    if ($permukaan) {
      $atas = lyr('pl1', "<circle cx='640' cy='46' r='90' fill='url(#glow)'/><circle cx='640' cy='46' r='22' fill='#fffbe8'/>"
          .awan(160, 60, .8, .95, 'cl c1', 2).awan(480, 90, .55, .85, 'cl c2', 3)
          ."<path d='M0 150 L800 150 L800 140 C700 138 620 142 520 140 C420 138 300 142 200 139 C120 137 60 140 0 140Z' fill='#4a8fb8'/>"
          ."<path d='M60 145 l60 0 M240 143 l90 0 M420 146 l50 0 M600 144 l80 0' stroke='#e8f6ff' stroke-opacity='.6' stroke-width='1.4'/>", $defs)
        ."<i class='surf'></i>";
    }
    return $atas
      .lyr('pl1', ($permukaan ? '' : "<ellipse cx='400' cy='-40' rx='420' ry='120' fill='#bff2ff' opacity='.35'/><rect class='caus' x='-120' y='0' width='1040' height='120' fill='url(#caus)' opacity='.8'/>")
        .$rays."<g class='snow' fill='#e8fbff' opacity='.55'>$snow</g>"
        ."<g class='school' opacity='.55'>$school2</g>", $permukaan ? '' : $defs)
      .lyr('pl2', "<g class='school s2' opacity='.8'>$school</g>"
        ."<path d='M0 420 L0 384 C120 372 240 390 360 380 C480 370 620 388 800 376 L800 420Z' fill='url(#sandG)'/>"
        ."<path d='M0 394 C140 386 260 400 400 392 C540 384 660 398 800 390' stroke='#f2e2b4' stroke-opacity='.5' stroke-width='2' fill='none'/>".$karang)
      .lyr('pl3', $lamun)
      .$gel;
  }

  /* ---------- UDARA ---------- */
  if ($hb === 'Udara') {
    if ($id === 'burung-hantu') {
      mt_srand(5); $bint = '';
      for ($i = 0; $i < 70; $i++) $bint .= "<circle class='st s".($i % 3)."' cx='".r(rnd01() * 800)."' cy='".r(rnd01() * 240)."' r='".r(.5 + rnd01() * 1.3)."'/>";
      $hutan = '';
      foreach ([[40, 330, 1.6], [120, 336, 2], [200, 326, 1.4], [560, 332, 1.8], [650, 328, 2.2], [740, 334, 1.7], [300, 340, 1.2], [470, 338, 1.3]] as [$x, $y, $s]) $hutan .= cemara($x, $y, $s, '#0e1a24', '#18283a');
      $hutan2 = ''; foreach ([[80, 380, 2.4], [700, 384, 2.6], [600, 390, 1.9], [170, 392, 2]] as [$x, $y, $s]) $hutan2 .= cemara($x, $y, $s, '#08111a', '#0f1c2a');
      $ff = ''; foreach ([[18, 30], [72, 46], [40, 18], [86, 22], [60, 60], [28, 54]] as $k => [$l, $b]) $ff .= "<i class='ff' style='left:$l%;bottom:$b%;animation-delay:-".($k * 1.3)."s;animation-duration:".(6 + $k)."s'></i>";
      $defs = "<radialGradient id='moonG' cx='.4' cy='.4'><stop offset='0' stop-color='#fffef4'/><stop offset='1' stop-color='#efe2a8'/></radialGradient>"
        ."<radialGradient id='moonH'><stop offset='0' stop-color='#fff6c8' stop-opacity='.55'/><stop offset='1' stop-color='#fff6c8' stop-opacity='0'/></radialGradient>"
        .$haze('fogG', '#8a90c8', '#2a2f5a').defs_awan('#5a5f9a', '#2a2f5a');
      return lyr('pl1', "<g class='stars' fill='#fff'>$bint</g>"
          ."<circle cx='640' cy='70' r='110' fill='url(#moonH)'/><circle cx='640' cy='70' r='30' fill='url(#moonG)'/>"
          ."<g fill='#d8cb8a' opacity='.55'><circle cx='632' cy='62' r='5'/><circle cx='648' cy='80' r='4'/><circle cx='626' cy='82' r='3'/></g>"
          .awan(200, 90, .8, .5, 'cl c1', 4).awan(520, 140, .6, .4, 'cl c2', 5)
          ."<path d='M0 300 C120 270 220 290 340 276 C460 262 580 286 800 270 L800 420 L0 420Z' fill='#1a2440'/>", $defs)
        .lyr('pl2', $hutan."<rect class='fog' x='-100' y='300' width='1000' height='60' fill='url(#fogG)' opacity='.35'/>")
        .lyr('pl3', $hutan2
          ."<path d='M196 0 C206 120 200 260 206 420 L262 420 C256 260 258 120 252 0Z' fill='#1c1410'/>"
          ."<path d='M212 0 C220 140 214 280 220 420' stroke='#2e221a' stroke-width='6' fill='none'/>"
          ."<path d='M232 40 C234 140 230 260 236 400' stroke='#0c0806' stroke-width='3' fill='none' opacity='.6'/>"
          ."<path d='M226 120 C220 112 214 108 206 106 M240 220 C248 214 256 212 262 214' stroke='#0c0806' stroke-width='2' fill='none' opacity='.7'/>")
        .$ff;
    }
    // langit siang: pegunungan & hutan (elang) / taman kota (merpati)
    $kota = $id === 'merpati';
    $defs = defs_awan().$air.$haze('mtA', '#9fb6d4', '#c8d8ea').$haze('mtB', '#7a96b8', '#a8c0da').$haze('frA', '#4f7a5a', '#7a9e80');
    $jauh = $kota
      ? "<g fill='#a8bcd6'><rect x='40' y='300' width='40' height='120'/><rect x='86' y='270' width='30' height='150'/><rect x='120' y='320' width='50' height='100'/><rect x='520' y='280' width='36' height='140'/><rect x='560' y='250' width='28' height='170'/><rect x='592' y='300' width='54' height='120'/><rect x='660' y='290' width='34' height='130'/><rect x='700' y='320' width='60' height='100'/><path d='M572 250 l2 -22 l2 22Z'/></g>"
       ."<g fill='#c8d6e8' opacity='.8'>".implode('', array_map(fn($p) => "<rect x='{$p[0]}' y='{$p[1]}' width='5' height='7'/>", [[48, 310], [62, 310], [48, 330], [92, 282], [104, 300], [530, 292], [542, 312], [568, 270], [600, 312], [618, 330], [670, 300], [712, 332], [736, 332]]))."</g>"
      : "<path d='M0 330 L90 230 L140 270 L230 170 L300 250 L360 210 L450 300 L800 300 L800 420 L0 420Z' fill='url(#mtA)'/>"
       ."<path d='M230 170 L256 200 L244 198 L236 210 L226 196 L212 192Z M90 230 L106 248 L96 246 L88 254 L80 244Z' fill='#f4f8fc'/>"
       ."<path d='M380 330 L480 220 L540 260 L620 180 L700 250 L800 210 L800 420 L380 420Z' fill='url(#mtB)'/>"
       ."<path d='M620 180 L646 210 L632 206 L622 218 L612 204 L598 200Z' fill='#f4f8fc'/>";
    $hutan = '';
    if ($kota) { foreach ([[60, 392, 1], [180, 400, 1.2], [620, 396, 1.1], [740, 402, 1.3], [300, 410, .9], [480, 406, 1]] as $k => [$x, $y, $s]) $hutan .= pohon($x, $y, $s, 20 + $k, ['#3a6e34', '#5a9a44', '#86c25a']); }
    else { foreach (range(0, 30) as $k) $hutan .= cemara(10 + $k * 26 + ($k % 3) * 6, 400 + ($k % 4) * 6, 1 + ($k % 3) * .25, '#2a4a36', '#3a6248'); }
    return lyr('pl1', "<circle cx='660' cy='70' r='120' fill='url(#glow)'/><circle cx='660' cy='70' r='26' fill='#fffbe6'/>"
        .awan(120, 70, 1, .95, 'cl c1', 6).awan(430, 120, .7, .9, 'cl c2', 7).awan(700, 190, .55, .8, 'cl c3', 8)
        .$jauh, $defs)
      .lyr('pl2', "<path d='M0 360 C140 340 280 356 420 344 C560 334 680 350 800 340 L800 420 L0 420Z' fill='url(#frA)' opacity='.9'/>"
        ."<g class='birds'><path d='M0 0 q6 -6 12 0 q6 -6 12 0' transform='translate(200 150)'/><path d='M0 0 q4 -4 8 0 q4 -4 8 0' transform='translate(232 166)'/><path d='M0 0 q5 -5 10 0 q5 -5 10 0' transform='translate(560 120)'/></g>"
        .$hutan)
      .lyr('pl3', "<rect class='fog' x='-100' y='372' width='1000' height='60' fill='url(#mist)'/>", "<linearGradient id='mist' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='#fff' stop-opacity='0'/><stop offset='1' stop-color='#eef6fb' stop-opacity='.7'/></linearGradient>");
  }

  /* ---------- DARAT ---------- */
  $ternak = in_array($id, ['ayam', 'kuda', 'sapi']);
  $defs = defs_awan().$air
    .$haze('hlA', '#a9c98a', '#8fb874').$haze('hlB', '#8cbc62', '#6ea44a').$haze('grA', '#7cb84a', '#4f8a2c')
    .$haze('mtA', '#b6c8dc', '#d6e2ee')
    ."<linearGradient id='path' x1='0' y1='0' x2='0' y2='1'><stop offset='0' stop-color='#c9a876'/><stop offset='1' stop-color='#a8865a'/></linearGradient>";
  $pohon = '';
  foreach ([[70, 312, 1.25, 1], [740, 316, 1.4, 2], [640, 306, .8, 3], [175, 302, .7, 4]] as [$x, $y, $s, $sd]) $pohon .= pohon($x, $y, $s, $sd);
  $semak = ''; mt_srand(12);
  foreach ([[30, 330], [250, 322], [520, 326], [700, 334]] as [$x, $y]) {
    $b = ''; for ($i = 0; $i < 6; $i++) $b .= "<circle cx='".r($x + ($i - 2.5) * 12)."' cy='".r($y - 8 - rnd01() * 10)."' r='".r(12 + rnd01() * 6)."'/>";
    $semak .= "<g fill='#3f7a2e'>$b</g><g fill='#5f9e3e' transform='translate(-3 -4)' opacity='.8'>$b</g>";
  }
  $belakang = match ($id) {
    'anjing' => pagar(318, 40, 40, '#e8e2d6', '#b8b0a2'),
    'kucing' => "<g><rect x='520' y='196' width='300' height='130' fill='#e6d2b4'/><path d='M500 200 L670 130 L840 200Z' fill='#8a4a32'/><path d='M500 200 L670 130 L840 200' stroke='#5a2e1e' stroke-width='5' fill='none'/>"
               ."<rect x='566' y='226' width='60' height='56' fill='#f8f2e6'/><rect x='570' y='230' width='52' height='48' fill='#8fb8d6'/><path d='M596 230 v48 M570 254 h52' stroke='#f8f2e6' stroke-width='4'/><path d='M574 234 l14 0 l-14 14Z' fill='#fff' opacity='.4'/>"
               ."<rect x='690' y='236' width='44' height='90' fill='#7a4a2a'/><circle cx='724' cy='284' r='3' fill='#e8c060'/></g>".pagar(330, 30, 50, '#b08a5a', '#6e4a28'),
    'ayam' => lumbung(560, 300, 1.3)."<g><rect x='420' y='264' width='60' height='40' fill='#e8c868'/><path d='M420 274 h60 M420 286 h60 M420 296 h60' stroke='#c9a648' stroke-width='2'/></g>".pagar(328, 30, 44),
    'sapi' => lumbung(600, 292, 1)."<g><rect x='700' y='206' width='34' height='90' fill='#c9ccd2'/><path d='M700 206 q17 -22 34 0Z' fill='#8a929e'/><path d='M700 230 h34 M700 254 h34' stroke='#9aa0aa' stroke-width='2'/></g>".pagar(330, 32, 52),
    default => pagar(326, 34, 60),
  };
  $gunung = $id === 'kuda' || $id === 'sapi'
    ? "<path d='M0 250 L120 170 L190 210 L300 140 L400 220 L520 160 L640 220 L800 170 L800 300 L0 300Z' fill='url(#mtA)'/><path d='M300 140 L322 162 L312 160 L304 170 L294 158 L282 156Z M520 160 L538 178 L528 176 L520 186 L512 174Z' fill='#fafcff'/>"
    : '';
  return lyr('pl1', "<circle cx='660' cy='64' r='120' fill='url(#glow)'/><circle cx='660' cy='64' r='26' fill='#fffbe6'/>"
      .awan(110, 64, .9, .95, 'cl c1', 6).awan(420, 100, .6, .85, 'cl c2', 7)
      .$gunung
      ."<path d='M0 284 C120 250 260 262 380 258 C520 254 640 240 800 262 L800 330 L0 330Z' fill='url(#hlA)'/>"
      ."<g class='birds'><path d='M0 0 q5 -5 10 0 q5 -5 10 0' transform='translate(240 120)'/><path d='M0 0 q4 -4 8 0 q4 -4 8 0' transform='translate(266 132)'/></g>", $defs)
    .lyr('pl2', "<path d='M0 312 C160 290 300 300 460 294 C600 290 700 300 800 296 L800 340 L0 340Z' fill='url(#hlB)'/>"
      .$belakang.$pohon.$semak)
    .lyr('pl3', "<path d='M0 330 C200 318 420 326 800 320 L800 420 L0 420Z' fill='url(#grA)'/>"
      .($ternak ? "<path d='M0 372 C80 360 120 380 200 370' stroke='#9a7a4a' stroke-opacity='.35' stroke-width='14' fill='none' stroke-linecap='round'/><path d='M560 400 C640 384 720 392 800 380' stroke='#9a7a4a' stroke-opacity='.35' stroke-width='16' fill='none' stroke-linecap='round'/>"
                : "<path d='M330 420 C350 390 380 360 420 336 L470 336 C450 362 440 392 440 420Z' fill='url(#path)' opacity='.55'/>")
      .rumput(21, 330, 360, 220, 6, 12, ['#5f9a38', '#6aa83e', '#548c32', '#78b44a', '#4c8030'], 5, 'gr')
      .bunga(22, 334, 410, 26, ['#ffffff', '#ffd23a', '#f28ab2', '#b48ae8']));
}

/* lapisan paling depan (di depan hewan): rumput tinggi di darat, lamun & gelembung di air */
function latar_depan($id, $hb){
  if ($hb === 'Darat') return lyr('pl4', rumput(23, 398, 426, 150, 14, 30, ['#4f8a2c', '#5f9e36', '#447a26', '#6aac3e', '#3e7022'], 5, 'gr'));
  if ($hb === 'Air') { mt_srand(31); $l = '';
    foreach ([[20, 90], [60, 60], [760, 110], [720, 70]] as $k => [$x, $h]) $l .= "<path class='kelp k".($k % 3)."' style='transform-origin:{$x}px 420px' d='M$x 424 C".($x - 14).' '.(424 - $h * .3).' '.($x + 16).' '.(424 - $h * .6).' '.($x + 2).' '.(424 - $h).' C'.($x + 20).' '.(424 - $h * .6).' '.($x - 2).' '.(424 - $h * .3).' '.($x + 12)." 424Z' fill='#1f5a36'/>";
    return lyr('pl4', $l); }
  return '';
}

<?php
/* Hewan udara: elang (botak), merpati, burung hantu (bertelinga).
   Sayap burung terbang: 'wn' (dekat) / 'wf' (jauh) = sayap lengan (sendi bahu),
   berisi 'wnh' / 'wfh' = bulu primer di tangan (sendi pergelangan). Kepakan memakai scaleY (sudut pandang samping). */

/* satu helai bulu berbentuk daun dengan tulang bulu (rachis) */
function pena($bx, $by, $tx, $ty, $w, $fill, $rach = '#000', $ro = .25){
  $dx = $tx - $bx; $dy = $ty - $by; $L = sqrt($dx * $dx + $dy * $dy) ?: 1; $px = -$dy / $L * $w; $py = $dx / $L * $w;
  $m1x = $bx + $dx * .35 + $px; $m1y = $by + $dy * .35 + $py; $m2x = $bx + $dx * .35 - $px; $m2y = $by + $dy * .35 - $py;
  $q1x = $bx + $dx * .85 + $px * .7; $q1y = $by + $dy * .85 + $py * .7; $q2x = $bx + $dx * .85 - $px * .55; $q2y = $by + $dy * .85 - $py * .55;
  return "<path d='M".r($bx).' '.r($by).'C'.r($m1x).' '.r($m1y).' '.r($q1x).' '.r($q1y).' '.r($tx).' '.r($ty)
    .'C'.r($q2x).' '.r($q2y).' '.r($m2x).' '.r($m2y).' '.r($bx).' '.r($by)."Z' fill='$fill'/>"
    ."<path d='M".r($bx).' '.r($by).'L'.r($bx + $dx * .92).' '.r($by + $dy * .92)."' stroke='$rach' stroke-opacity='$ro' stroke-width='.8'/>";
}

/* sayap terbentang menghadap atas: bahu di (0,0), pergelangan di $W.
   $c = [primer, sekunder, penutup (covert), penutup kecil] */
function sayap($id, $W, $prim, $sek, $c, $seed = 1){
  global $LOD; mt_srand($seed);
  [$wx, $wy] = $W; $o = ''; $h = '';
  // bulu sekunder di sepanjang lengan (mengarah ke belakang/atas)
  $ns = $LOD ? 9 : 5;
  for ($i = 0; $i < $ns; $i++) {
    $t = ($i + .5) / $ns; $bx = $wx * $t; $by = $wy * $t;
    $o .= pena($bx, $by, $bx + $sek[0] * (1 - $t * .25), $by + $sek[1] * (1 - $t * .3), 5.5, $c[1]);
  }
  // bulu primer menyebar dari pergelangan (bagian 'tangan', bisa dilipat terpisah)
  $np = count($prim);
  foreach ($prim as $k => [$a, $l]) {
    $ar = deg2rad($a); $bx = $wx + cos($ar) * 4 - $k * 1.5; $by = $wy + sin($ar) * 4 + $k * 2;
    $h .= pena($bx, $by, $bx + cos($ar) * $l, $by + sin($ar) * $l, 4.6 + ($np - $k) * .15, $c[0]);
  }
  // penutup (covert) bertumpuk di atas pangkal
  $cov = '';
  $nc = $LOD ? 8 : 4;
  for ($i = 0; $i < $nc; $i++) {
    $t = ($i + .3) / $nc; $bx = $wx * $t; $by = $wy * $t;
    $cov .= pena($bx - 3, $by + 2, $bx + $sek[0] * .45, $by + $sek[1] * .45, 6, $c[2], '#000', .15);
  }
  $cov .= "<path d='M-6 6 C".r($wx * .3 - 8).' '.r($wy * .3).' '.r($wx - 10).' '.r($wy + 4).' '.r($wx + 4).' '.r($wy)
       .' C'.r($wx + 2).' '.r($wy + 14).' '.r($wx * .5 + 16).' '.r($wy * .5 + 18)." 18 16Z' fill='{$c[3]}'/>";
  return [$o.$cov, $h];
}

/* ---------------------------- ELANG (elang botak) ---------------------------- */
function hewan_elang(){
  $defs = grad('eB', [[0, '#5a3a1e'], [.5, '#3e2612'], [1, '#2a1a0c']], 0, 120, 0, 190, true)
        . grad('eH', [[0, '#ffffff'], [1, '#dcdcd6']])
        . grad('eK', [[0, '#ffd23a'], [1, '#e89a10']])
        . grad('eW', [[0, '#4a2f17'], [1, '#2a1a0c']]);
  [$wa, $wh] = sayap('e', [36, -78], [[-104, 74], [-92, 80], [-80, 82], [-68, 78], [-56, 72], [-44, 64], [-33, 56]], [46, -6],
                     ['#1f140a', '#2e1e10', '#5a3a1e', '#4a2f17'], 3);
  [$fa, $fh] = sayap('e', [36, -78], [[-104, 74], [-92, 80], [-80, 82], [-68, 78], [-56, 72], [-44, 64], [-33, 56]], [46, -6],
                     ['#140d06', '#1f150b', '#3e2a16', '#33220f'], 4);
  $body = "<g data-p='bd' style='transform-origin:200px 160px'>"
    // sayap jauh
    ."<g transform='translate(214 140) rotate(14)'>".part('wf', 0, 0, $fa.part('wfh', 36, -78, $fh))."</g>"
    // ekor putih mengipas
    .part('t1', 296, 164,
       pena(294, 162, 346, 150, 7, '#f4f2ea').pena(294, 165, 350, 162, 7, '#ffffff').pena(294, 168, 350, 176, 7, '#f0eee6').pena(294, 170, 344, 188, 7, '#e8e6de')
      ."<path d='M300 164 L338 160 M300 168 L340 174' stroke='#b8b4a8' stroke-width='.7' stroke-opacity='.6'/>")
    // kaki terlipat + cakar
    .part('lg', 236, 176, "<path d='M228 172 C236 182 248 186 262 186 L266 192 C252 194 238 190 226 182Z' fill='#3a2412'/><path d='M258 184 l10 2 l6 -2 M262 188 l8 5 M256 188 l4 7' stroke='url(#eK§)' stroke-width='4' stroke-linecap='round' fill='none'/><path d='M274 184 l3 2 M270 193 l2 3 M260 195 l0 3' stroke='#111' stroke-width='1.6' stroke-linecap='round'/>")
    // badan
    .vol('M110 150 C120 134 150 130 190 134 C232 138 270 148 300 158 L300 172 C270 178 232 184 190 184 C150 182 120 170 110 150Z', 'url(#eB§)', .5, .35)
    .bulu(31, [205, 160, 80, 18], 110, 8, 0, [['#7a5430', .45], ['#1a0f06', .4]], 1, .35)
    ."<path d='M140 172 C170 182 220 186 270 178' stroke='#1a0f06' stroke-opacity='.4' stroke-width='5' fill='none' stroke-linecap='round'/>"
    // sayap dekat
    ."<g transform='translate(196 144) rotate(10)'>".part('wn', 0, 0, $wa.part('wnh', 36, -78, $wh))."</g>"
    // kepala putih
    .part('hd', 126, 148,
       vol('M84 136 C86 122 102 116 118 120 C132 124 140 136 142 150 C140 160 128 164 116 162 C100 160 86 150 84 136Z', 'url(#eH§)', .3, .3)
      .bulu(61, [114, 142, 20, 14], 40, 6, 10, [['#b8b4a8', .5], ['#ffffff', .6]], .8, .3)
      ."<path d='M128 158 C136 160 144 158 150 154 C146 162 136 166 124 164Z' fill='#fff'/>"
      ."<path d='M92 132 C86 132 80 136 76 142 C74 148 74 154 78 158 C80 152 84 148 90 146 L96 142Z' fill='url(#eK§)'/>"
      ."<path d='M78 158 C76 154 77 150 80 148' stroke='#9a6a08' stroke-width='1' fill='none'/>"
      .part('bk', 94, 146, "<path d='M95 144 C90 147 85 149 82 150 C86 152 92 152 96 150Z' fill='#e0a020'/>")
      ."<path d='M92 134 C96 132 100 134 100 138 C97 140 93 139 92 134Z' fill='#e8b040'/><circle cx='95' cy='136' r='1' fill='#5a3a08'/>"
      .mataR(108, 134, 'M101.5 134.5 C103.5 130.5 109 129.5 114 132 C113 136.5 108.5 139 104 138Z', 'irisY', 3)
      ."<path d='M100 131 C105 127 112 127 118 130' stroke='#c8c4b8' stroke-width='3' fill='none' stroke-linecap='round'/>"
      ."<path d='M100 131.5 C105 128.5 111 128.5 116 130.5' stroke='#5a5040' stroke-width='1' fill='none'/>")
  ."</g>";
  return [$defs, $body, '0 -34 400 300'];
}

/* ---------------------------- MERPATI (merpati batu) ---------------------------- */
function hewan_merpati(){
  $defs = grad('pB', [[0, '#a7aebb'], [.6, '#8c94a3'], [1, '#6c7484']], 0, 130, 0, 200, true)
        . grad('pN', [[0, '#5e9e82'], [.5, '#7a5aa8'], [1, '#8c94a3']], 0, 0, .6, 1)
        . grad('pH', [[0, '#7d8696'], [1, '#626a7a']]);
  [$wa, $wh] = sayap('p', [30, -62], [[-100, 62], [-88, 68], [-76, 68], [-64, 64], [-52, 58], [-41, 50]], [40, -2],
                     ['#3d4452', '#8a93a3', '#a8b0bd', '#9aa2b1'], 5);
  [$fa, $fh] = sayap('p', [30, -62], [[-100, 62], [-88, 68], [-76, 68], [-64, 64], [-52, 58], [-41, 50]], [40, -2],
                     ['#2e3440', '#6e7686', '#858d9c', '#7c8494'], 6);
  // garis hitam khas di sayap merpati
  $wa .= "<path d='M10 -18 C22 -16 34 -14 46 -16 M14 -32 C26 -30 38 -28 50 -30' stroke='#262a33' stroke-width='4' stroke-linecap='round' fill='none' opacity='.85'/>";
  $body = "<g data-p='bd' style='transform-origin:200px 166px'>"
    ."<g transform='translate(212 150) rotate(12)'>".part('wf', 0, 0, $fa.part('wfh', 30, -62, $fh))."</g>"
    .part('t1', 280, 168,
       pena(276, 166, 326, 160, 7, '#8a93a3').pena(276, 170, 328, 172, 7, '#959dad').pena(276, 172, 322, 184, 7, '#848c9c')
      ."<path d='M314 158 L328 160 L330 174 L322 186 L312 184Z' fill='#2e3440' opacity='.85'/>")
    .part('lg', 230, 184, "<path d='M226 182 C232 190 242 194 252 194' stroke='#d9707a' stroke-width='3.4' stroke-linecap='round' fill='none'/><path d='M250 194 l8 0 M250 194 l6 4' stroke='#d9707a' stroke-width='2.4' stroke-linecap='round'/>")
    .vol('M132 162 C138 146 164 140 196 144 C232 148 262 156 282 164 L282 176 C262 182 232 190 198 190 C166 190 140 182 132 162Z', 'url(#pB§)', .45, .4)
    ."<path d='M134 166 C140 182 160 190 188 192 C170 186 150 178 140 164Z' fill='#c9ced8' opacity='.5'/>"
    .bulu(31, [208, 168, 64, 16], 90, 7, 0, [['#5c6474', .4], ['#d8dde6', .45]], .9, .3)
    // leher berkilau hijau-ungu
    ."<path d='M118 150 C120 136 136 132 150 140 C162 148 166 164 160 176 C150 180 134 176 124 168Z' fill='url(#pN§)'/>"
    ."<path d='M128 146 C138 144 150 150 156 160' stroke='#b9f0d6' stroke-opacity='.45' stroke-width='3' fill='none' stroke-linecap='round'/>"
    ."<g transform='translate(210 148) rotate(10)'>".part('wn', 0, 0, $wa.part('wnh', 30, -62, $wh))."</g>"
    .part('hd', 124, 146,
       vol('M100 140 C100 128 110 120 122 121 C134 122 142 132 140 144 C138 154 128 158 118 156 C108 154 100 150 100 140Z', 'url(#pH§)', .3, .35)
      ."<path d='M101 136 C97 136 92 138 88 141 C92 142 97 142 101 142Z' fill='#3a3a40'/>"
      .part('bk', 100, 142, "<path d='M101 141 L89 142 C93 144 97 144 101 143.5Z' fill='#2a2a30'/>")
      ."<path d='M100 133 C103 131 107 132 108 135 C105 137 102 137 100 133Z' fill='#f1eee8'/>"
      .mataR(114, 134, 'M109.5 134 C110.5 130.5 114 129.5 118 131 C117.8 135.5 115 138 111.5 137.2Z', 'irisO', 2.7)
      ."<circle cx='114' cy='134' r='5.4' fill='none' stroke='#c9ccd4' stroke-width='1.2' opacity='.7'/>")
  ."</g>";
  return [$defs, $body, '0 -24 400 300'];
}

/* ---------------------------- BURUNG HANTU (bertelinga, bertengger) ---------------------------- */
function hewan_burung_hantu(){
  $defs = grad('oB', [[0, '#8a6440'], [.5, '#6e4c2e'], [1, '#4a321c']], 0, 100, 0, 260, true)
        . grad('oC', [[0, '#e8cfa0'], [1, '#c9a46a']], 0, 140, 0, 256, true)
        . grad('oD', [[0, '#d9bb88'], [1, '#b08a58']])
        . grad('oW', [[0, '#7a5534'], [1, '#3e2814']])
        . grad('oT', [[0, '#6a4a2a'], [1, '#3a2614']], 0, 0, 1, 0)
        . "<clipPath id='oCb§'><path d='M150 150 C146 120 168 104 200 104 C232 104 254 120 250 150 C256 190 246 230 222 256 L178 256 C154 230 144 190 150 150Z'/></clipPath>";
  $palang = '';
  for ($y = 150; $y < 252; $y += 9) for ($x = 166 + (intdiv($y, 9) % 2) * 6; $x < 236; $x += 12)
    $palang .= 'M'.($x - 4).' '.$y.' q4 3 8 0 ';
  $body = // dahan
     "<path d='M0 268 C80 258 160 256 230 260 C300 264 360 262 400 256 L400 274 C340 280 280 280 220 278 C150 276 80 278 0 286Z' fill='url(#oT§)'/>"
    ."<path d='M20 270 C90 262 170 262 240 266 M260 270 C310 270 360 266 396 262' stroke='#2a1a0c' stroke-opacity='.5' stroke-width='1.4' fill='none'/>"
    ."<path d='M300 262 C316 246 330 238 350 236 C346 244 334 252 318 262Z' fill='#4a3018'/>"
    ."<g fill='#3f7a4a'><path d='M342 236 C356 224 372 224 380 230 C370 238 356 240 342 236Z'/><path d='M60 262 C50 248 52 236 60 228 C66 240 66 252 60 262Z'/><path d='M352 232 C360 218 370 212 382 212 C376 224 366 230 352 232Z' fill='#4f9a5a'/></g>"
    ."<g data-p='bd' style='transform-origin:200px 258px'>"
    // ekor
    ."<path d='M182 246 L176 276 L190 272 L200 280 L210 272 L224 276 L218 246Z' fill='#4a321c'/>"
    .part('wf', 246, 140, "<path d='M248 138 C266 158 268 210 250 252 C240 256 230 244 228 222 C230 190 236 160 248 138Z' fill='url(#oW§)'/><path d='M250 170 l8 4 M252 190 l9 3 M250 210 l9 2 M246 230 l8 1' stroke='#d9bb88' stroke-opacity='.5' stroke-width='2.2' stroke-linecap='round'/>")
    ."<g class='fz'>".vol('M150 150 C146 120 168 104 200 104 C232 104 254 120 250 150 C256 190 246 230 222 256 L178 256 C154 230 144 190 150 150Z', 'url(#oB§)', .45, .35)
    ."<path d='M166 140 C170 124 184 118 200 118 C216 118 230 124 234 140 C240 176 234 216 216 250 L184 250 C166 216 160 176 166 140Z' fill='url(#oC§)'/>"
    ."<g clip-path='url(#oCb§)'><path d='$palang' stroke='#5a3a1c' stroke-width='1.6' fill='none' stroke-opacity='.7'/>"
    ."<path d='M200 130 v110 M186 136 C184 170 186 210 194 246 M214 136 C216 170 214 210 206 246' stroke='#4a2e14' stroke-width='2.2' stroke-opacity='.45' fill='none'/></g>"
    .bulu(31, [200, 190, 40, 56], 120, 6, 90, [['#3a2410', .3], ['#fff3d8', .35]], .8, .2, 'oCb§')."</g>"
    .part('wn', 154, 140, "<path d='M152 138 C134 158 132 210 150 252 C160 256 170 244 172 222 C170 190 164 160 152 138Z' fill='url(#oW§)'/><path d='M150 170 l-8 4 M148 190 l-9 3 M150 210 l-9 2 M154 230 l-8 1' stroke='#d9bb88' stroke-opacity='.5' stroke-width='2.2' stroke-linecap='round'/>")
    // kaki berbulu mencengkeram dahan
    .part('lg', 200, 252, "<g fill='#d9c49a'><ellipse cx='184' cy='258' rx='12' ry='8'/><ellipse cx='216' cy='258' rx='12' ry='8'/></g>"
      ."<g stroke='#1a1410' stroke-width='3' stroke-linecap='round' fill='none'><path d='M176 262 q-3 6 0 10 M184 264 q-1 6 2 10 M192 262 q2 6 5 8 M208 262 q-2 6 -5 8 M216 264 q1 6 -2 10 M224 262 q3 6 0 10'/></g>")
    // kepala (menoleh: 'hd' berputar, 'fc' wajah bergeser)
    .part('hd', 200, 128,
       "<g class='fz'>"
      ."<path d='M152 66 C148 48 146 32 140 16 C156 24 166 38 172 52Z' fill='#5a3a1e'/><path d='M248 66 C252 48 254 32 260 16 C244 24 234 38 228 52Z' fill='#5a3a1e'/>"
      ."<path d='M148 34 l6 8 M150 26 l5 10 M252 34 l-6 8 M250 26 l-5 10' stroke='#2a1a0c' stroke-width='1.2'/>"
      .vol('M140 88 C140 58 166 42 200 42 C234 42 260 58 260 88 C260 118 236 138 200 138 C164 138 140 118 140 88Z', 'url(#oB§)', .35, .35)
      .bulu(51, [200, 70, 52, 22], 80, 6, 90, [['#2a1a0c', .35], ['#e8cfa0', .35]], .8, .2)."</g>"
      .part('fc', 200, 92,
         "<path d='M200 62 C182 56 160 62 154 82 C150 104 164 124 186 126 C194 126 198 120 200 114 C202 120 206 126 214 126 C236 124 250 104 246 82 C240 62 218 56 200 62Z' fill='url(#oD§)'/>"
        ."<path d='M200 62 C182 56 160 62 154 82 C150 104 164 124 186 126 C194 126 198 120 200 114 C202 120 206 126 214 126 C236 124 250 104 246 82 C240 62 218 56 200 62Z' fill='none' stroke='#3a2410' stroke-width='2.4' stroke-opacity='.75'/>"
        ."<g stroke='#8a6a40' stroke-width='.9' stroke-opacity='.6' fill='none'><path d='M178 70 C170 80 168 94 172 108 M168 74 C160 86 160 100 166 112 M222 70 C230 80 232 94 228 108 M232 74 C240 86 240 100 234 112'/></g>"
        ."<path d='M164 70 C176 64 192 66 200 78 C208 66 224 64 236 70' stroke='#f2e4c4' stroke-width='3' fill='none' stroke-linecap='round'/>"
        ."<g class='eye' style='transform-origin:200px 88px'>"
          ."<circle cx='180' cy='89' r='15' fill='#1a0e06'/><circle cx='220' cy='89' r='15' fill='#1a0e06'/>"
          ."<g class='pupil'><circle cx='180' cy='89' r='13' fill='url(#irisO)'/><circle cx='220' cy='89' r='13' fill='url(#irisO)'/>"
          ."<circle cx='180' cy='89' r='7.5' fill='#050302'/><circle cx='220' cy='89' r='7.5' fill='#050302'/></g>"
          ."<ellipse cx='175' cy='84' rx='3.6' ry='2.6' fill='#fff' opacity='.9'/><ellipse cx='215' cy='84' rx='3.6' ry='2.6' fill='#fff' opacity='.9'/>"
          ."<circle cx='185' cy='94' r='1.3' fill='#fff' opacity='.5'/><circle cx='225' cy='94' r='1.3' fill='#fff' opacity='.5'/></g>"
        ."<path d='M164 80 C170 72 186 70 196 78 M236 80 C230 72 214 70 204 78' stroke='#2a1a0c' stroke-width='2' fill='none' opacity='.6'/>"
        .part('bk', 200, 100, "<path d='M195 98 C197 96 203 96 205 98 C205 106 202 112 200 116 C198 112 195 106 195 98Z' fill='#2e2a26'/><path d='M197 99 C199 98 201 98 203 99' stroke='#6a6660' stroke-width='1' fill='none'/>")
      )
    )
  ."</g>";
  return [$defs, $body];
}
